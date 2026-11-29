@extends(request()->boolean('print') ? 'layouts.print' : 'layouts.app', ['title' => __('Statement')])

@section('content')
<x-page-header :title="$account->label()" icon="address-book" :crumbs="[[__('Accounts'), route('accounts.index', array_filter(['branch' => request()->query('branch')]))], [__('Statement')]]" :subtitle="$account->branch->name.' · '.$account->category->label().' · '.$account->currency->code">
    <a class="btn btn-outline-soft" href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" rel="noopener"><x-icon name="print" class="me-1" /> {{ __('Print') }}</a>
</x-page-header>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 no-print">
            @if (request()->query('branch'))
                <input type="hidden" name="branch" value="{{ request()->query('branch') }}">
            @endif
            @include('partials.date-filter')
            <div class="col-auto"><button class="btn btn-light-secondary" type="submit">{{ __('Show') }}</button></div>
        </form>

        <table class="table table-hover w-100 keep-table">
            <thead><tr><th>{{ __('Date') }}</th><th>{{ __('No.') }}</th><th>{{ __('Details') }}</th><th class="text-end">{{ __('Debit') }}</th><th class="text-end">{{ __('Credit') }}</th><th class="text-end">{{ __('Balance') }}</th></tr></thead>
            <tbody>
                <tr class="fw-semibold"><td colspan="5">{{ __('Balance before :date', ['date' => fmt_date($from)]) }}</td><td class="text-end text-nowrap">{{ money_tone($opening, $account->currency->code) }}</td></tr>
                @foreach ($rows as $row)
                    <tr>
                        <td class="text-nowrap">{{ fmt_date($row['line']->date) }}</td>
                        <td class="text-nowrap">{{ $row['line']->entry->number }}</td>
                        <td>{{ $row['line']->memo ?: $row['line']->entry->description }}</td>
                        <td class="text-end text-nowrap amt-in" dir="ltr">{{ \App\Support\Num::isZero($row['line']->debit) ? '' : money($row['line']->debit) }}</td>
                        <td class="text-end text-nowrap amt-out" dir="ltr">{{ \App\Support\Num::isZero($row['line']->credit) ? '' : money($row['line']->credit) }}</td>
                        <td class="text-end text-nowrap">{{ money_tone($row['balance']) }}</td>
                    </tr>
                @endforeach
                <tr class="fw-semibold"><td colspan="5">{{ __('Balance on :date', ['date' => fmt_date($to)]) }}</td><td class="text-end text-nowrap">{{ money_tone($closing, $account->currency->code) }}</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
