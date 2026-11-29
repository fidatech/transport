<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Agent;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Voucher;
use App\Services\Accounts;
use App\Services\Rates;
use App\Services\Transport\Money;
use Illuminate\Http\JsonResponse;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Receipts (money in) and payments (money out) with customers, agents and employees. */
class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('vouchers.view');
        $kind = $request->route('kind');
        $f = $request->validate(['party_type' => ['nullable', Rule::in(array_keys(Voucher::PARTIES))], 'from' => ['nullable', 'date'], 'to' => ['nullable', 'date'], 'q' => ['nullable', 'string', 'max:60']]);
        $rows = Voucher::with(['moneyAccount', 'currency', 'partyCurrency', 'container', 'creator'])
            ->where('branch_id', viewed_branch()?->id)->where('kind', $kind)
            ->when($f['party_type'] ?? null, fn ($q, $t) => $q->where('party_type', $t))
            ->when($f['from'] ?? null, fn ($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($f['to'] ?? null, fn ($q, $d) => $q->whereDate('date', '<=', $d))
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w->where('number', 'like', "%$t%")->orWhere('description', 'like', "%$t%")->orWhere('person', 'like', "%$t%")))
            ->orderByDesc('date')->orderByDesc('id')->paginate(per_page(25))->withQueryString();

        return view('transport.vouchers.index', ['kind' => $kind, 'rows' => $rows, 'f' => $f, 'canManage' => $request->user()->can('vouchers.manage')]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('vouchers.manage');
        $branch = current_branch();

        return view('transport.vouchers.form', [
            'kind' => $request->route('kind'),
            'accounts' => Accounts::money($branch),
            'currencies' => Currency::active()->orderBy('sort')->get(),
            'rates' => Rates::all($branch),
            'customers' => Customer::active()->with('currency')->orderBy('name')->get(),
            'agents' => Agent::active()->with('currency')->orderBy('name')->get(),
            'employees' => Employee::where('is_active', true)->orderBy('name')->get(),
            'containers' => Container::where('branch_id', $branch->id)->orderByDesc('id')->limit(300)->get(),
            'party' => ['type' => $request->query('party_type', 'customer'), 'id' => (int) $request->query('party_id')],
            'container' => (int) $request->query('container') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('vouchers.manage');
        $branch = current_branch();
        $data = $request->validate([
            'party_type' => ['required', Rule::in(array_keys(Voucher::PARTIES))],
            'customer_id' => ['nullable', 'required_if:party_type,customer', 'integer'],
            'agent_id' => ['nullable', 'required_if:party_type,agent', 'integer'],
            'employee_id' => ['nullable', 'required_if:party_type,employee', 'integer'],
            'money_account_id' => ['required', Rule::exists('accounts', 'id')->where('branch_id', $branch->id)],
            'amount' => ['required', 'numeric', 'gt:0'],
            'exchange_rate' => ['nullable', 'numeric', 'gt:0'],
            'party_currency_id' => ['required', Rule::exists('currencies', 'id')->where('is_active', true)],
            'party_rate' => ['nullable', 'numeric', 'gt:0'],
            'date' => ['required', 'date'],
            'container_id' => ['nullable', Rule::exists('containers', 'id')],
            'person' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $partyId = (int) $data[$data['party_type'].'_id'];

        $voucher = Money::voucher(
            $request->route('kind'), $data['party_type'], $partyId,
            Account::with('currency')->findOrFail($data['money_account_id']), $data['amount'], $data['exchange_rate'] ?? null,
            Currency::findOrFail($data['party_currency_id']), $data['party_rate'] ?? null,
            $data['date'], $data['container_id'] ?? null, $data['person'] ?? null, $data['description'] ?? null,
        );

        return redirect()->route('vouchers.show', ['kind' => $voucher->kind, 'id' => $voucher->id])->with('success', __(':name saved.', ['name' => __(Voucher::KINDS[$voucher->kind])]).' '.$voucher->number);
    }

    /** The receipt for the printer, with the balance of the party after it. */
    public function show(Request $request): View
    {
        Gate::authorize('vouchers.view');
        $voucher = $this->find($request);

        return view('transport.vouchers.show', [
            'voucher' => $voucher,
            'party' => $voucher->party(),
            'balance' => Money::balance($voucher->party_type, (int) $voucher->party_id),
            'canManage' => $request->user()->can('vouchers.manage'),
            'waPhone' => WhatsApp::phoneOf($voucher),
        ]);
    }

    /** Opens WhatsApp with the message of the voucher written to its customer, agent or employee. */
    public function whatsapp(Request $request): RedirectResponse
    {
        Gate::authorize('vouchers.view');
        $voucher = $this->find($request);
        abort_if($voucher->isCancelled(), 404);
        audit('whatsapp', $voucher, $voucher->number.' → '.(WhatsApp::number(WhatsApp::phoneOf($voucher)) ?? '—'));

        return redirect()->away(WhatsApp::link(WhatsApp::phoneOf($voucher), WhatsApp::voucherMessage($voucher)));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Gate::authorize('vouchers.manage');
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);
        Money::cancelVoucher($this->find($request), $data['reason'] ?? null);

        return back()->with('success', __(':name cancelled.', ['name' => __('Voucher')]));
    }

    /** The balance of a party, for the form: what he owes or is owed, currency by currency. */
    public function parties(Request $request): JsonResponse
    {
        Gate::authorize('vouchers.view');
        $data = $request->validate(['type' => ['required', Rule::in(array_keys(Voucher::PARTIES))], 'id' => ['required', 'integer']]);

        return response()->json(Money::balance($data['type'], (int) $data['id']));
    }

    private function find(Request $request): Voucher
    {
        return Voucher::with(['moneyAccount', 'currency', 'partyCurrency', 'container', 'creator', 'branch'])
            ->where('branch_id', viewed_branch()?->id)->where('kind', $request->route('kind'))->findOrFail($request->route('id'));
    }
}
