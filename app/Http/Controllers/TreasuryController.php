<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\Currency;
use App\Support\Num;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * The treasury: how much of every currency a branch holds (cash, bank accounts and the account
 * with Da Afghanistan Bank), one branch at a time. A user sees the treasury of his own branch
 * and no other; the main branch may open any branch, or all of them added together.
 */
class TreasuryController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('accounts.view');
        $mine = current_branch();
        $isMain = $mine->isMain();
        $branches = $isMain ? Branch::withBooks()->where('is_active', true)->orderBy('id')->get() : collect([$mine]);

        // the main branch may open any branch, or all of them added together; everyone else only his own
        $all = $isMain && $branches->count() > 1 && $request->query('branch') === 'all';
        $shown = $isMain && ! $all && $request->filled('branch') ? ($branches->firstWhere('id', (int) $request->query('branch')) ?? $mine) : $mine;
        $scope = $all ? $branches : collect([$shown]);

        $accounts = Account::with(['category', 'total'])->whereIn('branch_id', $scope->pluck('id'))
            ->whereHas('category', fn ($q) => $q->whereIn('key', ['cash', 'bank', 'sarafi']))->get();
        $currencies = Currency::orderByDesc('is_base')->orderBy('code')->get()->filter(fn (Currency $c) => $c->is_active || $accounts->contains('currency_id', $c->id))->values();

        $sum = fn ($set, string $column = 'balance') => Num::money(Num::sum($set->map(fn (Account $a) => $a->total?->{$column} ?? '0')));
        $of = fn (?Branch $b, Currency $c, ?string $key = null) => $accounts->when($b, fn ($set) => $set->where('branch_id', $b->id))->where('currency_id', $c->id)->when($key, fn ($set) => $set->filter(fn (Account $a) => $a->category->key === $key));

        // the cards: one branch, or every branch added together
        $cards = [];
        foreach ($currencies as $currency) {
            $set = $of(null, $currency);
            $cards[] = [
                'currency' => $currency, 'total' => $sum($set), 'base' => $sum($set, 'base_balance'),
                'cash' => $sum($of(null, $currency, 'cash')), 'bank' => $sum($of(null, $currency, 'bank')), 'dab' => $sum($of(null, $currency, 'sarafi')),
            ];
        }

        // branch by branch, only when all of them are asked for
        $table = [];
        foreach ($all ? $branches : [] as $branch) {
            $row = ['branch' => $branch, 'amounts' => [], 'base' => $sum($accounts->where('branch_id', $branch->id), 'base_balance')];
            foreach ($currencies as $currency) {
                $row['amounts'][$currency->id] = $sum($of($branch, $currency));
            }
            $table[] = $row;
        }

        return view('treasury.index', [
            'shown' => $shown, 'all' => $all, 'isMain' => $isMain, 'branches' => $branches, 'currencies' => $currencies, 'cards' => $cards, 'table' => $table,
            'totalBase' => Num::money(Num::sum(array_column($cards, 'base'))),
        ]);
    }
}
