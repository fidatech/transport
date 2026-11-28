{{-- "New customer" beside a customer list: the full form of the kind chosen opens in a pop-up, and the new customer is chosen in the list. --}}
@can('customers.manage')
    <div class="dropdown mt-1 no-print">
        <button type="button" class="btn btn-sm btn-outline-soft dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><x-icon name="plus" class="me-1" />{{ __('New customer') }}</button>
        <ul class="dropdown-menu">
            @foreach (['individual' => ['New individual customer', 'user'], 'corporate' => ['New corporate customer', 'building'], 'vendor' => ['New street vendor', 'store']] as $kind => [$label, $icon])
                <li><button type="button" class="dropdown-item" data-quick-target="select[data-customer]" data-quick-add="{{ route('customers.create', ['ctype' => $kind]) }}" data-quick-title="{{ __($label) }}"><x-icon :name="$icon" /> {{ __($label) }}</button></li>
            @endforeach
        </ul>
    </div>
@endcan
