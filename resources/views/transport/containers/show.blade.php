@extends('layouts.app', ['title' => $container->code])

@php
    use App\Models\Container;
    use App\Models\ContainerDocument;
    use App\Models\ContainerItem;
    use App\Models\ContainerExpense;
    use App\Support\Num;
    $c = $container;
    $keys = array_keys(Container::STATUSES);
    $at = array_search($c->status, $keys, true);
    $next = $keys[$at + 1] ?? null;
    $usd = $currencies->firstWhere('is_base', true);
    $ratesJson = json_encode(array_map(fn ($r) => $r === null ? '' : rtrim(rtrim($r, '0'), '.'), $rates));
    $e = $editItem;
    $iv = fn (string $key, $default = null) => old($key, $e?->{$key} ?? $default);
    $profit = $totals['profit'];
    $usedCbm = $c->capacity_cbm && (float) $c->capacity_cbm > 0 ? min(100, round((float) $totals['cbm'] * 100 / (float) $c->capacity_cbm)) : null;
@endphp

@section('content')
<x-page-header :title="$c->code" icon="truck" :crumbs="[[__('Containers'), route('containers.index')], [$c->code]]" :subtitle="trim($c->number.' · '.$c->size, ' ·')">
    <div class="dropdown">
        <button class="btn btn-outline-soft dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><x-icon name="print" class="me-1" /> {{ __('Papers') }}</button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('containers.paper', ['id' => $c->id, 'paper' => 'invoice']) }}">{{ __('Invoice') }}</a></li>
            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('containers.paper', ['id' => $c->id, 'paper' => 'packing']) }}">{{ __('Packing list') }}</a></li>
            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('containers.paper', ['id' => $c->id, 'paper' => 'samples']) }}">{{ __('Sample list') }}</a></li>
            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('containers.paper', ['id' => $c->id, 'paper' => 'loading']) }}">{{ __('Loading list (by customer, with charges)') }}</a></li>
        </ul>
    </div>
    @if ($canManage)
        <a class="btn btn-outline-soft" href="{{ route('containers.edit', ['id' => $c->id]) }}"><x-icon name="pen" class="me-1" /> {{ __('Edit') }}</a>
    @endif
    @if ($canCost && $c->status !== 'completed')
        <a class="btn btn-accent" href="{{ route('container-costs.create', ['container' => $c->id]) }}"><x-icon name="plus" class="me-1" /> {{ __('Add Expense') }}</a>
    @endif
</x-page-header>

{{-- the way of the container --}}
<div class="card mb-3">
    <div class="card-body">
        <ol class="ct-steps mb-3">
            @foreach (Container::STATUSES as $key => $label)
                <li class="{{ $loop->index < $at ? 'done' : ($loop->index === $at ? 'now' : '') }}">{{ __($label) }}</li>
            @endforeach
        </ol>
        @if ($canManage && $c->status !== 'completed')
            <form method="POST" action="{{ route('containers.status', ['id' => $c->id]) }}" class="row g-2 align-items-end no-print">
                @csrf
                <div class="col-12 col-md-3"><label class="form-label small mb-1" for="st-status">{{ __('Move to') }}</label>
                    <select class="form-select" id="st-status" name="status" data-plain>
                        @foreach (Container::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($key === $next)>{{ __($label) }}</option>
                        @endforeach
                    </select></div>
                <div class="col-6 col-md-2"><label class="form-label small mb-1">{{ __('Date') }}</label><x-date name="date" :value="today_iso()" required /></div>
                <div class="col-6 col-md-2"><label class="form-label small mb-1" for="st-loc">{{ __('Location') }}</label><input class="form-control" id="st-loc" name="location" maxlength="150" placeholder="{{ __('Torkham, Bandar Abbas ...') }}"></div>
                <div class="col-12 col-md-2" data-when="status=unloaded"><label class="form-label small mb-1" for="st-wh">{{ __('Warehouse') }}</label>
                    <select class="form-select" id="st-wh" name="warehouse_id" data-plain>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected($w->id === $c->warehouse_id)>{{ $w->name }}</option>@endforeach</select></div>
                <div class="col-12 col-md"><label class="form-label small mb-1" for="st-note">{{ __('Note') }}</label><input class="form-control" id="st-note" name="note" maxlength="500"></div>
                <div class="col-auto"><button class="btn btn-primary" type="submit"><x-icon name="location-arrow" class="me-1" /> {{ __('Save') }}</button></div>
            </form>
        @endif
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><h2 class="h5 card-title mb-0">{{ __('Details') }}</h2><span class="badge bg-{{ $c->tone() }}-subtle text-{{ $c->tone() }} align-self-center">{{ $c->statusLabel() }}</span></div>
            <div class="card-body">
                <dl class="ct-facts">
                    <div><dt>{{ __('From') }}</dt><dd>{{ trim(($c->origin_city ? $c->origin_city.', ' : '').__($c->origin_country ?? ''), ', ') ?: '—' }}</dd></div>
                    <div><dt>{{ __('Loading port') }}</dt><dd>{{ $c->loadingPort?->label() ?? '—' }}</dd></div>
                    <div><dt>{{ __('Entry to Afghanistan') }}</dt><dd>{{ $c->entryPort?->label() ?? '—' }}</dd></div>
                    <div><dt>{{ __('Route') }}</dt><dd>{{ $c->route?->label() ?? '—' }}</dd></div>
                    <div><dt>{{ __('Loading agent') }}</dt><dd>@if ($c->agent)<a href="{{ route('agents.show', ['id' => $c->agent->id]) }}">{{ $c->agent->name }}</a>@else — @endif</dd></div>
                    <div><dt>{{ __('Ship line') }}</dt><dd>{{ $c->ship_line ?: '—' }}</dd></div>
                    <div><dt>{{ __('B/L number') }}</dt><dd dir="ltr">{{ $c->bl_number ?: '—' }}</dd></div>
                    <div><dt>{{ __('Seal number') }}</dt><dd dir="ltr">{{ $c->seal_number ?: '—' }}</dd></div>
                    <div><dt>{{ __('Loading date') }}</dt><dd>{{ $c->loading_date ? fmt_date($c->loading_date) : '—' }}</dd></div>
                    <div><dt>{{ __('Shipping date') }}</dt><dd>{{ $c->shipping_date ? fmt_date($c->shipping_date) : '—' }}</dd></div>
                    <div><dt>{{ __('ETA') }}</dt><dd class="{{ $c->daysLate() ? 'text-danger' : '' }}">{{ $c->eta ? fmt_date($c->eta) : '—' }}@if ($c->daysLate()) · {{ __(':days days late', ['days' => $c->daysLate()]) }}@endif</dd></div>
                    <div><dt>{{ __('Arrived') }}</dt><dd>{{ $c->arrival_date ? fmt_date($c->arrival_date) : '—' }}</dd></div>
                    <div><dt>{{ __('Warehouse') }}</dt><dd>{{ $c->warehouse?->name ?? '—' }}@if ($c->unloaded_date) · {{ fmt_date($c->unloaded_date) }}@endif</dd></div>
                    <div><dt>{{ __('Free days') }}</dt><dd>{{ $c->free_days ?? '—' }}</dd></div>
                    @if ($c->truck_number || $c->driver_name)<div><dt>{{ __('Truck and driver') }}</dt><dd>{{ trim($c->truck_number.' '.$c->driver_name.' '.$c->driver_phone) }}</dd></div>@endif
                    <div><dt>{{ __('Consignee') }}</dt><dd>{{ $c->consignee?->name ?? '—' }}</dd></div>
                    <div><dt>{{ __('Notify party') }}</dt><dd>{{ $c->notifyParty?->name ?? '—' }}</dd></div>
                </dl>
                @if ($c->notes)<p class="small text-muted mt-3 mb-0">{{ $c->notes }}</p>@endif
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Profit and loss') }} <span class="small text-muted fw-normal">USD</span></h2></div>
            <div class="card-body">
                <div class="ct-money mb-3">
                    <div><small>{{ __('Income') }}</small><strong dir="ltr">{{ money($totals['income']) }}</strong></div>
                    <div><small>{{ __('Expenses') }}</small><strong dir="ltr">{{ money($totals['cost']) }}</strong></div>
                    <div class="{{ Num::isNegative($profit) ? 'is-loss' : 'is-profit' }}"><small>{{ __('Profit') }}</small><strong dir="ltr">{{ money($profit) }}</strong></div>
                </div>
                @foreach ($costs as $label => $amount)
                    <div class="d-flex justify-content-between small border-bottom py-1"><span>{{ $label }}</span><span dir="ltr">{{ money($amount) }}</span></div>
                @endforeach
                <div class="row g-2 text-center mt-2">
                    <div class="col-3"><div class="fw-bold">{{ $totals['customers'] }}</div><div class="small text-muted">{{ __('Customers') }}</div></div>
                    <div class="col-3"><div class="fw-bold">{{ number_format($totals['cartons']) }}</div><div class="small text-muted">{{ __('Cartons') }}</div></div>
                    <div class="col-3"><div class="fw-bold" dir="ltr">{{ number_format((float) $totals['cbm'], 3) }}</div><div class="small text-muted">CBM</div></div>
                    <div class="col-3"><div class="fw-bold" dir="ltr">{{ number_format((float) $totals['weight']) }}</div><div class="small text-muted">kg</div></div>
                </div>
                @if ($usedCbm !== null)
                    <div class="small text-muted mt-3 mb-1">{{ __('Space used') }}: {{ $usedCbm }}% {{ __('of') }} {{ number_format((float) $c->capacity_cbm, 1) }} CBM</div>
                    <div class="ct-bar"><span style="width:{{ $usedCbm }}%"></span></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- goods --}}
<div class="card mb-3" id="goods">
    <div class="card-header d-flex justify-content-between align-items-center"><h2 class="h5 card-title mb-0">{{ __('Goods') }} <span class="text-muted small">({{ $c->items->count() }})</span></h2>
        @if (! $c->isOpen() && $c->status !== 'completed')<span class="small text-muted">{{ __('Goods can be added or changed only while the container is loading.') }}</span>@endif
    </div>
    <div class="card-body">
        @if ($c->items->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover w-100 keep-table">
                    <thead><tr><th>{{ __('Customer') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">{{ __('Pieces') }}</th><th class="text-end">CBM</th><th class="text-end">kg</th><th>{{ __('Charged') }}</th><th class="text-end">{{ __('Total') }}</th><th class="text-end">USD</th><th class="text-end no-print"></th></tr></thead>
                    <tbody>
                        @foreach ($c->items as $item)
                            <tr class="{{ $e && $e->id === $item->id ? 'table-warning' : '' }}">
                                <td><a href="{{ route('customers.show', ['id' => $item->customer_id]) }}">{{ $item->customer->name }}</a><div class="small text-muted">{{ $item->customer->code }}</div></td>
                                <td>{{ $item->mark }}</td>
                                <td>{{ $item->description }}@if ($item->sample_taken)<span class="badge bg-info-subtle text-info ms-1">{{ __('Sample') }}</span>@endif @if ($item->cartons_delivered)<div class="small text-muted">{{ __(':count handed over', ['count' => $item->cartons_delivered]) }}</div>@endif</td>
                                <td class="text-end">{{ number_format($item->cartons) }}</td>
                                <td class="text-end">{{ number_format($item->pieces) }}</td>
                                <td class="text-end" dir="ltr">{{ number_format((float) $item->cbm, 3) }}</td>
                                <td class="text-end" dir="ltr">{{ number_format((float) $item->weight, 2) }}</td>
                                <td class="small text-nowrap" dir="ltr">{{ rtrim(rtrim(number_format((float) $item->rate, 4), '0'), '.') }} {{ $item->currency->code }} {{ __(ContainerItem::BASES[$item->basis] ?? $item->basis) }}@if (Num::isPositive($item->discount))<div class="text-muted">− {{ money($item->discount) }}</div>@endif</td>
                                <td class="text-end text-nowrap" dir="ltr">{{ money($item->total, $item->currency->code) }}</td>
                                <td class="text-end text-nowrap" dir="ltr">{{ money($item->base_total) }}</td>
                                <td class="text-end text-nowrap no-print">
                                    @if ($canChangeGoods)
                                        <div class="act-group">
                                            <x-act kind="edit" :href="route('containers.show', ['id' => $c->id, 'item' => $item->id]).'#goods-form'" />
                                            <form method="POST" action="{{ route('containers.items.destroy', ['id' => $c->id, 'item' => $item->id]) }}" class="d-inline" data-confirm="{{ __('Delete this line? Its charge to the customer is taken back.') }}" data-confirm-ok="{{ __('Delete') }}">@csrf @method('DELETE')<x-act kind="delete" /></form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="fw-bold"><td colspan="3">{{ __('Total') }}</td><td class="text-end">{{ number_format($totals['cartons']) }}</td><td class="text-end">{{ number_format($totals['pieces']) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['cbm'], 3) }}</td><td class="text-end" dir="ltr">{{ number_format((float) $totals['weight'], 2) }}</td><td></td><td></td><td class="text-end" dir="ltr">{{ money($totals['income']) }}</td><td class="no-print"></td></tr></tfoot>
                </table>
            </div>
        @endif

        @if ($canChangeGoods)
            <form method="POST" id="goods-form" action="{{ $e ? route('containers.items.update', ['id' => $c->id, 'item' => $e->id]) : route('containers.items.store', ['id' => $c->id]) }}" class="border rounded p-3 mt-3 no-print" data-goods data-rates="{{ $ratesJson }}" data-base="{{ $usd->id }}">
                @csrf
                @if ($e) @method('PUT') @endif
                <h3 class="h6 mb-3">{{ $e ? __('Change the goods line') : __('Add goods of a customer') }}</h3>
                <div class="row g-2">
                    <div class="col-12 col-md-4"><label class="form-label small mb-1" for="g-customer">{{ __('Customer') }} <span class="text-danger">*</span></label>
                        <select class="form-select" id="g-customer" name="customer_id" required data-search {{ quick_add('customers.manage', __('Add :name', ['name' => __('Customer')]), 'customers.create') }}>
                            <option value=""></option>
                            @foreach ($customers as $cu)<option value="{{ $cu->id }}" @selected((int) $iv('customer_id') === $cu->id)>{{ $cu->label() }}</option>@endforeach
                        </select></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="g-mark">{{ __('Mark') }}</label><input class="form-control" id="g-mark" name="mark" value="{{ $iv('mark') }}" maxlength="60"></div>
                    <div class="col-6 col-md-4"><label class="form-label small mb-1" for="g-desc">{{ __('Goods') }} <span class="text-danger">*</span></label><input class="form-control" id="g-desc" name="description" value="{{ $iv('description') }}" required maxlength="255" placeholder="{{ __('Shoes, clothes, spare parts ...') }}"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="g-hs">{{ __('HS code') }}</label><input class="form-control" id="g-hs" name="hs_code" value="{{ $iv('hs_code') }}" dir="ltr" maxlength="20"></div>

                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-cartons">{{ __('Cartons') }} <span class="text-danger">*</span></label><input type="number" min="0" class="form-control" id="g-cartons" name="cartons" value="{{ $iv('cartons', 0) }}" required></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-pieces">{{ __('Pieces') }}</label><input type="number" min="0" class="form-control" id="g-pieces" name="pieces" value="{{ $iv('pieces', 0) }}"></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-cbm">CBM</label><input inputmode="decimal" class="form-control" id="g-cbm" name="cbm" value="{{ $iv('cbm', 0) }}" dir="ltr"></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-kg">{{ __('Weight (kg)') }}</label><input inputmode="decimal" class="form-control" id="g-kg" name="weight" value="{{ $iv('weight', 0) }}" dir="ltr"></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-value">{{ __('Goods value (USD)') }}</label><input inputmode="decimal" class="form-control" id="g-value" name="goods_value" value="{{ $iv('goods_value', 0) }}" dir="ltr"></div>
                    <div class="col-4 col-md-2"><label class="form-label small mb-1" for="g-basis">{{ __('Charge') }}</label>
                        <select class="form-select" id="g-basis" name="basis" data-plain>@foreach (ContainerItem::BASES as $k => $t)<option value="{{ $k }}" @selected($iv('basis', 'cbm') === $k)>{{ __($t) }}</option>@endforeach</select></div>

                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="g-rate">{{ __('Rate') }} <span class="text-danger">*</span></label><input inputmode="decimal" class="form-control" id="g-rate" name="rate" value="{{ $iv('rate', setting('default_cbm_rate', '0')) }}" required dir="ltr"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="g-cur">{{ __('Currency') }}</label>
                        <select class="form-select" id="g-cur" name="currency_id" data-plain>@foreach ($currencies as $cur)<option value="{{ $cur->id }}" @selected((int) $iv('currency_id', $usd->id) === $cur->id)>{{ $cur->code }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-2" data-rate-box><label class="form-label small mb-1" for="g-xr">1 USD = <span data-rate-code></span></label><input inputmode="decimal" class="form-control" id="g-xr" name="exchange_rate" value="{{ $iv('exchange_rate') }}" data-rate-from="currency_id" dir="ltr"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="g-disc">{{ __('Discount') }}</label><input inputmode="decimal" class="form-control" id="g-disc" name="discount" value="{{ $iv('discount', 0) }}" dir="ltr"></div>
                    <div class="col-12 col-md-4 d-flex align-items-end gap-3 small">
                        <div>{{ __('Amount') }}<div class="ct-amount-out" data-out="amount" dir="ltr">0.00</div></div>
                        <div>{{ __('Total') }}<div class="ct-amount-out" data-out="total" dir="ltr">0.00</div></div>
                        <div>USD<div class="ct-amount-out text-success" data-out="usd" dir="ltr">0.00</div></div>
                    </div>

                    <div class="col-12 col-md-2 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="g-sample" name="sample_taken" value="1" @checked($iv('sample_taken'))><label class="form-check-label" for="g-sample">{{ __('Sample taken') }}</label></div></div>
                    <div class="col-12 col-md-4"><label class="form-label small mb-1" for="g-snote">{{ __('Sample note') }}</label><input class="form-control" id="g-snote" name="sample_note" value="{{ $iv('sample_note') }}" maxlength="255"></div>
                    <div class="col-12 col-md-6"><label class="form-label small mb-1" for="g-notes">{{ __('Notes') }}</label><input class="form-control" id="g-notes" name="notes" value="{{ $iv('notes') }}" maxlength="500"></div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    @if ($e)<a class="btn btn-light-secondary" href="{{ route('containers.show', ['id' => $c->id]) }}#goods">{{ __('Cancel') }}</a>@endif
                    <button type="submit" class="btn btn-primary"><x-icon name="check" class="me-1" /> {{ $e ? __('Save') : __('Add and charge the customer') }}</button>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- customers of this container --}}
@if ($byCustomer->isNotEmpty())
    <div class="card mb-3">
        <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Customers in this container') }}</h2></div>
        <div class="card-body">
            <table class="table table-hover w-100 keep-table">
                <thead><tr><th>{{ __('Customer') }}</th><th class="text-end">{{ __('Cartons') }}</th><th class="text-end">CBM</th><th class="text-end">{{ __('Freight (USD)') }}</th><th class="text-end">{{ __('Whole balance (USD)') }}</th><th class="text-end no-print"></th></tr></thead>
                <tbody>
                    @foreach ($byCustomer as $row)
                        <tr>
                            <td><a href="{{ route('customers.show', ['id' => $row['customer']->id]) }}">{{ $row['customer']->label() }}</a></td>
                            <td class="text-end">{{ number_format($row['cartons']) }}</td>
                            <td class="text-end" dir="ltr">{{ number_format((float) $row['cbm'], 3) }}</td>
                            <td class="text-end" dir="ltr">{{ money($row['usd']) }}</td>
                            <td class="text-end fw-semibold {{ Num::isPositive($row['balance']) ? 'text-danger' : 'text-success' }}" dir="ltr">{{ money($row['balance']) }}</td>
                            <td class="text-end no-print">@can('vouchers.manage')<a class="btn btn-sm btn-light" href="{{ route('vouchers.create', ['kind' => 'receipt', 'party_type' => 'customer', 'party_id' => $row['customer']->id, 'container' => $c->id]) }}"><x-icon name="arrow-down" class="me-1" />{{ __('Receipt') }}</a>@endcan</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="small text-muted mb-0">{{ __('Balance: more than zero, the customer owes; less than zero, he paid in advance.') }}</p>
        </div>
    </div>
@endif

{{-- expenses --}}
<div class="card mb-3" id="costs">
    <div class="card-header d-flex justify-content-between align-items-center"><h2 class="h5 card-title mb-0">{{ __('Expenses of the container') }}</h2>
        @if ($canCost && $c->status !== 'completed')<a class="btn btn-sm btn-accent" href="{{ route('container-costs.create', ['container' => $c->id]) }}"><x-icon name="plus" class="me-1" /> {{ __('Add Expense') }}</a>@endif
    </div>
    <div class="card-body">
        @if ($c->expenses->isEmpty())
            <p class="text-muted mb-0">{{ __('No expenses yet: customs, transport, agent allowance, port charges ...') }}</p>
        @else
            <table class="table table-hover w-100 keep-table">
                <thead><tr><th>{{ __('No.') }}</th><th>{{ __('Date') }}</th><th>{{ __('Expense') }}</th><th>{{ __('Paid by') }}</th><th>{{ __('Details') }}</th><th class="text-end">{{ __('Amount') }}</th><th class="text-end">USD</th><th class="no-print"></th></tr></thead>
                <tbody>
                    @foreach ($c->expenses as $x)
                        <tr class="{{ $x->isCancelled() ? 'text-decoration-line-through text-muted' : '' }}">
                            <td class="text-nowrap">{{ $x->number }}</td><td class="text-nowrap">{{ fmt_date($x->date) }}</td><td>{{ $x->category->label() }}</td>
                            <td>{{ $x->payerLabel() }}</td><td>{{ $x->description }}</td>
                            <td class="text-end text-nowrap" dir="ltr">{{ money($x->amount, $x->currency->code) }}</td><td class="text-end text-nowrap" dir="ltr">{{ money($x->base_amount) }}</td>
                            <td class="text-end no-print">
                                @if ($canCost && ! $x->isCancelled())
                                    <form method="POST" action="{{ route('container-costs.destroy', ['id' => $x->id]) }}" class="d-inline" data-confirm="{{ __('Cancel this? It stays on the list, crossed out.') }}" data-confirm-ok="{{ __('Cancel it') }}">@csrf @method('DELETE')<x-act kind="cancel" /></form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="row g-3 mb-3">
    {{-- tracking --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Tracking') }}</h2></div>
            <div class="card-body">
                <ul class="timeline">
                    @foreach ($c->events as $event)
                        <li>
                            <span class="tl-dot bg-{{ Container::TONES[$event->status] ?? 'secondary' }}-subtle text-{{ Container::TONES[$event->status] ?? 'secondary' }}"><x-icon name="location-dot" /></span>
                            <div class="tl-time">{{ fmt_date($event->date) }}@if ($event->creator) · {{ $event->creator->name }}@endif</div>
                            <div class="tl-title">{{ $event->status ? __(Container::STATUSES[$event->status] ?? $event->status) : __('Update') }}@if ($event->location) · {{ $event->location }}@endif</div>
                            @if ($event->note)<div class="tl-body">{{ $event->note }}</div>@endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    {{-- scanned papers --}}
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Documents') }}</h2></div>
            <div class="card-body">
                @forelse ($c->documents as $doc)
                    <div class="d-flex align-items-center gap-2 border-bottom py-2">
                        <x-icon name="file" class="text-muted" />
                        <a href="{{ route('containers.documents.show', ['id' => $c->id, 'document' => $doc->id]) }}" target="_blank" rel="noopener" class="text-truncate">{{ __(ContainerDocument::KINDS[$doc->kind] ?? $doc->kind) }} · {{ $doc->original_name }}</a>
                        <span class="small text-muted ms-auto text-nowrap">{{ human_size($doc->size) }}</span>
                        @if ($canManage)
                            <form method="POST" action="{{ route('containers.documents.destroy', ['id' => $c->id, 'document' => $doc->id]) }}" data-confirm="{{ __('Remove this file?') }}" data-confirm-ok="{{ __('Remove') }}">@csrf @method('DELETE')<x-act kind="delete" /></form>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">{{ __('No files yet: B/L, invoice, customs papers, photos.') }}</p>
                @endforelse
                @if ($canManage)
                    <form method="POST" action="{{ route('containers.documents.store', ['id' => $c->id]) }}" enctype="multipart/form-data" class="row g-2 align-items-end mt-2 no-print">
                        @csrf
                        <div class="col-5"><select class="form-select" name="kind" aria-label="{{ __('Kind') }}" data-plain>@foreach (ContainerDocument::KINDS as $k => $t)<option value="{{ $k }}">{{ __($t) }}</option>@endforeach</select></div>
                        <div class="col-7"><input type="file" class="form-control" name="file" required aria-label="{{ __('File') }}"></div>
                        <div class="col-12 text-end"><button class="btn btn-light" type="submit"><x-icon name="upload" class="me-1" /> {{ __('Upload') }}</button></div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($canManage && $c->items->isEmpty() && $c->expenses->isEmpty())
    <form method="POST" action="{{ route('containers.destroy', ['id' => $c->id]) }}" class="text-end no-print" data-confirm="{{ __('Delete this container?') }}" data-confirm-ok="{{ __('Delete') }}">@csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" type="submit"><x-icon name="trash" class="me-1" /> {{ __('Delete the container') }}</button>
    </form>
@endif
@endsection
