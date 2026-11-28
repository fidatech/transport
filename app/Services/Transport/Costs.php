<?php

namespace App\Services\Transport;

use App\Exceptions\UserError;
use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Agent;
use App\Models\Container;
use App\Models\ContainerExpense;
use App\Models\Currency;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Services\Rates;
use App\Services\Sequence;
use App\Support\Num;
use Illuminate\Support\Facades\DB;

/**
 * A cost of a container. The cost account is debited; the money comes from a cash, bank or
 * sarafi account, or an agent paid it with his own money and the company owes it to him.
 */
class Costs
{
    public static function record(Container $container, AccountCategory $category, string $date, string $paidBy, ?Account $account, ?Agent $agent, ?Currency $currency, mixed $amount, mixed $rate, ?string $description): ContainerExpense
    {
        $amount = Num::money($amount);
        if (! Num::isPositive($amount)) {
            throw new UserError(__('The amount must be more than zero.'));
        }
        if (! $category->is_container_cost) {
            throw new UserError(__('Choose a container cost.'));
        }
        $branch = current_branch();
        if ($paidBy === 'account') {
            if (! $account || (int) $account->branch_id !== (int) $branch->id) {
                throw new UserError(__('Choose a cash, bank or sarafi account of this branch.'));
            }
            $currency = $account->currency;
        } elseif (! $agent || ! $currency) {
            throw new UserError(__('Choose the agent who paid and the currency.'));
        }

        return DB::transaction(function () use ($container, $category, $date, $paidBy, $account, $agent, $currency, $amount, $rate, $description, $branch) {
            $rate = Rates::pick($branch, $currency, $rate);
            $base = Rates::usd($amount, $rate);
            $credit = $paidBy === 'account' ? $account : Accounts::agent($branch, $agent, $currency);

            $expense = ContainerExpense::create([
                'branch_id' => $branch->id, 'number' => Sequence::next('CE'), 'container_id' => $container->id, 'account_category_id' => $category->id,
                'date' => $date, 'paid_by' => $paidBy, 'paid_account_id' => $paidBy === 'account' ? $account->id : null, 'agent_id' => $paidBy === 'agent' ? $agent->id : null,
                'currency_id' => $currency->id, 'amount' => $amount, 'exchange_rate' => $rate, 'base_amount' => $base, 'description' => $description, 'created_by' => auth()->id(),
            ]);

            Ledger::post($branch, 'container_cost', $date, trim($category->name.' · '.$container->label().($description ? ': '.$description : '')), [
                ['account' => Accounts::expense($branch, $category), 'debit' => $base],
                ['account' => $credit, 'credit' => $amount, 'base' => $base],
            ], $expense);
            audit('created', $expense, $expense->number.' '.$container->label().' '.$amount.' '.$currency->code);

            return $expense;
        });
    }

    public static function cancel(ContainerExpense $expense, ?string $reason = null): void
    {
        if ($expense->isCancelled()) {
            return;
        }
        DB::transaction(function () use ($expense, $reason) {
            $expense->update(['cancelled_at' => now()]);
            Ledger::voidSource($expense, $reason);
        });
    }
}
