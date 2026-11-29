<?php

namespace App\Support;

use App\Models\Voucher;
use App\Services\Transport\Money;

/**
 * WhatsApp messages to customers, agents and staff. A message opens in WhatsApp (on the phone, or
 * WhatsApp Web / Desktop on a computer) with the number and the text filled in: the user presses
 * Send. Numbers written the Afghan way (0799 123 456) become international (93799123456).
 */
class WhatsApp
{
    /** Pashto names of the currencies in a message. */
    private const CURRENCIES = [
        'AFN' => 'افغانی', 'USD' => 'ډالر', 'EUR' => 'یورو', 'CNY' => 'یوان', 'AED' => 'درهم', 'TRY' => 'لیره',
        'IRR' => 'ریال', 'PKR' => 'کلدار', 'SAR' => 'ریال', 'GBP' => 'پونډ', 'INR' => 'روپۍ',
    ];

    /** wa.me link that opens a chat with $phone (or lets the user pick a chat) with $text written. */
    public static function link(?string $phone, string $text): string
    {
        $number = self::number($phone);

        return 'https://wa.me/'.($number ?? '').'?text='.rawurlencode($text);
    }

    /** International number, digits only: 0799 123 456 → 93799123456, +971 50 … → 97150…; null when there is none. */
    public static function number(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '93'.substr($digits, 1);       // an Afghan number written at home
        }

        return strlen($digits) >= 8 ? $digits : null;
    }

    /** The number of the customer, agent or employee of a voucher: WhatsApp first, then the phone. */
    public static function phoneOf(Voucher $voucher): ?string
    {
        $party = $voucher->party();

        return $party ? (($party->whatsapp ?? null) ?: ($party->phone ?? null)) : null;
    }

    /**
     * The message of a receipt (money in: "جمع") or a payment (money out: "بنام"), with the balance of
     * the account now. A balance the party owes is shown less than zero and "بنام"; one in his favour
     * more than zero and "جمع", the way sarafs write it.
     */
    public static function voucherMessage(Voucher $voucher): string
    {
        $party = $voucher->party();
        $company = setting('company_name_local') ?: (setting('company_name') ?: config('app.name'));
        $code = $voucher->partyCurrency->code;
        $receipt = $voucher->kind === 'receipt';

        $lines = [
            '🏦 *'.$company.'*',
            '',
            ($receipt ? '🟢 *د جمع مسج*' : '🔴 *د بنام مسج*'),
            '👤 اکونټ: *'.($party?->name ?? '—').'*',
            '💵 مقدار: *'.number_format((float) $voucher->party_amount, 2).'* '.self::currency($code),
        ];
        if ($voucher->currency_id !== $voucher->party_currency_id) {
            $lines[] = '💱 ورکړل شوي: '.number_format((float) $voucher->amount, 2).' '.self::currency($voucher->currency->code);
        }
        $lines[] = '📅 تاریخ: '.$voucher->date->format('Y-m-d');
        if ($voucher->description) {
            $lines[] = '🗒️ تفصیل: '.$voucher->description;
        }
        $lines[] = '🔖 نمبر: '.$voucher->number;

        // the balance of the account of the voucher's currency first, then any other currency
        $rows = collect(Money::balance($voucher->party_type, (int) $voucher->party_id)['rows'])
            ->sortBy(fn ($r) => $r['currency'] === $code ? 0 : 1)->values();
        $lines[] = '';
        if ($rows->isEmpty()) {
            $lines[] = '⚪ ستاسو موجوده حساب صاف دی: *0* '.self::currency($code);
        }
        foreach ($rows as $i => $row) {
            [$mark, $rest] = explode(' ', self::balanceLine($row['balance'], $row['currency']), 2);
            $lines[] = $mark.' '.($i === 0 ? 'ستاسو موجوده حساب ده ' : '').$rest;
        }

        return rtrim(implode("\n", $lines));
    }

    /**
     * One balance as the party reads it: above zero is in his favour, جمع, green; below zero he owes,
     * بنام, red; zero is settled. The books keep it the other way round (what he owes is a debit).
     */
    public static function balanceLine(string $books, string $code): string
    {
        $his = Num::money(Num::sub('0', $books));             // his side: a debit on our books is less than zero
        if (Num::isZero($his)) {
            return '⚪ *0* '.self::currency($code).' صاف';
        }
        $positive = Num::isPositive($his);

        return ($positive ? '🟢 ' : '🔴 ').'*'.($positive ? '' : '-').self::amount(Num::abs($his)).'* '.self::currency($code).' '.($positive ? 'جمع' : 'بنام');
    }

    public static function currency(string $code): string
    {
        return self::CURRENCIES[$code] ?? $code;
    }

    /** 25,000 or 25,000.50: no decimals when there are none. */
    private static function amount(string $value): string
    {
        $s = number_format((float) $value, 2);

        return str_ends_with($s, '.00') ? substr($s, 0, -3) : $s;
    }
}
