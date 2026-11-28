@extends('layouts.app', ['title' => $grn->number])

@section('content')
<x-page-header :title="$grn->number" icon="file-export" :crumbs="[[__('GRNs'), route('grns.index')], [$grn->number]]" :subtitle="$grn->customer->name">
    <a class="btn btn-outline-soft" href="{{ route('grns.print', ['id' => $grn->id]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print GRN') }}</a>
    @if ($mayCancel)
        <form method="POST" action="{{ route('grns.destroy', ['id' => $grn->id]) }}" data-confirm="{{ __('Cancel this GRN? Its rent is taken back.') }}" data-confirm-ok="{{ __('Cancel it') }}">@csrf @method('DELETE')<button class="btn btn-outline-danger" type="submit"><x-icon name="ban" class="me-1" /> {{ __('Cancel') }}</button></form>
    @endif
</x-page-header>

@include('transport.grns.flow', ['step' => $grn->status === 'cancelled' ? 0 : $grn->step()])

@if (session('new_dn') && ($newDn = $grn->deliveries->firstWhere('id', session('new_dn'))))
    <div class="alert alert-success d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span><x-icon name="truck" class="me-1" /> <strong>{{ $newDn->number }}</strong> · {{ number_format($newDn->cartons()) }} {{ __('cartons') }} · {{ __('Print it for the receiver to sign; the driver carries it.') }}</span>
        <a class="btn btn-success btn-sm" href="{{ route('dns.show', ['id' => $newDn->id]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print DN') }}</a>
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-12 col-xxl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><h2 class="h5 card-title mb-0">{{ __('Goods on this GRN') }}</h2><span class="badge bg-{{ $grn->tone() }}-subtle text-{{ $grn->tone() }} align-self-center">{{ $grn->statusLabel() }}</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('grns.deliver', ['id' => $grn->id]) }}">
                    @csrf
                    <table class="table w-100 keep-table">
                        <thead><tr><th>{{ __('Container') }}</th><th>{{ __('Mark') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Allowed') }}</th><th class="text-end">{{ __('Handed over') }}</th><th class="text-end">{{ __('Left') }}</th>@if ($mayDeliver)<th style="width:130px">{{ __('Hand over now') }}</th>@endif</tr></thead>
                        <tbody>
                            @foreach ($grn->lines as $line)
                                <tr>
                                    <td>{{ $line->item->container->code }}</td><td>{{ $line->item->mark }}</td><td>{{ $line->item->description }}</td>
                                    <td class="text-end">{{ number_format($line->cartons) }}</td>
                                    <td class="text-end">{{ number_format($line->delivered) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($line->remaining()) }}</td>
                                    @if ($mayDeliver)<td><input type="number" min="0" max="{{ $line->remaining() }}" class="form-control form-control-sm" name="cartons[{{ $line->id }}]" value="{{ $line->remaining() }}" @disabled(! $line->remaining()) aria-label="{{ __('Hand over now') }}"></td>@endif
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="fw-bold"><td colspan="3">{{ __('Total') }}</td><td class="text-end">{{ number_format($grn->totalCartons()) }}</td><td class="text-end">{{ number_format($grn->deliveredCartons()) }}</td><td class="text-end">{{ number_format($grn->totalCartons() - $grn->deliveredCartons()) }}</td>@if ($mayDeliver)<td></td>@endif</tr></tfoot>
                    </table>
                    @if ($mayDeliver)
                        <div class="border rounded p-2">
                            <div class="fw-semibold small mb-2"><x-icon name="truck" class="me-1" /> {{ __('New delivery note (DN)') }}</div>
                            <div class="row g-2 align-items-end">
                                <div class="col-6 col-md-3"><label class="form-label small mb-1">{{ __('Date') }}</label><x-date name="date" :value="today_iso()" required /></div>
                                <div class="col-6 col-md-3"><label class="form-label small mb-1" for="d-by">{{ __('Received by') }}</label><input class="form-control" id="d-by" name="received_by" value="{{ $grn->receiver_name }}" maxlength="150"></div>
                                <div class="col-6 col-md-3"><label class="form-label small mb-1" for="d-ph">{{ __('Receiver phone') }}</label><input class="form-control" id="d-ph" name="receiver_phone" value="{{ $grn->receiver_phone }}" maxlength="50" dir="ltr"></div>
                                <div class="col-6 col-md-3"><label class="form-label small mb-1" for="d-veh">{{ __('Vehicle') }}</label><input class="form-control" id="d-veh" name="vehicle" maxlength="60" placeholder="{{ __('Plate number') }}"></div>
                                <div class="col-6 col-md-3"><label class="form-label small mb-1" for="d-drv">{{ __('Driver') }}</label><input class="form-control" id="d-drv" name="driver_name" maxlength="120"></div>
                                <div class="col-6 col-md-3"><label class="form-label small mb-1" for="d-dph">{{ __('Driver phone') }}</label><input class="form-control" id="d-dph" name="driver_phone" maxlength="50" dir="ltr"></div>
                                <div class="col-12 col-md-3"><label class="form-label small mb-1" for="d-note">{{ __('Note') }}</label><input class="form-control" id="d-note" name="note" maxlength="500"></div>
                                <div class="col-12 col-md-3"><button class="btn btn-success w-100" type="submit"><x-icon name="dolly" class="me-1" /> {{ __('Hand over and make the DN') }}</button></div>
                            </div>
                        </div>
                        <p class="small text-muted mt-2 mb-0">{{ __('Hand over all of it, or only some cartons: the rest stays in the warehouse on this GRN until the office closes it.') }}</p>
                    @endif
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-xxl-4">
        <div class="card h-100">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Details') }}</h2></div>
            <div class="card-body">
                <dl class="ct-facts">
                    <div><dt>{{ __('Date') }}</dt><dd>{{ fmt_date($grn->date) }}</dd></div>
                    <div><dt>{{ __('Customer') }}</dt><dd><a href="{{ route('customers.show', ['id' => $grn->customer_id]) }}">{{ $grn->customer->label() }}</a></dd></div>
                    <div><dt>{{ __('Receiver') }}</dt><dd>{{ $grn->receiver_name ?: '—' }} <span dir="ltr">{{ $grn->receiver_phone }}</span></dd></div>
                    <div><dt>{{ __('Warehouse') }}</dt><dd>{{ $grn->warehouse->name }}@if ($grn->warehouse->manager) · {{ $grn->warehouse->manager->name }}@endif</dd></div>
                    <div><dt>{{ __('Warehouse rent') }}</dt><dd dir="ltr">@if ((float) $grn->rent_amount){{ money($grn->rent_amount, $grn->rentCurrency?->code) }}@else — @endif</dd></div>
                    @if ((float) $grn->rent_amount)<div><dt>{{ __('Rent is') }}</dt><dd>{{ $grn->rentAccount ? __('Paid at the office').' · '.$grn->rentAccount->label() : __('Written on his account') }}</dd></div>@endif
                    <div><dt>{{ __('Issued by') }}</dt><dd>{{ $grn->issuer?->name }}</dd></div>
                    @if ($grn->closed_at)<div><dt>{{ __('Closed') }}</dt><dd>{{ fmt_date($grn->closed_at) }} · {{ $grn->closer?->name }}@if ($grn->close_note)<div class="small text-muted">{{ $grn->close_note }}</div>@endif</dd></div>@endif
                    @if ($grn->notes)<div><dt>{{ __('Notes') }}</dt><dd>{{ $grn->notes }}</dd></div>@endif
                </dl>
                @if ($mayClose)
                    <form method="POST" action="{{ route('grns.close', ['id' => $grn->id]) }}" class="mt-3" data-confirm="{{ __('Close this GRN? Cartons not taken stay in the warehouse, free for another GRN.') }}" data-confirm-ok="{{ __('Close') }}">
                        @csrf
                        <label class="form-label small mb-1" for="c-note">{{ __('Note') }}</label>
                        <input class="form-control mb-2" id="c-note" name="note" maxlength="500">
                        <button class="btn btn-dark w-100" type="submit"><x-icon name="lock" class="me-1" /> {{ __('Confirm and close the GRN') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2 class="h5 card-title mb-0">{{ __('Delivery notes (DN) of this GRN') }}</h2></div>
    <div class="card-body">
        @if ($grn->deliveries->isEmpty())
            <p class="text-muted mb-0">{{ __('Nothing handed over yet.') }}</p>
        @else
            <table class="table w-100">
                <thead><tr><th>{{ __('DN') }}</th><th>{{ __('Date') }}</th><th>{{ __('Goods') }}</th><th class="text-end">{{ __('Cartons') }}</th><th>{{ __('Received by') }}</th><th>{{ __('Vehicle') }} / {{ __('Driver') }}</th><th class="text-end"></th></tr></thead>
                <tbody>
                    @foreach ($grn->deliveries as $d)
                        <tr class="{{ $d->isCancelled() ? 'dn-cancelled' : '' }}">
                            <td class="text-nowrap"><a class="fw-semibold" href="{{ route('dns.show', ['id' => $d->id]) }}" target="_blank" rel="noopener">{{ $d->label() }}</a>@if ($d->isCancelled())<div class="small text-danger">{{ __('Cancelled') }}@if ($d->cancel_reason): {{ $d->cancel_reason }}@endif</div>@endif</td>
                            <td class="text-nowrap">{{ fmt_date($d->date) }}<div class="small text-muted">{{ $d->deliverer?->name }}</div></td>
                            <td class="small">@foreach ($d->lines as $l){{ $l->line?->item?->description }} ({{ number_format($l->cartons) }})@if (! $loop->last), @endif @endforeach</td>
                            <td class="text-end fw-semibold">{{ number_format($d->cartons()) }}</td>
                            <td>{{ $d->received_by ?: '—' }}@if ($d->receiver_phone)<div class="small text-muted" dir="ltr">{{ $d->receiver_phone }}</div>@endif</td>
                            <td><span dir="ltr">{{ $d->vehicle }}</span>@if ($d->driver_name)<div class="small text-muted">{{ $d->driver_name }} <span dir="ltr">{{ $d->driver_phone }}</span></div>@endif</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-soft" href="{{ route('dns.show', ['id' => $d->id]) }}" target="_blank" rel="noopener"><x-icon name="print" /> {{ __('Print') }}</a>
                                @if ($mayCancelDn && ! $d->isCancelled())
                                    <form method="POST" action="{{ route('dns.destroy', ['id' => $d->id]) }}" class="d-inline" data-confirm="{{ __('Cancel this DN? Its cartons go back on the GRN.') }}" data-confirm-ok="{{ __('Cancel it') }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit" title="{{ __('Cancel') }}"><x-icon name="ban" /></button></form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
