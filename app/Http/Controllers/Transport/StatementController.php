<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\JournalLine;
use App\Models\Voucher;
use App\Services\Accounts;
use App\Services\Ledger;
use App\Support\Num;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The statement of a customer, an agent or an employee: every debit (money out, charges) and
 * credit (money in, what he paid for us) with a running balance, currency by currency.
 */
class StatementController extends Controller
{
    public function show(Request $request): View
    {
        $type = $request->route('type');
        abort_unless($request->user()->can(['customer' => 'customers.view', 'agent' => 'agents.view', 'employee' => 'hr.view'][$type]), 403);
        $party = Voucher::partyOf($type, (int) $request->route('id'));
        abort_unless($party, 404);
        $f = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'currency' => ['nullable', 'integer']]);
        $from = $f['from'] ?? now()->subMonths(3)->startOfMonth()->toDateString();
        $to = $f['to'] ?? today_iso();

        $accounts = Accounts::ofParty($type, $party->id)->when($f['currency'] ?? null, fn ($set, $c) => $set->where('currency_id', (int) $c));
        $sheets = [];
        foreach ($accounts as $account) {
            $opening = Ledger::balanceOn($account->id, $from, true);
            $running = $opening;
            $rows = [];
            $lines = JournalLine::with('entry')->where('account_id', $account->id)->where('is_void', false)
                ->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)->orderBy('date')->orderBy('id')->limit(5000)->get();
            foreach ($lines as $line) {
                $running = Num::money(Num::add($running, Num::sub($line->debit, $line->credit)));
                $rows[] = ['line' => $line, 'balance' => $running];
            }
            if ($rows || ! Num::isZero($opening)) {
                $sheets[] = ['account' => $account, 'opening' => $opening, 'rows' => $rows, 'closing' => $running,
                    'debit' => Num::money(Num::sum($lines->pluck('debit'))), 'credit' => Num::money(Num::sum($lines->pluck('credit')))];
            }
        }

        return view('transport.statement', [
            'type' => $type, 'party' => $party, 'sheets' => $sheets, 'from' => $from, 'to' => $to,
            'balance' => \App\Services\Transport\Money::balance($type, $party->id),
            'currencies' => $accounts->pluck('currency')->unique('id'),
        ]);
    }
}
