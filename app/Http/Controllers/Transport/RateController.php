<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Services\Rates;
use App\Support\Num;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Exchange rates of a branch: how many units of each currency one US dollar buys. */
class RateController extends Controller
{
    public function index(): View
    {
        Gate::authorize('currencies.view');
        $branch = current_branch();

        return view('transport.rates', [
            'currencies' => Currency::active()->where('is_base', false)->orderBy('sort')->get(),
            'rates' => Rates::all($branch),
            'history' => ExchangeRate::with(['currency', 'creator'])->where('branch_id', $branch->id)->latest('id')->limit(100)->get(),
            'canManage' => auth()->user()->can('currencies.manage'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('currencies.manage');
        $data = $request->validate(['rates' => ['array'], 'rates.*.rate' => ['nullable', 'numeric', 'gt:0']]);
        $branch = current_branch();
        $changed = 0;
        foreach ($data['rates'] ?? [] as $currencyId => $row) {
            $currency = Currency::active()->where('is_base', false)->find($currencyId);
            if (! $currency || empty($row['rate'])) {
                continue;
            }
            $now = Rates::current($branch, $currency);
            if ($now === null || Num::cmp(Num::round($row['rate'], 6), $now) !== 0) {
                Rates::set($branch, $currency, $row['rate']);
                $changed++;
            }
        }

        return back()->with('success', $changed ? __('Exchange rates saved.') : __('Nothing changed.'));
    }
}
