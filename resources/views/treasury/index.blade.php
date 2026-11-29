@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('Treasury')])

@section('content')
<x-page-header :title="__('Treasury Summary')" icon="vault" :subtitle="($all ? __('All branches together') : $shown->name).' · '.fmt_date(today_iso())">
    <a class="btn btn-outline-soft" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
</x-page-header>

@if ($isMain && $branches->count() > 1)
    <form method="GET" class="row g-2 align-items-end mb-3 no-print">
        <div class="col-12 col-md-auto">
            <label class="form-label small mb-1" for="t-branch">{{ __('Branch') }}</label>
            <select class="form-select" id="t-branch" name="branch" onchange="this.form.submit()">
                <option value="all" @selected($all)>{{ __('All branches together') }}</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(! $all && $branch->id === $shown->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
    </form>
@endif

<div class="row g-3 mb-3">
    @foreach ($cards as $card)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2"><span class="badge bg-primary-subtle text-primary fs-6">{{ $card['currency']->code }}</span><span class="small text-muted">{{ $card['currency']->is_base ? '' : money($card['base']).' USD' }}</span></div>
                    <div class="fs-3 fw-semibold" dir="ltr">{{ money($card['total']) }}</div>
                    <div class="small text-muted mt-2 d-flex flex-wrap gap-3">
                        <span>{{ __('Cash') }}: {{ money($card['cash']) }}</span>
                        @unless (\App\Support\Num::isZero($card['bank']))<span>{{ __('Banks') }}: {{ money($card['bank']) }}</span>@endunless
                        @unless (\App\Support\Num::isZero($card['dab']))<span>{{ __('Sarafi') }}: {{ money($card['dab']) }}</span>@endunless
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <div class="col-12">
        <div class="alert alert-info mb-0 d-flex justify-content-between"><span>{{ __('Value of the whole treasury in USD, at the rates of the day') }}</span><strong dir="ltr">{{ money($totalBase) }} USD</strong></div>
    </div>
</div>

@if ($all && count($table) > 1)
    <div class="card">
        <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Treasury of every branch') }}</h2></div>
        <div class="card-body">
            <table class="table table-hover w-100 keep-table">
                <thead><tr><th>{{ __('Branch') }}</th>@foreach ($currencies as $currency)<th class="text-end">{{ $currency->code }}</th>@endforeach<th class="text-end">{{ __('Value in USD') }}</th></tr></thead>
                <tbody>
                    @foreach ($table as $row)
                        <tr>
                            <td><a href="{{ route('treasury.index', ['branch' => $row['branch']->id]) }}">{{ $row['branch']->name }}</a></td>
                            @foreach ($currencies as $currency)<td class="text-end text-nowrap">{{ money($row['amounts'][$currency->id]) }}</td>@endforeach
                            <td class="text-end text-nowrap">{{ money($row['base']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-semibold">
                        <td>{{ __('Total') }}</td>
                        @foreach ($currencies as $currency)<td class="text-end text-nowrap">{{ money(\App\Support\Num::sum(array_map(fn ($r) => $r['amounts'][$currency->id], $table))) }}</td>@endforeach
                        <td class="text-end text-nowrap">{{ money(\App\Support\Num::sum(array_column($table, 'base'))) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endif
@endsection
