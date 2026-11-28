<?php

namespace App\Services\Transport;

use App\Exceptions\UserError;
use App\Models\Container;
use App\Models\ContainerEvent;
use App\Models\ContainerItem;
use App\Models\Currency;
use App\Models\Customer;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Rates;
use App\Services\Sequence;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/**
 * Containers and their goods. Every goods line is charged to its customer at once: the
 * customer's account is debited (he owes) and freight income is credited. A changed line
 * takes its old charge back and is charged again; a deleted line takes its charge back.
 */
class Cargo
{
    public static function create(array $data): Container
    {
        return DB::transaction(function () use ($data) {
            $container = Container::create($data + [
                'branch_id' => current_branch()->id,
                'code' => Sequence::next('CN'),
                'status' => 'loading',
                'created_by' => auth()->id(),
            ]);
            ContainerEvent::create(['container_id' => $container->id, 'date' => $data['loading_date'] ?? today_iso(), 'status' => 'loading', 'location' => trim(($data['origin_city'] ?? '').' '.($data['origin_country'] ?? '')) ?: null, 'note' => __('Container opened'), 'created_by' => auth()->id()]);

            return $container;
        });
    }

    /** Work out the money of a goods line from what was typed. */
    public static function price(array $data, Container $container): array
    {
        $currency = Currency::findOrFail($data['currency_id']);
        $rate = Rates::pick($container->branch, $currency, $data['exchange_rate'] ?? null);
        $line = new ContainerItem($data);
        $quantity = $line->chargedQuantity();
        $amount = ($data['basis'] ?? 'cbm') === 'fixed' ? Num::money($data['rate'] ?? 0) : Num::money(Num::mul($quantity, $data['rate'] ?? 0));
        $discount = Num::money($data['discount'] ?? 0);
        if (Num::cmp($discount, $amount) === 1) {
            throw new UserError(__('The discount cannot be more than the amount.'));
        }
        $total = Num::money(Num::sub($amount, $discount));

        return ['exchange_rate' => $rate, 'amount' => $amount, 'discount' => $discount, 'total' => $total, 'base_total' => Rates::usd($total, $rate)];
    }

    public static function addItem(Container $container, array $data): ContainerItem
    {
        self::guardChangeable($container);

        return DB::transaction(function () use ($container, $data) {
            $item = $container->items()->create($data + self::price($data, $container) + [
                'warehouse_id' => in_array($container->status, ['unloaded', 'completed'], true) ? $container->warehouse_id : null,
                'created_by' => auth()->id(),
            ]);
            self::charge($item);

            return $item;
        });
    }

    public static function updateItem(ContainerItem $item, array $data): ContainerItem
    {
        $container = $item->container;
        self::guardChangeable($container);
        if (isset($data['cartons']) && (int) $data['cartons'] < (int) $item->cartons_delivered) {
            throw new UserError(__(':count cartons of this line were already handed over. The line cannot have fewer.', ['count' => $item->cartons_delivered]));
        }

        return DB::transaction(function () use ($item, $data, $container) {
            Ledger::voidSource($item, __('Goods line changed'));
            $item->update($data + self::price($data + $item->only(['cbm', 'weight', 'cartons', 'pieces', 'basis', 'rate', 'currency_id']), $container));
            self::charge($item->fresh());

            return $item;
        });
    }

    public static function deleteItem(ContainerItem $item): void
    {
        self::guardChangeable($item->container);
        if ($item->grnLines()->exists()) {
            throw new UserError(__('This line is on a GRN. It cannot be deleted.'));
        }

        DB::transaction(function () use ($item) {
            Ledger::voidSource($item, __('Goods line deleted'));
            $item->delete();
        });
    }

    /** Debit the customer, credit freight income. Nothing is posted for a line that costs nothing. */
    private static function charge(ContainerItem $item): void
    {
        if (! Num::isPositive($item->total)) {
            return;
        }
        $container = $item->container;
        $branch = $container->branch;
        $customer = $item->customer ?? Customer::findOrFail($item->customer_id);

        Ledger::post($branch, 'freight', today_iso(), __('Freight :container: :goods', ['container' => $container->label(), 'goods' => $item->description]), [
            ['account' => Accounts::customer($branch, $customer, $item->currency), 'debit' => $item->total, 'base' => $item->base_total],
            ['account' => Accounts::income($branch, 'freight_income'), 'credit' => $item->base_total],
        ], $item);
    }

    private static function guardChangeable(Container $container): void
    {
        if ($container->status === 'completed') {
            throw new UserError(__('This container is completed. Its goods cannot be changed.'));
        }
        if (! $container->isOpen() && ! auth()->user()?->isAdmin()) {
            throw new UserError(__('Goods can be added or changed only while the container is loading. Ask the administrator.'));
        }
    }

    /**
     * Move a container along its way. Arriving, unloading and completing write their dates; unloading
     * puts its goods into the warehouse. Every move is a line of its tracking.
     */
    public static function move(Container $container, string $status, string $date, ?string $location = null, ?string $note = null, ?int $warehouseId = null): void
    {
        if (! array_key_exists($status, Container::STATUSES)) {
            throw new UserError(__('Unknown status.'));
        }
        if ($status === 'sealed' && $container->items()->doesntExist()) {
            throw new UserError(__('A container without goods cannot be sealed.'));
        }
        if ($status === 'unloaded' && ! ($warehouseId ?: $container->warehouse_id)) {
            throw new UserError(__('Choose the warehouse the goods are unloaded in.'));
        }

        DB::transaction(function () use ($container, $status, $date, $location, $note, $warehouseId) {
            $changes = ['status' => $status];
            match ($status) {
                'shipped' => $changes['shipping_date'] = $container->shipping_date ?? $date,
                'arrived' => $changes['arrival_date'] = $date,
                'unloaded' => $changes += ['unloaded_date' => $date, 'arrival_date' => $container->arrival_date ?? $date, 'warehouse_id' => $warehouseId ?: $container->warehouse_id],
                default => null,
            };
            $container->update($changes);
            if ($status === 'unloaded') {
                $container->items()->update(['warehouse_id' => $container->warehouse_id]);
            }
            ContainerEvent::create(['container_id' => $container->id, 'date' => $date, 'status' => $status, 'location' => $location, 'note' => $note, 'created_by' => auth()->id()]);
            audit('status', $container, $container->label().' → '.$status);
        });
    }

    /** A container is deleted only while it has nothing on it. */
    public static function delete(Container $container): void
    {
        if ($container->items()->exists() || $container->expenses()->whereNull('cancelled_at')->exists()) {
            throw new UserError(__('This container has goods or expenses. Remove them first.'));
        }
        DB::transaction(function () use ($container) {
            $container->events()->delete();
            $container->delete();
        });
    }
}
