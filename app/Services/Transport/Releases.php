<?php

namespace App\Services\Transport;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Grn;
use App\Models\GrnDelivery;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Rates;
use App\Services\Sequence;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/**
 * Goods out of a warehouse.
 *
 *   1. The office issues a GRN to a customer: which goods, how many cartons, and the warehouse
 *      rent (paid at the office, or written on the customer's account).
 *   2. The warehouse manager hands the goods over against the GRN: all at once, or carton by
 *      carton on several days. Every hand-over is a DN (delivery note, DN-000001) that the
 *      receiver signs and the driver carries. A DN made by mistake is cancelled; its cartons go
 *      back on the GRN.
 *   3. What is not taken stays in the warehouse. The office closes the GRN when it is done;
 *      the cartons not taken are free again for a later GRN.
 */
class Releases
{
    /** @param  array<int, int>  $lines  container item id => cartons */
    public static function issue(Customer $customer, Warehouse $warehouse, array $lines, string $date, array $rent = [], ?string $receiver = null, ?string $phone = null, ?string $notes = null): Grn
    {
        $lines = array_filter(array_map('intval', $lines), fn (int $cartons) => $cartons > 0);
        if (! $lines) {
            throw new UserError(__('Write how many cartons the customer takes from at least one line.'));
        }

        return DB::transaction(function () use ($customer, $warehouse, $lines, $date, $rent, $receiver, $phone, $notes) {
            $items = ContainerItem::with('container')->whereIn('id', array_keys($lines))->lockForUpdate()->get()->keyBy('id');
            foreach ($lines as $id => $cartons) {
                $item = $items[$id] ?? null;
                if (! $item || (int) $item->customer_id !== (int) $customer->id || (int) $item->warehouse_id !== (int) $warehouse->id) {
                    throw new UserError(__('These goods are not in this warehouse for this customer.'));
                }
                if ($cartons > $item->available()) {
                    throw new UserError(__('Only :count cartons of ":goods" are free in the warehouse.', ['count' => $item->available(), 'goods' => $item->description]));
                }
            }

            $branch = current_branch();
            $grn = Grn::create([
                'branch_id' => $branch->id, 'number' => Sequence::next('GRN'), 'date' => $date, 'customer_id' => $customer->id, 'warehouse_id' => $warehouse->id,
                'receiver_name' => $receiver, 'receiver_phone' => $phone, 'status' => 'issued', 'notes' => $notes, 'issued_by' => auth()->id(),
            ]);
            foreach ($lines as $id => $cartons) {
                $grn->lines()->create(['container_item_id' => $id, 'cartons' => $cartons]);
            }

            $amount = Num::money($rent['amount'] ?? 0);
            if (Num::isPositive($amount)) {
                $paid = ! empty($rent['account_id']) ? Account::with('currency')->where('branch_id', $branch->id)->findOrFail($rent['account_id']) : null;
                $currency = $paid?->currency ?? Currency::findOrFail($rent['currency_id'] ?? Currency::base()->id);
                $rate = Rates::pick($branch, $currency, $rent['rate'] ?? null);
                $base = Rates::usd($amount, $rate);
                $grn->update(['rent_currency_id' => $currency->id, 'rent_amount' => $amount, 'rent_rate' => $rate, 'rent_base' => $base, 'rent_paid_account_id' => $paid?->id]);

                $debit = $paid ?? Accounts::customer($branch, $customer, $currency);
                Ledger::post($branch, 'warehouse_rent', $date, __('Warehouse rent :grn · :customer', ['grn' => $grn->number, 'customer' => $customer->name]), [
                    ['account' => $debit, 'debit' => $amount, 'base' => $base],
                    ['account' => Accounts::income($branch, 'warehouse_income'), 'credit' => $base],
                ], $grn);
            }
            audit('created', $grn, $grn->number.' '.$customer->name);

            return $grn;
        });
    }

    /** Whether this user may hand over the goods of this warehouse. */
    public static function mayDeliver(User $user, Warehouse $warehouse): bool
    {
        return $user->isAdmin() || ($user->can('warehouse.manage') && ((int) $warehouse->manager_id === (int) $user->id || ! Warehouse::onlyManages($user) && $user->can('grn.manage')));
    }

    /** @param  array<int, int>  $cartons  grn line id => cartons handed over now */
    public static function deliver(Grn $grn, array $cartons, string $date, ?string $receivedBy = null, ?string $vehicle = null, ?string $note = null, array $more = []): GrnDelivery
    {
        if (! $grn->isOpen()) {
            throw new UserError(__('This GRN is not open.'));
        }
        if (! self::mayDeliver(auth()->user(), $grn->warehouse)) {
            throw new UserError(__('Only the manager of :warehouse hands these goods over.', ['warehouse' => $grn->warehouse->name]));
        }
        $cartons = array_filter(array_map('intval', $cartons), fn (int $n) => $n > 0);
        if (! $cartons) {
            throw new UserError(__('Write how many cartons are handed over.'));
        }

        return DB::transaction(function () use ($grn, $cartons, $date, $receivedBy, $vehicle, $note, $more) {
            $lines = $grn->lines()->with('item')->lockForUpdate()->get()->keyBy('id');
            $delivery = GrnDelivery::create([
                'grn_id' => $grn->id, 'number' => Sequence::next('DN'), 'date' => $date, 'received_by' => $receivedBy, 'vehicle' => $vehicle, 'note' => $note,
                'receiver_phone' => $more['receiver_phone'] ?? null, 'driver_name' => $more['driver_name'] ?? null, 'driver_phone' => $more['driver_phone'] ?? null,
                'delivered_by' => auth()->id(),
            ]);
            foreach ($cartons as $lineId => $count) {
                $line = $lines[$lineId] ?? null;
                if (! $line) {
                    throw new UserError(__('This line is not on the GRN.'));
                }
                if ($count > $line->remaining()) {
                    throw new UserError(__('Only :count cartons of ":goods" are left on this GRN.', ['count' => $line->remaining(), 'goods' => $line->item->description]));
                }
                $delivery->lines()->create(['grn_line_id' => $line->id, 'cartons' => $count]);
                $line->increment('delivered', $count);
                $line->item->increment('cartons_delivered', $count);
            }
            self::restatus($grn);
            audit('delivered', $grn, $grn->number.' '.$delivery->number.' '.array_sum($cartons).' cartons');

            return $delivery;
        });
    }

    /** A DN made by mistake: its cartons go back on the GRN and into the warehouse stock. */
    public static function cancelDelivery(GrnDelivery $delivery, ?string $reason = null): void
    {
        $grn = $delivery->grn;
        if ($delivery->isCancelled()) {
            return;
        }
        if (! $grn->isOpen() && $grn->status !== 'delivered') {
            throw new UserError(__('The GRN of this DN is closed. Its DNs cannot be cancelled.'));
        }
        if (! self::mayDeliver(auth()->user(), $grn->warehouse)) {
            throw new UserError(__('Only the manager of :warehouse hands these goods over.', ['warehouse' => $grn->warehouse->name]));
        }

        DB::transaction(function () use ($delivery, $grn, $reason) {
            foreach ($delivery->lines()->with('line.item')->get() as $row) {
                $row->line->decrement('delivered', $row->cartons);
                $row->line->item->decrement('cartons_delivered', $row->cartons);
            }
            $delivery->update(['cancelled_at' => now(), 'cancel_reason' => $reason]);
            self::restatus($grn);
            audit('cancelled', $delivery, $delivery->label().' '.$grn->number);
        });
    }

    /** Issued (nothing out yet), partly delivered, or delivered (nothing left). */
    private static function restatus(Grn $grn): void
    {
        $lines = $grn->lines()->get();
        $out = (int) $lines->sum('delivered');
        $left = $lines->sum(fn ($l) => $l->remaining());
        $grn->update(['status' => $out === 0 ? 'issued' : ($left > 0 ? 'partial' : 'delivered')]);
    }

    /** The office confirms the GRN is done; cartons not taken stay in the warehouse, free for a later GRN. */
    public static function close(Grn $grn, ?string $note = null): void
    {
        if (! in_array($grn->status, ['issued', 'partial', 'delivered'], true)) {
            throw new UserError(__('This GRN is already closed.'));
        }
        $grn->update(['status' => 'closed', 'closed_at' => now(), 'closed_by' => auth()->id(), 'close_note' => $note]);
        audit('closed', $grn, $grn->number);
    }

    /** A GRN nothing was handed over on can be cancelled; its rent is taken back. */
    public static function cancel(Grn $grn, ?string $reason = null): void
    {
        if ($grn->activeDeliveries()->exists()) {
            throw new UserError(__('Goods were already handed over on this GRN. Close it instead.'));
        }
        if ($grn->status === 'cancelled') {
            return;
        }
        DB::transaction(function () use ($grn, $reason) {
            $grn->update(['status' => 'cancelled', 'cancelled_at' => now(), 'close_note' => $reason]);
            Ledger::voidSource($grn, $reason);
        });
    }

    /**
     * Rent a line would pay today at the warehouse's rate: days stored after the free days,
     * times the units of the line (cartons, CBM, tons) times the rate of a day. USD.
     */
    public static function suggestedRent(ContainerItem $item, int $cartons, ?Warehouse $warehouse = null): array
    {
        $warehouse ??= $item->warehouse;
        $since = $item->container?->unloaded_date;
        if (! $warehouse || ! $since || ! Num::isPositive($warehouse->rent_rate) || $item->cartons <= 0) {
            return ['days' => 0, 'amount' => '0.00'];
        }
        $days = max(0, (int) $since->diffInDays(today()) - (int) $warehouse->free_days);
        $share = Num::div($cartons, $item->cartons);
        $units = match ($warehouse->rent_basis) {
            'cbm' => Num::mul($item->cbm, $share),
            'ton' => Num::mul(Num::div($item->weight, 1000), $share),
            'fixed' => '1',
            default => (string) $cartons,
        };
        $amount = $warehouse->rent_basis === 'fixed' ? Num::mul($warehouse->rent_rate, $days) : Num::mul(Num::mul($units, $warehouse->rent_rate), $days);

        return ['days' => $days, 'amount' => Num::money($amount)];
    }
}
