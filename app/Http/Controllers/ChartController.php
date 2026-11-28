<?php

namespace App\Http\Controllers;

use App\Models\AccountCategory;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** The chart of accounts: every group, and the accounts in it. */
class ChartController extends Controller
{
    public function index(): View
    {
        Gate::authorize('accounts.view');

        $counts = \App\Models\Account::where('branch_id', viewed_branch()?->id)
            ->selectRaw('account_category_id, COUNT(*) as n')->groupBy('account_category_id')->pluck('n', 'account_category_id');

        return view('chart.index', [
            'groups' => AccountCategory::orderBy('sort')->get()->groupBy('nature'),
            'counts' => $counts,
        ]);
    }
}
