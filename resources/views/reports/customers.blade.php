@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date(today_iso()) }}</div>@endsection

@section('content')
@include('reports._head', ['subtitle' => fmt_date(today_iso())])
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end mb-3 no-print">
        @if (! empty($branches))<div class="col-12 col-md-auto"><label class="form-label small mb-1">{{ __('Branch') }}</label><select class="form-select" name="branch" data-plain>@foreach ($branches as $id => $name)<option value="{{ $id }}" @selected((string) $chosen === (string) $id)>{{ $name }}</option>@endforeach</select></div>@endif
        <div class="col-auto"><label class="form-label small mb-1">{{ __('Show') }}</label>
            <select class="form-select" name="which" data-plain>
                <option value="debtors" @selected($which === 'debtors')>{{ __('Debtors (owe the company)') }}</option>
                <option value="creditors" @selected($which === 'creditors')>{{ __('Paid in advance') }}</option>
                <option value="all" @selected($which === 'all')>{{ __('All') }}</option>
            </select></div>
        <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
    </form>
    <div class="ct-money mb-3" style="grid-template-columns:repeat(2,1fr)">
        <div><small>{{ __('Debtors (owe the company)') }}</small><strong dir="ltr">{{ money($debit) }}</strong></div>
        <div><small>{{ __('Paid in advance') }}</small><strong dir="ltr">{{ money($credit) }}</strong></div>
    </div>
    <table class="table table-hover w-100">
        <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Phone') }}</th><th>{{ __('By currency') }}</th><th class="text-end">{{ __('Balance (USD)') }}</th><th class="no-print"></th></tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td>{{ $r['party']->code }}</td>
                    <td><a href="{{ route('customers.show', ['id' => $r['party']->id]) }}">{{ $r['party']->name }}</a></td>
                    <td dir="ltr">{{ $r['party']->phone }}</td>
                    <td class="small" dir="ltr">@foreach ($r['currencies'] as $code => $amount){{ $code }} {{ money($amount) }}@if (! $loop->last) · @endif @endforeach</td>
                    <td class="text-end fw-semibold {{ Num::isPositive($r['base']) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($r['base']) }}</td>
                    <td class="text-end no-print"><a class="small" href="{{ route('statements.show', ['type' => 'customer', 'id' => $r['party']->id]) }}">{{ __('Statement') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="small text-muted mb-0">{{ __('More than zero: owed to the company (debit). Less than zero: owed by the company (credit).') }}</p>
</div></div>
@endsection
