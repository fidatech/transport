<!-- sidebar -->
<div class="sidebar px-4 py-4 py-md-5 me-0">
    <div class="d-flex flex-column h-100">

        <a href="{{ url('/') }}" class="mb-0 brand-icon">
            <span class="logo-icon" style="width: 100%;">
              <img src="{{ asset('assets/images/'.$settings->logo) }}" style="width: 150px; height: 105px; align:center" alt="">
            </span>
          </a>

        <!-- Menu: main ul -->
        <ul class="menu-list flex-grow-1 mt-3">
            <li><a class="m-link @if (request()->is('/')) active @endif" href="{{ url('/') }}"><i class="icofont-home fs-5"></i> <span>{{ __('pages.dashboard') }}</span></a></li>
            {{-- <li><a class="m-link @if (request()->is('journal')) active @endif" href="{{ url('journal') }}"><i class="icofont-book fs-5"></i> <span>{{ __('pages.journal') }}</span></a></li> --}}
            <li><a class="m-link @if (request()->is('customers')) active @endif" href="{{ url('customers') }}"><i class="icofont-ui-user-group fs-5"></i> <span>{{ __('pages.customers') }}</span></a></li>
            <li><a class="m-link @if (request()->is('containers')) active @endif" href="{{ url('containers') }}"><i class="icofont-truck-loaded fs-5"></i> <span>{{ __('pages.containers') }}</span></a></li>
            <li><a class="m-link @if (request()->is('containers-tracking')) active @endif" href="{{ url('containers-tracking') }}"><i class="icofont-truck-loaded fs-5"></i> <span>{{ __('pages.containers_tracking') }}</span></a></li>
            @if (auth()->user()->role == 'admin')
            <li><a class="m-link @if (request()->is('payments')) active @endif" href="{{ url('payments') }}"><i class="icofont-pay fs-5"></i> <span>{{ __('pages.payments') }}</span></a></li>
            <li><a class="m-link @if (request()->is('agents')) active @endif" href="{{ url('agents') }}"><i class="icofont-people fs-5"></i> <span>{{ __('pages.agents') }}</span></a></li>
            <li><a class="m-link @if (request()->is('routes')) active @endif" href="{{ url('routes') }}"><i class="icofont-airplane-alt fs-5"></i> <span>{{ __('pages.routes') }}</span></a></li>
            @endif
            <li><a class="m-link @if (request()->is('warehouse')) active @endif" href="{{ url('warehouse') }}"><i class="icofont-ui-home fs-5"></i> <span>{{ __('pages.warehouse') }}</span></a></li>
            @if (auth()->user()->role == 'admin')
            <li><a class="m-link @if (request()->is('expense')) active @endif" href="{{ url('expense') }}"><i class="icofont-money-bag fs-5"></i> <span>{{ __('pages.expense') }}</span></a></li>
            @endif

            {{-- @if (auth()->user()->role == 'admin')
                <li><a class="m-link @if (request()->is('saraf')) active @endif" href="{{ url('saraf') }}"><i class="icofont-user-alt-7 fs-5"></i> <span>{{ __('pages.saraf_accounts') }}</span></a></li>
            @endif --}}
            @if (auth()->user()->role == 'admin')
            <li><a class="m-link @if (request()->is('debitors')) active @endif" href="{{ url('debitors') }}"><i class="icofont-dollar-minus fs-5"></i> <span>{{ __('pages.debitors') }}</span></a></li>
            <li><a class="m-link @if (request()->is('safe')) active @endif" href="{{ url('safe') }}"><i class="icofont-bank fs-5"></i> <span>{{ __('pages.balanceSheet') }}</span></a></li>
            @endif

            @if (auth()->user()->role == 'admin')
            <li class="collapsed">
                <a class="m-link @if (request()->is('users') || request()->is('master') || request()->is('customs') || request()->is('roles') || request()->is('settings')) active @endif" data-bs-toggle="collapse" data-bs-target="#form" href="#">
                    <i class="icofont-ui-settings fs-5"></i> <span>{{ __('pages.configurations') }}</span><span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span>
                </a>
                <!-- Menu: Sub menu ul -->
                <ul class="sub-menu collapse @if (request()->is('users') || request()->is('master') || request()->is('customs') || request()->is('roles') || request()->is('settings')) show @endif" id="form">
                    <li><a class="ms-link @if (request()->is('users')) active @endif" href="{{ url('users') }}">{{ __('pages.administrators') }}</a></li>
                    <li><a class="ms-link @if (request()->is('master')) active @endif" href="{{ url('master') }}">{{ __('pages.master') }}</a></li>
                    <li><a class="m-link @if (request()->is('currencies')) active @endif" href="{{ url('currencies') }}">{{ __('pages.currencies') }}</a></li>
                    <li><a class="ms-link @if (request()->is('consignee')) active @endif" href="{{ url('consignee') }}">{{ __('pages.consignees') }}</a></li>
                    <li><a class="ms-link @if (request()->is('notify-party')) active @endif" href="{{ url('notify-party') }}">{{ __('pages.notify_parties') }}</a></li>
                    <li><a class="ms-link @if (request()->is('customer-categories')) active @endif" href="{{ url('customer-categories') }}">{{ __('pages.customer_categories') }}</a></li>
                    <li><a class="ms-link @if (request()->is('expense-categories')) active @endif" href="{{ url('expense-categories') }}">{{ __('pages.expense_categories') }}</a></li>
                    <li><a class="ms-link @if (request()->is('customs')) active @endif" href="{{ url('customs') }}">{{ __('pages.customs') }}</a></li>
                    <li><a class="m-link @if (request()->is('quotations')) active @endif" href="{{ url('quotations') }}">{{ __('pages.quotations') }}</a></li>
                    <li><a class="ms-link @if (request()->is('roles')) active @endif" href="{{ url('roles') }}">{{ __('pages.roles') }}</a></li>
                    <li><a class="ms-link @if (request()->is('settings')) active @endif" href="{{ url('settings') }}">{{ __('pages.system_settings') }}</a></li>
                    {{-- <li><a class="ms-link @if (request()->is('settings')) active @endif" href="{{ url('settings') }}">Settings</a></li> --}}
                </ul>
            </li>
            @endif
        </ul>

        <!-- Menu: menu collepce btn -->
        <button type="button" class="btn btn-link sidebar-mini-btn text-light">
            <span class="ms-2"><i class="icofont-bubble-right"></i></span>
        </button>

    </div>
</div>
<!-- main body area -->
<div class="main px-lg-4 px-md-4">
