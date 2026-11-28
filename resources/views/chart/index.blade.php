@extends('layouts.app', ['title' => __('Chart of Accounts')])

@section('content')
<x-page-header :title="__('Chart of Accounts')" icon="address-book" :subtitle="__('Every group of the books: its nature puts it on the balance sheet or the income statement.')">
    <a class="btn btn-outline-soft" href="{{ route('expense-categories.index') }}">{{ __('Expense Categories') }}</a>
    <a class="btn btn-outline-soft" href="{{ route('accounts.index') }}">{{ __('Accounts') }}</a>
</x-page-header>

@foreach (\App\Models\AccountCategory::NATURES as $nature => $heading)
    @if (! empty($groups[$nature]))
        <div class="card {{ $loop->first ? '' : 'mt-3' }}">
            <div class="card-header"><h2 class="h5 card-title mb-0">{{ __($heading) }}</h2></div>
            <div class="card-body">
                <table class="table table-hover w-100">
                    <thead><tr><th>{{ __('Group') }}</th><th>{{ __('Used for') }}</th><th class="text-end">{{ __('Accounts') }}</th></tr></thead>
                    <tbody>
                        @foreach ($groups[$nature] as $group)
                            <tr>
                                <td>{{ $group->label() }}@unless ($group->is_system) <span class="text-muted small">· {{ __('Added by the company') }}</span>@endunless</td>
                                <td>{{ $group->is_container_cost ? __('Containers') : '' }}</td>
                                <td class="text-end">@if ($counts[$group->id] ?? 0)<a href="{{ route('accounts.index', ['category' => $group->id]) }}">{{ $counts[$group->id] }}</a>@else 0 @endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endforeach
@endsection
