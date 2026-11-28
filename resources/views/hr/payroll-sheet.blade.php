<table class="table table-hover w-100 keep-table">
    <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Full name') }}</th><th>{{ __('Designation') }}</th><th class="text-end">{{ __('Salary of a month (USD)') }}</th><th class="text-end">{{ __('Days absent (not paid)') }}</th><th class="text-end">{{ __('Salaries') }}</th><th class="text-end">{{ __('Salary tax') }}</th><th class="text-end">{{ __('Paid') }}</th><th>{{ __('Signature') }}</th></tr></thead>
    <tbody>
        @forelse ($lines as $line)
            <tr><td>{{ $line['employee']->code }}</td><td>{{ $line['employee']->name }}</td><td>{{ $line['employee']->designation?->label() }}</td><td class="text-end">{{ money($line['salary']) }}</td><td class="text-end">{{ $line['days_absent'] }}</td><td class="text-end">{{ money($line['gross']) }}</td><td class="text-end">{{ money($line['tax']) }}</td><td class="text-end">{{ money($line['net']) }}</td><td></td></tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted py-4">{{ __('Nothing here yet') }}</td></tr>
        @endforelse
    </tbody>
    <tfoot><tr class="fw-semibold"><td colspan="5">{{ __('Total') }}</td><td class="text-end">{{ money(\App\Support\Num::sum(array_column($lines, 'gross'))) }}</td><td class="text-end">{{ money(\App\Support\Num::sum(array_column($lines, 'tax'))) }}</td><td class="text-end">{{ money(\App\Support\Num::sum(array_column($lines, 'net'))) }}</td><td></td></tr></tfoot>
</table>
