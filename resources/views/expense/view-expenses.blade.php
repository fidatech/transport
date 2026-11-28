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
                            <h6 class="mb-0 fw-bold">Total Expense</h6>
                        </div>
                        <div class="card-body">
                            <span class="h3 d-block mb-2">{{ number_format($total_expense->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0">Expense List</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <button type="button" class="btn btn-warning border lift mt-1 mx-1" data-bs-toggle="modal" data-bs-target="#addExpenseCat"><i class="icofont-plus-circle me-2 fs-6"></i>Add Expense Category</button>
                            <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Expense</button>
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
                                    <th>Expense Category</th>
                                    <th>Description</th>
                                    <th>Amount in AFN</th>
                                    <th>Exchange Rate</th>
                                    <th>Converted to USD</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td><span class="fw-bold text-secondary">{{ $expense->name }}</span></td>
                                        <td>{{ $expense->description }}</td>
                                        <td>{{ number_format($expense->amount_afn) }}</td>
                                        <td>{{ $expense->exchange_rate }}</td>
                                        <td>$ {{ number_format($expense->amount_usd,2) }}</td>
                                        <td>{{ $expense->created_at }}</td>
                                        <td>
                                            @if (auth()->user()->role == 'admin')
                                                <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteExpense{{ $expense->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>


                                    <!-- Delete Expense -->
                                    <div class="modal fade" id="deleteExpense{{ $expense->id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="deleteExpenseLabel"> Delete Expense Permanently?</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body justify-content-center flex-column d-flex">
                                                    <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                    <p class="mt-4 fs-5 text-center">You can only delete this Expense Permanently</p>
                                                </div>
                                                <form action="{{ route('expense.destroy', $expense->expense_id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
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
    <div class="modal fade" id="addexpense" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                    <label >Expense Category</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Type Description" name="description" style="height: 100px" required></textarea>
                                    <label >Description</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="number" step="any" class="form-control" name="amount_afn" placeholder="Name" required>
                                    <label >Expense Amount</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <select name="currency_id" class="form-control form-select" required>
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                    <label >Currency</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="number" step="any" class="form-control" name="exchange_rate" onkeyup="calc()" placeholder="Exchange Rate" required>
                                    <label >Exchange Rate</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="number" step="any" class="form-control amount_usd" name="amount_usd" readonly>
                                    <label >Amount Converted to USD</span></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create</button>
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
                    <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Expense Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('expense-categories.store') }}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="exampleFormControlInput77" class="form-label">Expense Category Name</label>
                            <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="Enter Expense Category Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput77" class="form-label">Description</label>
                            <textarea name="descriptipn" class="form-control" cols="30" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create</button>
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
