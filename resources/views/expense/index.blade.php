@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">{{ __('pages.total_expenses') }}</h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2"> {{ number_format($total_expense->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">{{ __('pages.expenses_list') }}</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-warning border lift mt-1 mx-1" data-bs-toggle="modal" data-bs-target="#addExpenseCat"><i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_expense_category') }}</button>
                        <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_expense') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex">
    <div class="container-xxl">
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th>{{ __('pages.expense_category') }}</th>
                                    <th>{{ __('pages.amount_in_afn') }}</th>
                                    <th>{{ __('pages.converted_to_usd') }}</th>
                                    <th>{{ __('pages.date') }}</th>
                                    <th>{{ __('pages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                <tr>
                                    <td><span class="fw-bold text-secondary">{{ $expense->name }}</span></td>
                                    <td>{{ number_format($expense->total_afn) }}</td>
                                    <td>{{ number_format($expense->total_amount,2) }}</td>
                                    <td>{{ $expense->created_at }}</td>
                                    <td>

                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <a href="view-expense/{{ $expense->expense_category }}" class="btn btn-outline-secondary"><i class="icofont-eye text-success"></i></a>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteExpense{{ $expense->id }}" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteExpenseLabel">{{ __('pages.delete_expense_permanently') }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">{{ __('pages.delete_expense_confirm') }}</p>
                                        </div>
                                        <form action="{{ route('expense.destroy', $expense->expense_id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.cancel') }}</button>
                                            <button type="submit" class="btn btn-danger color-fff">{{ __('pages.delete') }}</button>
                                        </div>
                                        </form>
                                    </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- Row End -->
    </div>
</div>

<!-- Add Expense -->
<div class="modal fade" id="addexpense" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createprojectlLabel">{{ __('pages.add_expense') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('pages.close') }}"></button>
            </div>
            <form action="{{ route('expense.store') }}" method="post" id="expense">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="expense_category" id="" class="form-select" required>
                                    @foreach ($expense_categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                <label>{{ __('pages.expense_category') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="{{ __('pages.type_description') }}" name="description" style="height: 100px" required></textarea>
                                <label>{{ __('pages.description') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" name="amount_afn" placeholder="{{ __('pages.expense_amount') }}" required>
                                <label>{{ __('pages.expense_amount') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="currency_id" class="form-control form-select" required>
                                    @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                    @endforeach
                                </select>
                                <label>{{ __('pages.currency') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" name="exchange_rate" onkeyup="calc()" placeholder="{{ __('pages.exchange_rate') }}" required>
                                <label>{{ __('pages.exchange_rate') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control amount_usd" name="amount_usd" readonly>
                                <label>{{ __('pages.amount_converted_to_usd') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('pages.create') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Add Expense Category -->
<div class="modal fade" id="addExpenseCat" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel">@lang('pages.add_new_expense_category')</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('pages.close')"></button>
        </div>
        <form action="{{ route('expense-categories.store') }}" method="post">
            @method('POST')
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">@lang('pages.expense_category_name')</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="@lang('pages.enter_expense_category_name')" required>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">@lang('pages.description')</label>
                    <textarea name="description" class="form-control" cols="30" rows="5"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('pages.close')</button>
                <button type="submit" class="btn btn-primary">@lang('pages.create')</button>
            </div>
        </form>
    </div>
    </div>
</div>
<script>
function calc(){

    var amount_afn = jQuery("#expense input[name=amount_afn]").val();
    var exchange = jQuery("#expense input[name=exchange_rate]").val();
    var converted = parseFloat(amount_afn) / parseFloat(exchange);
    $('.amount_usd').val(converted).toFixed(2);
}
</script>


@endsection
@section('script')
<script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
<script>
// project data table
$(document).ready(function() {
    $('#myProjectTable')
    .addClass( 'nowrap' )
    .dataTable( {
        responsive: true,
        columnDefs: [
            { targets: [-1, -3], className: 'dt-body-right' }
        ]
    });
    $('.deleterow').on('click',function(){
    var tablename = $(this).closest('table').DataTable();
    tablename
            .row( $(this)
            .parents('tr') )
            .remove()
            .draw();

    } );
});
</script>
@endsection
