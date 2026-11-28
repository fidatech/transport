<?php

namespace App\Services;

use App\Exceptions\UserError;
use App\Models\Branch;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Support\Num;

/**
 * Exchange rates. A rate is how many units of a currency one US dollar buys (1 USD = 70 AFN,
 * 1 USD = 7.2 CNY). Every office writes its own; the newest one is offered on every form,
 * and the person who writes the form may change it for that paper.
 */
class Rates
{
    /** Units of the currency for one USD in this office, or null when no rate was written yet. */
    public static function current(Branch $branch, Currency $currency): ?string
    {
        if ($currency->is_base) {
            return '1';
        }

        $rate = ExchangeRate::where('branch_id', $branch->id)->where('currency_id', $currency->id)->orderByDesc('id')->value('rate');

        return $rate === null ? null : Num::round($rate, 6);
    }

    /** The rate of every active currency in this office: [currency id => rate or null]. */
    public static function all(Branch $branch): array
    {
        $out = [];
        foreach (Currency::active()->orderBy('sort')->get() as $currency) {
            $out[$currency->id] = self::current($branch, $currency);
        }

        return $out;
    }

    public static function set(Branch $branch, Currency $currency, mixed $rate): ExchangeRate
    {
        if (! Num::isPositive($rate)) {
            throw new UserError(__('A rate must be more than zero.'));
        }

        return ExchangeRate::create([
            'branch_id' => $branch->id,
            'currency_id' => $currency->id,
            'rate' => Num::round($rate, 6),
            'created_by' => auth()->id(),
        ]);
    }

    /** The rate written on a form, or the office's rate when the form left it empty. */
    public static function pick(Branch $branch, Currency $currency, mixed $written = null): string
    {
        if ($currency->is_base) {
            return '1';
        }
        if ($written !== null && $written !== '' && Num::isPositive($written)) {
            return Num::round($written, 6);
        }
        $rate = self::current($branch, $currency);
        if ($rate === null) {
            throw new UserError(__('There is no rate for :currency yet. Write the rate on the form or on the Exchange Rates page.', ['currency' => $currency->code]));
        }

        return $rate;
    }

    /** USD value of an amount at a rate (units for one USD). */
    public static function usd(mixed $amount, mixed $rate): string
    {
        return Num::money(Num::div($amount, Num::isPositive($rate) ? $rate : '1'));
    }

    /** The value of an amount in USD at the office's rate. */
    public static function toBase(mixed $amount, Currency $currency, Branch $branch): string
    {
        return $currency->is_base ? Num::money($amount) : self::usd($amount, self::pick($branch, $currency));
    }

    /** How many units of $to one unit of $from is worth, from the two USD rates. */
    public static function cross(Branch $branch, Currency $from, Currency $to): string
    {
        return Num::round(Num::div(self::pick($branch, $to), self::pick($branch, $from)), 6);
    }
}
