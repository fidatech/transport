@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => $title])
@php use App\Models\Container; @endphp
@section('doc')<h2>{{ $title }}</h2><div>{{ $scopeLabel }}</div><div>{{ fmt_date(today_iso()) }}</div>@endsection

@section('content')
@include('reports._head', ['subtitle' => empty($f['status']) ? __('Every container not completed') : __(Container::STATUSES[$f['status']])])
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 align-items-end mb-3 no-print">
        @if (! empty($branches))<div class="col-12 col-md-auto"><label class="form-label small mb-1">{{ __('Branch') }}</label><select class="form-select" name="branch" data-plain>@foreach ($branches as $id => $name)<option value="{{ $id }}" @selected((string) $chosen === (string) $id)>{{ $name }}</option>@endforeach</select></div>@endif
        <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Status') }}</label><select class="form-select" name="status" data-plain><option value="">{{ __('Not completed') }}</option>@foreach (Container::STATUSES as $k => $t)<option value="{{ $k }}" @selected(($f['status'] ?? '') === $k)>{{ __($t) }}</option>@endforeach</select></div>
        <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('From country') }}</label><select class="form-select" name="origin" data-plain><option value="">{{ __('All') }}</option>@foreach (Container::COUNTRIES as $c)<option value="{{ $c }}" @selected(($f['origin'] ?? '') === $c)>{{ __($c) }}</option>@endforeach</select></div>
        <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
    </form>
    <table class="table table-hover w-100">
        <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Status') }}</th><th>{{ __('From') }}</th><th>{{ __('Entry to Afghanistan') }}</th><th>{{ __('Agent') }}</th><th>{{ __('Loading date') }}</th><th>{{ __('Shipping date') }}</th><th>{{ __('ETA') }}</th><th>{{ __('Arrived') }}</th><th class="text-end">{{ __('Days late') }}</th><th>{{ __('Warehouse') }}</th></tr></thead>
        <tbody>
            @forelse ($rows as $c)
                <tr>
                    <td><a href="{{ route('containers.show', ['id' => $c->id]) }}">{{ $c->code }}</a><div class="small text-muted" dir="ltr">{{ $c->number }}</div></td>
                    <td>{{ $c->statusLabel() }}</td>
                    <td>{{ trim(($c->origin_city ? $c->origin_city.', ' : '').__($c->origin_country ?? ''), ', ') }}</td>
                    <td>{{ $c->entryPort?->name }}</td><td>{{ $c->agent?->name }}</td>
                    <td class="text-nowrap">{{ $c->loading_date ? fmt_date($c->loading_date) : '' }}</td>
                    <td class="text-nowrap">{{ $c->shipping_date ? fmt_date($c->shipping_date) : '' }}</td>
                    <td class="text-nowrap">{{ $c->eta ? fmt_date($c->eta) : '' }}</td>
                    <td class="text-nowrap">{{ $c->arrival_date ? fmt_date($c->arrival_date) : '' }}</td>
                    <td class="text-end {{ $c->daysLate() ? 'text-danger fw-semibold' : '' }}">{{ $c->daysLate() ?: '' }}</td>
                    <td>{{ $c->warehouse?->name }}</td>
                </tr>
            @empty
                <tr><td colspan="11" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
