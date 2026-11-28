<?php

namespace App\Services;

use App\Models\AccountCategory;
use App\Models\Currency;

/** The chart of accounts and the currencies every transport company starts with. Safe to run again. */
class Chart
{
    /** key => [name, Dari name, nature, cost of a container] */
    public const CATEGORIES = [
        'cash' => ['Cash', 'پول نقد', 'asset', false],
        'bank' => ['Bank accounts', 'حسابات بانکی', 'asset', false],
        'sarafi' => ['Sarafi accounts', 'حسابات صرافی', 'asset', false],
        // what a customer owes for the carriage of his goods (debit) or paid in advance (credit)
        'customer_account' => ['Customer accounts', 'حسابات مشتریان', 'asset', false],
        'employee_account' => ['Employee advances', 'پیشکی کارمندان', 'asset', false],
        'receivable' => ['Other receivables', 'سایر طلبات', 'asset', false],
        'prepayment' => ['Prepayments', 'پیش پرداخت ها', 'asset', false],
        'other_asset' => ['Other assets', 'سایر دارایی ها', 'asset', false],
        'interbranch' => ['Settlement between offices', 'تصفیه بین دفاتر', 'asset', false],
        'branch_due_from' => ['Due from offices', 'طلبات از دفاتر', 'asset', false],
        'tangible_asset' => ['Tangible assets', 'دارایی های ملموس', 'asset', false],
        'tangible_depreciation' => ['Depreciation of tangible assets', 'استهلاک دارایی های ملموس', 'asset', false],
        'intangible_asset' => ['Intangible assets', 'دارایی های غیر ملموس', 'asset', false],
        'intangible_amortisation' => ['Amortisation of intangible assets', 'استهلاک دارایی های غیر ملموس', 'asset', false],

        // what an agent spent for the company and is owed back (credit), or was paid in advance (debit)
        'agent_account' => ['Agent accounts', 'حسابات نماینده ها', 'liability', false],
        'payable' => ['Accounts payable', 'حسابات قابل پرداخت', 'liability', false],
        'bills_payable' => ['Bills payable', 'بل های قابل پرداخت', 'liability', false],
        'tax_payable' => ['Tax payable', 'مالیات قابل پرداخت', 'liability', false],
        'other_liability' => ['Other liabilities', 'سایر بدهی ها', 'liability', false],
        'branch_due_to' => ['Due to the main office', 'بدهی به دفتر مرکزی', 'liability', false],

        'capital' => ["Partners' capital", 'سرمایه شرکاء', 'equity', false],
        'representative_funds' => ["Office manager's own funds", 'وجوه شخصی مدیر دفتر', 'equity', false],
        'opening_balance' => ['Opening balances', 'بیلانس های افتتاحیه', 'equity', false],
        'retained_earnings' => ['Profit or loss of previous years', 'مفاد / ضرر سال گذشته', 'equity', false],

        'freight_income' => ['Freight income', 'عواید کرایه بار', 'income', false],
        'warehouse_income' => ['Warehouse rent income', 'عواید کرایه گدام', 'income', false],
        'commission_income' => ['Commission income', 'عواید کمیشن', 'income', false],
        'exchange_income' => ['Gain or loss on currency exchange', 'مفاد / ضرر تبادله اسعار', 'income', false],
        'other_income' => ['Other income', 'سایر عواید', 'income', false],

        'cx_customs' => ['Customs duty', 'محصول گمرکی', 'expense', true],
        'cx_transport' => ['Transport and freight', 'کرایه انتقالات', 'expense', true],
        'cx_agent' => ['Agent allowance and commission', 'حق الزحمه و کمیشن نماینده', 'expense', true],
        'cx_port' => ['Port and terminal charges', 'مصارف بندر و ترمینل', 'expense', true],
        'cx_border' => ['Border and transit fees', 'مصارف سرحد و ترانزیت', 'expense', true],
        'cx_labour' => ['Loading and unloading labour', 'مزدوری بارگیری و تخلیه', 'expense', true],
        'cx_demurrage' => ['Demurrage and detention', 'جریمه تاخیر کانتینر', 'expense', true],
        'cx_documents' => ['Documents and clearance', 'اسناد و ترخیص', 'expense', true],
        'cx_other' => ['Other container costs', 'سایر مصارف کانتینر', 'expense', true],

        'expense_staff' => ['Salaries and staff', 'معاشات و کارمندان', 'expense', false],
        'expense_rent' => ['Office and warehouse rent', 'کرایه دفتر و گدام', 'expense', false],
        'expense_fuel' => ['Fuel', 'مصارف سوخت', 'expense', false],
        'expense_telephone' => ['Telephone and internet', 'تیلیفون و انترنت', 'expense', false],
        'expense_utilities' => ['Electricity and water', 'برق و آب', 'expense', false],
        'expense_admin' => ['Office expenses', 'مصارف دفتری', 'expense', false],
        'expense_marketing' => ['Marketing', 'بازاریابی', 'expense', false],
        'expense_fees' => ['Fees and licences', 'فیس ها و جواز', 'expense', false],
        'expense_other' => ['Other expenses', 'سایر مصارفات', 'expense', false],
        'depreciation' => ['Depreciation', 'استهلاک', 'expense', false],
        'income_tax' => ['Tax', 'مالیه', 'expense', false],
    ];

    /** code => [name, Dari name, symbol, active from the start] */
    public const CURRENCIES = [
        'USD' => ['US Dollar', 'دالر امریکایی', '$', true],
        'AFN' => ['Afghani', 'افغانی', '؋', true],
        'CNY' => ['Chinese Yuan', 'یوان چین', '¥', true],
        'AED' => ['UAE Dirham', 'درهم امارات', 'AED', true],
        'TRY' => ['Turkish Lira', 'لیره ترکیه', '₺', true],
        'IRR' => ['Iranian Rial', 'ریال ایران', 'IRR', true],
        'PKR' => ['Pakistani Rupee', 'کلدار پاکستانی', '₨', true],
        'EUR' => ['Euro', 'یورو', '€', false],
        'INR' => ['Indian Rupee', 'کلدار هندی', '₹', false],
        'SAR' => ['Saudi Riyal', 'ریال سعودی', 'SAR', false],
    ];

    public static function seed(): void
    {
        $sort = 0;
        foreach (self::CATEGORIES as $key => [$name, $local, $nature, $container]) {
            $sort += 10;
            // what a company changed (a name) is kept
            AccountCategory::firstOrCreate(['key' => $key], ['name' => $name, 'name_local' => $local, 'nature' => $nature, 'is_container_cost' => $container, 'is_system' => true, 'sort' => $sort]);
        }

        $sort = 0;
        foreach (self::CURRENCIES as $code => [$name, $local, $symbol, $active]) {
            $sort += 10;
            Currency::firstOrCreate(['code' => $code], ['name' => $name, 'name_local' => $local, 'symbol' => $symbol, 'quote_unit' => 1, 'is_base' => $code === 'USD', 'is_active' => $active, 'sort' => $sort]);
        }
    }
}
