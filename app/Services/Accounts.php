<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountCategory;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\Shareholder;

/** Accounts the system opens by itself, one set for every office that keeps books. */
class Accounts
{
    /** system key => [category key, name] */
    private const KEYS = [
        'cash' => ['cash', 'Cash'],
        'exchange_income' => ['exchange_income', 'Gain or loss on currency exchange'],
        'commission_income' => ['commission_income', 'Commission income'],
        'other_income' => ['other_income', 'Other income'],
        'retained' => ['retained_earnings', 'Profit or loss of previous years'],
    ];

    /** The branch's account for a purpose; it is opened the first time it is needed. Income accounts are in USD. */
    public static function system(Branch $branch, string $key, ?Currency $currency = null): Account
    {
        [$category, $name] = self::KEYS[$key];
        $currency ??= Currency::base();

        return Account::firstOrCreate(
            ['branch_id' => $branch->id, 'system_key' => $key, 'currency_id' => $currency->id],
            ['account_category_id' => AccountCategory::byKey($category)->id, 'name' => $key === 'cash' ? $name.' '.$currency->code : $name],
        );
    }

    /** Open (once) an account the system keeps for a purpose. */
    public static function open(Branch $branch, string $key, string $category, string $name, ?Currency $currency = null): Account
    {
        $currency ??= Currency::base();

        return Account::firstOrCreate(
            ['branch_id' => $branch->id, 'system_key' => $key, 'currency_id' => $currency->id],
            ['account_category_id' => AccountCategory::byKey($category)->id, 'name' => $name],
        );
    }

    public static function shareholder(Branch $main, Shareholder $shareholder): Account
    {
        return self::open($main, 'shareholder.'.$shareholder->id, 'capital', 'Capital of '.$shareholder->name);
    }

    /** What a dependent branch owes the main branch, in the books of the main branch. */
    public static function dueFromBranch(Branch $main, Branch $branch, Currency $currency): Account
    {
        return self::open($main, 'due_from.'.$branch->id, 'branch_due_from', 'Due from '.$branch->name.' '.$currency->code, $currency);
    }

    /** The same amount, in the books of the branch. */
    public static function dueToMain(Branch $branch, Currency $currency): Account
    {
        return self::open($branch, 'due_to_main', 'branch_due_to', 'Due to the main branch '.$currency->code, $currency);
    }

    public static function representativeFunds(Branch $branch, Currency $currency): Account
    {
        return self::open($branch, 'representative_funds', 'representative_funds', "Representative's own funds ".$currency->code, $currency);
    }

    /** The account that holds the cost of the branch's assets of one kind (tangible or intangible). */
    public static function assets(Branch $branch, string $kind): Account
    {
        return $kind === 'intangible'
            ? self::open($branch, 'intangible_assets', 'intangible_asset', 'Intangible assets')
            : self::open($branch, 'tangible_assets', 'tangible_asset', 'Tangible assets');
    }

    public static function accumulated(Branch $branch, string $kind): Account
    {
        return $kind === 'intangible'
            ? self::open($branch, 'intangible_amortisation', 'intangible_amortisation', 'Amortisation of intangible assets')
            : self::open($branch, 'tangible_depreciation', 'tangible_depreciation', 'Depreciation of tangible assets');
    }

    public static function depreciationExpense(Branch $branch): Account
    {
        return self::open($branch, 'depreciation', 'depreciation', 'Depreciation');
    }

    /** The account of a customer in an office, in one currency. Opened the first time it is needed. Debit: the customer owes. */
    public static function customer(Branch $branch, \App\Models\Customer $customer, Currency $currency): Account
    {
        return self::open($branch, 'customer.'.$customer->id, 'customer_account', $customer->name.' '.$customer->code.' '.$currency->code, $currency);
    }

    /** The account of an agent. Credit: the company owes the agent (he paid costs for it). */
    public static function agent(Branch $branch, \App\Models\Agent $agent, Currency $currency): Account
    {
        return self::open($branch, 'agent.'.$agent->id, 'agent_account', $agent->name.' '.$agent->code.' '.$currency->code, $currency);
    }

    /** The account of an employee: advances paid to him (debit). */
    public static function employee(Branch $branch, \App\Models\Employee $employee, Currency $currency): Account
    {
        return self::open($branch, 'employee.'.$employee->id, 'employee_account', $employee->name.' '.$employee->code.' '.$currency->code, $currency);
    }

    /** The account of a customer, agent or employee: [type, model]. */
    public static function party(Branch $branch, string $type, \Illuminate\Database\Eloquent\Model $party, Currency $currency): Account
    {
        return match ($type) {
            'customer' => self::customer($branch, $party, $currency),
            'agent' => self::agent($branch, $party, $currency),
            'employee' => self::employee($branch, $party, $currency),
        };
    }

    /** Every account a party has, in every office and currency. */
    public static function ofParty(string $type, int $id)
    {
        return Account::with(['currency', 'branch'])->where('system_key', $type.'.'.$id)->orderBy('branch_id')->orderBy('currency_id')->get();
    }

    /** The income account of the office for freight, warehouse rent ... (USD). */
    public static function income(Branch $branch, string $key): Account
    {
        $category = AccountCategory::byKey($key);

        return self::open($branch, 'income.'.$key, $key, $category->name);
    }

    /** Cash, bank and sarafi accounts of an office: where money is paid from and received into. */
    public static function money(Branch $branch, bool $baseOnly = false)
    {
        self::ensureCash($branch);

        return Account::active()->with(['currency', 'category'])
            ->where('branch_id', $branch->id)
            ->whereIn('account_category_id', AccountCategory::whereIn('key', ['cash', 'bank', 'sarafi'])->pluck('id'))
            ->when($baseOnly, fn ($q) => $q->where('currency_id', Currency::base()->id))
            ->orderBy('account_category_id')->orderBy('currency_id')->orderBy('name')
            ->get();
    }

    /** Accounts of what the branch owes: bills, payables, tax and other liabilities. */
    public static function liabilities(Branch $branch)
    {
        return Account::active()->with(['currency', 'category'])
            ->where('branch_id', $branch->id)
            ->whereIn('account_category_id', AccountCategory::whereIn('key', ['bills_payable', 'payable', 'tax_payable', 'other_liability'])->pluck('id'))
            ->orderBy('account_category_id')->orderBy('name')
            ->get();
    }

    public static function cash(Branch $branch, Currency $currency): Account
    {
        return self::system($branch, 'cash', $currency);
    }

    /** The office's account of one expense category (USD). */
    public static function expense(Branch $branch, AccountCategory $category): Account
    {
        $base = Currency::base();

        return Account::firstOrCreate(
            ['branch_id' => $branch->id, 'system_key' => 'category.'.$category->id, 'currency_id' => $base->id],
            ['account_category_id' => $category->id, 'name' => $category->name, 'name_local' => $category->name_local],
        );
    }

    /** A cash account for every active currency, so the cash of a branch is always on the list. */
    public static function ensureCash(Branch $branch): void
    {
        if ($branch->type === Branch::CONTRACTED) {
            return;
        }
        foreach (Currency::active()->orderBy('sort')->get() as $currency) {
            self::cash($branch, $currency);
        }
    }
}
