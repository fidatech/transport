@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Models\Container; use App\Support\Num; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ ! empty($f['from']) ? fmt_date($from).' – '.fmt_date($to) : __('All') }}</div>@endsection

@section('content')
@include('reports._head', ['subtitle' => ! empty($f['from']) || ! empty($f['to']) ? fmt_date($from).' – '.fmt_date($to) : __('All containers')])
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end mb-3 no-print">
        @if (! empty($branches))<div class="col-12 col-md-auto"><label class="form-label small mb-1">{{ __('Branch') }}</label><select class="form-select" name="branch" data-plain>@foreach ($branches as $id => $name)<option value="{{ $id }}" @selected((string) $chosen === (string) $id)>{{ $name }}</option>@endforeach</select></div>@endif
        @include('partials.date-filter', ['from' => $f['from'] ?? null, 'to' => $f['to'] ?? null])
        <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Status') }}</label><select class="form-select" name="status" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::STATUSES as $k => $t)<option value="{{ $k }}" @selected(($f['status'] ?? '') === $k)>{{ __($t) }}</option>@endforeach</select></div>
        <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('From country') }}</label><select class="form-select" name="origin" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::COUNTRIES as $c)<option value="{{ $c }}" @selected(($f['origin'] ?? '') === $c)>{{ __($c) }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
    </form>

    <div class="ct-money mb-3">
        <div><small>{{ __('Income') }}</small><strong dir="ltr">{{ money($income) }}</strong></div>
        <div><small>{{ __('Expenses') }}</small><strong dir="ltr">{{ money($cost) }}</strong></div>
        <div class="{{ Num::isNegative($profit) ? 'is-loss' : 'is-profit' }}"><small>{{ __('Profit') }}</small><strong dir="ltr">{{ money($profit) }}</strong></div>
    </div>

    <div class="table-responsive">
    <table class="table table-hover w-100">
        <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th class="text-end">{{ __('Lines') }}</th><th class="text-end">CBM</th><th class="text-end">{{ __('Income') }}</th>
            @foreach ($kinds as $k)<th class="text-end">{{ $k->label() }}</th>@endforeach
            <th class="text-end">{{ __('Expenses') }}</th><th class="text-end">{{ __('Profit') }}</th><th class="text-end">%</th></tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td><a href="{{ route('containers.show', ['id' => $r['container']->id]) }}">{{ $r['container']->code }}</a><div class="small text-muted" dir="ltr">{{ $r['container']->number }}</div></td>
                    <td>{{ $r['container']->statusLabel() }}</td>
                    <td class="text-end">{{ $r['container']->items_count }}</td>
                    <td class="text-end" dir="ltr">{{ number_format((float) $r['container']->cbm_total, 3) }}</td>
                    <td class="text-end" dir="ltr">{{ money($r['income']) }}</td>
                    @foreach ($kinds as $k)<td class="text-end" dir="ltr">{{ isset($r['kinds'][$k->id]) ? money($r['kinds'][$k->id]) : '' }}</td>@endforeach
                    <td class="text-end" dir="ltr">{{ money($r['cost']) }}</td>
                    <td class="text-end fw-semibold {{ Num::isNegative($r['profit']) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($r['profit']) }}</td>
                    <td class="text-end">{{ $r['margin'] === null ? '' : $r['margin'].'%' }}</td>
                </tr>
            @empty
                <tr><td colspan="{{ 8 + $kinds->count() }}" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
            @endforelse
        </tbody>
        @if ($rows->isNotEmpty())
            <tfoot><tr class="fw-bold"><td colspan="4">{{ __('Total') }}</td><td class="text-end" dir="ltr">{{ money($income) }}</td>
                @foreach ($kinds as $k)<td class="text-end" dir="ltr">{{ money(Num::sum($rows->map(fn ($r) => $r['kinds'][$k->id] ?? 0))) }}</td>@endforeach
                <td class="text-end" dir="ltr">{{ money($cost) }}</td><td class="text-end" dir="ltr">{{ money($profit) }}</td><td></td></tr></tfoot>
        @endif
    </table>
    </div>
</div></div>
@endsection
