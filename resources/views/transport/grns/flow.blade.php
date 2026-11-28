{{-- How goods leave a warehouse: GRN (office) → DN (warehouse) → close (office). $step: 0 = only explain, 1..3 = where this GRN is. --}}
@php $step = $step ?? 0; @endphp
<div class="ct-flow {{ $class ?? 'mb-3' }}">
    <div class="{{ $step > 1 ? 'done' : ($step === 1 ? 'now' : '') }}">
        <strong>{{ __('GRN: the office releases the goods') }}</strong>
        <span class="who">{{ __('Office') }}</span>
        <p>{{ __('Which goods and how many cartons the customer may take, and the warehouse rent: paid at the office or written on his account.') }}</p>
    </div>
    <div class="{{ $step > 2 ? 'done' : ($step === 2 ? 'now' : '') }}">
        <strong>{{ __('DN: the warehouse hands the goods over') }}</strong>
        <span class="who">{{ __('Warehouse manager') }}</span>
        <p>{{ __('Each hand-over is a delivery note with its own number: all cartons at once, or some today and the rest later. The receiver signs the DN; the driver carries it.') }}</p>
    </div>
    <div class="{{ $step >= 3 ? 'done' : '' }}">
        <strong>{{ __('Close: the office confirms') }}</strong>
        <span class="who">{{ __('Office') }}</span>
        <p>{{ __('When the customer is done the office closes the GRN. Cartons he did not take stay in the warehouse, free for a later GRN.') }}</p>
    </div>
</div>
