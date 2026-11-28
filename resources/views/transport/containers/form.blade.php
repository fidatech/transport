@extends('layouts.app', ['title' => $container ? __('Edit :name', ['name' => $container->code]) : __('New Container')])

@php
    use App\Models\Container;
    $v = fn (string $key, $default = null) => old($key, $container?->{$key} ?? $default);
    $select = function (string $name, $options, $label, $text = null) use ($v) {
        return compact('name', 'options', 'label', 'text');
    };
@endphp

@section('content')
<x-page-header :title="$container ? $container->code : __('New Container')" icon="truck" :crumbs="[[__('Containers'), route('containers.index')], [$container ? __('Edit') : __('New')]]" />

<form method="POST" action="{{ $container ? route('containers.update', ['id' => $container->id]) : route('containers.store') }}" class="card">
    @csrf
    @if ($container) @method('PUT') @endif
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 form-legend-col"><div class="form-legend"><span class="icon-soft primary"><x-icon name="truck" /></span><div><h2>{{ __('The container') }}</h2><p>{{ __('The company number (CN-…) is given by itself. Everything else can be written later.') }}</p></div></div></div>
            <div class="col-12 col-md-4"><label class="form-label" for="c-number">{{ __('Container number') }}</label><input class="form-control" id="c-number" name="number" value="{{ $v('number') }}" dir="ltr" placeholder="MSKU1234567" maxlength="30"></div>
            <div class="col-6 col-md-4"><label class="form-label" for="c-size">{{ __('Size') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="c-size" name="size" required data-plain>@foreach (Container::SIZES as $k => $t)<option value="{{ $k }}" @selected($v('size', '40HC') === $k)>{{ $k }} · {{ __($t) }}</option>@endforeach</select></div>
            <div class="col-6 col-md-4"><label class="form-label" for="c-type">{{ __('Type') }} <span class="text-danger">*</span></label>
                <select class="form-select" id="c-type" name="type" required data-plain>@foreach (Container::TYPES as $k => $t)<option value="{{ $k }}" @selected($v('type', 'shared') === $k)>{{ __($t) }}</option>@endforeach</select></div>

            <div class="col-6 col-md-3"><label class="form-label" for="c-origin">{{ __('From country') }}</label>
                <select class="form-select" id="c-origin" name="origin_country" data-plain><option value=""></option>@foreach (Container::COUNTRIES as $country)<option value="{{ $country }}" @selected($v('origin_country') === $country)>{{ __($country) }}</option>@endforeach</select></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-city">{{ __('From city') }}</label><input class="form-control" id="c-city" name="origin_city" value="{{ $v('origin_city') }}" placeholder="Guangzhou, Yiwu, Dubai, Istanbul ..." maxlength="80"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-lport">{{ __('Loading port') }}</label>
                <select class="form-select" id="c-lport" name="loading_port_id" data-search {{ quick_add('setup.manage', __('Add :name', ['name' => __('Port')]), 'ports.create') }}><option value=""></option>@foreach ($ports as $p)<option value="{{ $p->id }}" @selected((int) $v('loading_port_id') === $p->id)>{{ $p->label() }}</option>@endforeach</select></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-eport">{{ __('Entry to Afghanistan') }}</label>
                <select class="form-select" id="c-eport" name="entry_port_id" data-search {{ quick_add('setup.manage', __('Add :name', ['name' => __('Port')]), 'ports.create') }}><option value=""></option>@foreach ($ports as $p)<option value="{{ $p->id }}" @selected((int) $v('entry_port_id') === $p->id)>{{ $p->label() }}</option>@endforeach</select></div>
            <div class="col-12 col-md-6"><label class="form-label" for="c-route">{{ __('Route') }}</label>
                <select class="form-select" id="c-route" name="route_id" data-search {{ quick_add('setup.manage', __('Add :name', ['name' => __('Route')]), 'routes.create') }}><option value=""></option>@foreach ($routes as $r)<option value="{{ $r->id }}" @selected((int) $v('route_id') === $r->id)>{{ $r->label() }}</option>@endforeach</select></div>
            <div class="col-12 col-md-6"><label class="form-label" for="c-agent">{{ __('Loading agent') }}</label>
                <select class="form-select" id="c-agent" name="agent_id" data-search {{ quick_add('agents.manage', __('Add :name', ['name' => __('Agent')]), 'agents.create') }}><option value=""></option>@foreach ($agents as $a)<option value="{{ $a->id }}" @selected((int) $v('agent_id') === $a->id)>{{ $a->label() }}</option>@endforeach</select></div>

            <div class="col-12 form-legend-col"><div class="form-legend"><span class="icon-soft info"><x-icon name="ship" /></span><div><h2>{{ __('Shipping') }}</h2></div></div></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-line">{{ __('Ship line') }}</label><input class="form-control" id="c-line" name="ship_line" value="{{ $v('ship_line') }}" placeholder="MSC, Maersk, COSCO ..." maxlength="80"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-bl">{{ __('B/L number') }}</label><input class="form-control" id="c-bl" name="bl_number" value="{{ $v('bl_number') }}" dir="ltr" maxlength="60"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-seal">{{ __('Seal number') }}</label><input class="form-control" id="c-seal" name="seal_number" value="{{ $v('seal_number') }}" dir="ltr" maxlength="60"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-book">{{ __('Booking number') }}</label><input class="form-control" id="c-book" name="booking_number" value="{{ $v('booking_number') }}" dir="ltr" maxlength="60"></div>
            <div class="col-6 col-md-3"><label class="form-label">{{ __('Loading date') }}</label><x-date name="loading_date" :value="$v('loading_date', $container ? null : today_iso())" /></div>
            <div class="col-6 col-md-3"><label class="form-label">{{ __('Shipping date') }}</label><x-date name="shipping_date" :value="$v('shipping_date')" /></div>
            <div class="col-6 col-md-3"><label class="form-label">{{ __('ETA (expected arrival)') }}</label><x-date name="eta" :value="$v('eta')" /></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-free">{{ __('Free days') }}</label><input type="number" min="0" max="365" class="form-control" id="c-free" name="free_days" value="{{ $v('free_days', setting('default_free_days', '14')) }}"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-cbm">{{ __('Capacity (CBM)') }}</label><input inputmode="decimal" class="form-control" id="c-cbm" name="capacity_cbm" value="{{ $v('capacity_cbm', $container ? null : '68') }}" dir="ltr"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-kg">{{ __('Capacity (kg)') }}</label><input inputmode="decimal" class="form-control" id="c-kg" name="capacity_kg" value="{{ $v('capacity_kg') }}" dir="ltr"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-truck">{{ __('Truck number') }}</label><input class="form-control" id="c-truck" name="truck_number" value="{{ $v('truck_number') }}" dir="ltr" maxlength="40"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-driver">{{ __('Driver') }}</label><input class="form-control" id="c-driver" name="driver_name" value="{{ $v('driver_name') }}" maxlength="120"></div>
            <div class="col-6 col-md-3"><label class="form-label" for="c-dphone">{{ __('Driver phone') }}</label><input type="tel" class="form-control" id="c-dphone" name="driver_phone" value="{{ $v('driver_phone') }}" maxlength="50"></div>

            <div class="col-12 form-legend-col"><div class="form-legend"><span class="icon-soft warning"><x-icon name="file-lines" /></span><div><h2>{{ __('On the papers') }}</h2><p>{{ __('Consignee, notify party and shipper are printed on the invoice and the packing list.') }}</p></div></div></div>
            @foreach (['consignee_id' => ['consignee', 'Consignee'], 'notify_party_id' => ['notify', 'Notify party'], 'shipper_id' => ['shipper', 'Shipper']] as $field => [$kind, $label])
                <div class="col-12 col-md-4"><label class="form-label" for="c-{{ $field }}">{{ __($label) }}</label>
                    <select class="form-select" id="c-{{ $field }}" name="{{ $field }}" data-search {{ quick_add('setup.manage', __('Add :name', ['name' => __($label)]), 'parties.create', ['kind' => $kind]) }}><option value=""></option>@foreach ($parties[$kind] ?? [] as $p)<option value="{{ $p->id }}" @selected((int) $v($field) === $p->id)>{{ $p->name }}</option>@endforeach</select></div>
            @endforeach
            <div class="col-12 col-md-4"><label class="form-label" for="c-wh">{{ __('Warehouse it goes to') }}</label>
                <select class="form-select" id="c-wh" name="warehouse_id" data-plain><option value=""></option>@foreach ($warehouses as $w)<option value="{{ $w->id }}" @selected((int) $v('warehouse_id') === $w->id)>{{ $w->name }}</option>@endforeach</select></div>
            <div class="col-12 col-md-8"><label class="form-label" for="c-notes">{{ __('Notes') }}</label><textarea class="form-control" id="c-notes" name="notes" rows="2" maxlength="2000">{{ $v('notes') }}</textarea></div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2 justify-content-end">
        <a class="btn btn-light-secondary" href="{{ $container ? route('containers.show', ['id' => $container->id]) : route('containers.index') }}">{{ __('Cancel') }}</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check" class="me-1" /> {{ __('Save') }}</button>
    </div>
</form>
@endsection
