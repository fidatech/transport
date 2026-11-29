@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date(today_iso()) }}</div>@endsection

@section('filters')
    <div class="rp-field"><label class="form-label small mb-1" for="rf-which">{{ __('Show') }}</label>
        <select class="form-select" id="rf-which" name="which" data-plain>
            <option value="debtors" @selected($which === 'debtors')>{{ __('Debtors (owe the company)') }}</option>
            <option value="creditors" @selected($which === 'creditors')>{{ __('Paid in advance') }}</option>
            <option value="all" @selected($which === 'all')>{{ __('All') }}</option>
        </select></div>
@endsection

@section('content')
@php $top = (float) $rows->max(fn ($r) => abs((float) $r['base'])); @endphp
@include('reports._head', ['subtitle' => fmt_date(today_iso())])
@include('reports._filters', ['dates' => false])

@include('reports._stats', ['stats' => [
    [__('Debtors (owe the company)'), money($debit), 'warning', null],
    [__('Paid in advance'), money($credit), null, null],
    [__('Net balance'), money(Num::sub($debit, $credit)), null, __('more than zero: owed to the company')],
    [__('Customers'), (string) $rows->count(), null, __('in this list')],
]])

<div class="card"><div class="card-body">
    <div class="rp-find no-print"><x-icon name="magnifying-glass" /><input type="search" class="form-control" placeholder="{{ __('Find by name, code or phone') }}" aria-label="{{ __('Find by name, code or phone') }}" data-find="#party-table"></div>
    <table class="table table-hover w-100 rp-table" id="party-table" data-sortable>
        <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Phone') }}</th><th>{{ __('By currency') }}</th><th class="text-end">{{ __('Balance (USD)') }}</th><th class="no-print"></th></tr></thead>
        <tbody>
            @forelse ($rows as $r)
                @php $w = $top > 0 ? round(abs((float) $r['base']) / $top * 100) : 0; @endphp
                <tr>
                    <td class="text-nowrap">{{ $r['party']->code }}</td>
                    <td><a class="fw-semibold" href="{{ route('customers.show', ['id' => $r['party']->id]) }}">{{ $r['party']->name }}</a>@if ($r['party']->company)<div class="small text-muted">{{ $r['party']->company }}</div>@endif</td>
                    <td dir="ltr">{{ $r['party']->phone }}</td>
                    <td class="small" dir="ltr">@foreach ($r['currencies'] as $code => $amount)<span class="rp-cur">{{ $code }} {{ money($amount) }}</span>@endforeach</td>
                    <td class="text-end" data-v="{{ (float) $r['base'] }}"><span class="rp-bal {{ Num::isPositive($r['base']) ? 'is-pos' : 'is-neg' }}"><span class="rp-bal-bar"><span style="width: {{ $w }}%"></span></span><strong dir="ltr">{{ money($r['base']) }}</strong></span></td>
                    <td class="text-end no-print"><a class="btn btn-sm btn-outline-soft" href="{{ route('statements.show', ['type' => 'customer', 'id' => $r['party']->id]) }}"><x-icon name="file-lines" class="me-1" />{{ __('Statement') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="small text-muted mb-0">{{ __('More than zero: owed to the company (debit). Less than zero: owed by the company (credit).') }}</p>
</div></div>
@endsection
