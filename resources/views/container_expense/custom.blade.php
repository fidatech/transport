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
                            <h6 class="mb-0 fw-bold">Total Custom Expense</h6>
                        </div>
                        <div class="card-body">
                        <span class="h3 d-block mb-2">
                            @if ($total_expense != null)
                                {{ number_format($total_expense->total, 2) }}
                            @else
                                0.00
                            @endif
                        </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0">Custom Expense</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <a href="{{ url('load-container', $container) }}" class="btn btn-info border lift mt-1"><i class="icofont-arrow-left me-2 fs-6"></i>Go Back!</a>
                            <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Custom Expense</button>
                            <!-- Add Expense -->
                            <div class="modal fade" id="addexpense" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add Custom Expense</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('custom.store') }}" method="post" id="expense">
                                            @method('POST')
                                            @csrf
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <input type="hidden" name="container_id" class="form-control" value="{{ $container->id }}">
                                                            <input type="text" readonly class="form-control" value="{{ $container->container_number }}">
                                                            <label >Container Number</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <select name="custom" id="" class="form-select" required>
                                                                <option value="" selected>Select Custom..</option>
                                                                @foreach ($customs as $custom)
                                                                    <option value="{{ $custom->id }}">{{ $custom->custom_en }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label >Custom</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <select name="agent" id="" class="form-select" required>
                                                                <option value="" selected>Select Agent..</option>
                                                                @foreach ($agents as $agent)
                                                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label >Agent</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <input type="number" step="any" name="frieght" class="form-control" placeholder="Type Frieght Amount" required="">
                                                            <label >Agent Amount</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <select name="currency_id" class="form-control form-select" required="">
                                                                @foreach ($currencies as $currency)
                                                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label >Currency</label>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-12">
                                                        <div class="form-floating">
                                                            <label >Exchange Rate (*)</label>
                                                        </div>
                                                    </div> --}}
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <input type="hidden" step="any" name="exchange_rate" class="form-control" value="1">

                                                            <input type="hidden" step="any" name="container_code" class="form-control" value="{{ $container }}">
                                                            <input type="number" step="any" name="amount" class="form-control amount" readonly>
                                                            <label >Amount Converted to USD</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" id="submit" class="btn btn-primary">Create</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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
                            <table id="myProjectTable" class="table table-hover align-middle mb-0 expense" style="width:100%">
                                <thead>
                                <tr>
                                    <th>Custom</th>
                                    <th>Agent Name</th>
                                    <th>Agent Amount</th>
                                    <th>Rate (*)</th>
                                    <th>Exchanged Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->_custom->custom_en }}</td>
                                        <td>{{ $expense->_agent->name }}</td>
                                        <td>{{ number_format($expense->frieght, 2) }}</td>
                                        <td>{{ $expense->exchange_rate }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} {{ $expense->currency->name }}</td>
                                        <td>{{ $expense->created_at }}</td>
                                        <td>

                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editExpense{{ $expense->id }}"><i class="icofont-ui-edit text-primary"></i></button>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteExpense{{ $expense->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>
                                    </tr>

                                    {{--Edit Expense--}}
                                    <div class="modal fade" id="editExpense{{ $expense->id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Custom Expense</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('custom.update',$expense->id) }}" method="post" id="expense">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="text" readonly name="container_id" class="form-control" value="{{ $container }}">
                                                                    <label >Container Code</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="custom" id="" class="form-select" required>
                                                                        <option selected value="{{ $expense->custom }}">{{ $expense->_custom->custom_en }}</option>
                                                                        @foreach ($customs as $custom)
                                                                            @if($custom->id != $expense->custom)
                                                                                <option value="{{ $custom->id }}">{{ $custom->custom_en }}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                    <label >Custom</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="agent" id="" class="form-select" required>
                                                                        <option value="{{ $expense->agent }}" selected>{{ $expense->_agent->name }}</option>
                                                                        @foreach ($agents as $agent)
                                                                            @if($agent->id != $expense->agent)
                                                                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    </select>
                                                                    <label >Agent</label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="number" step="any" id="frieght{{ $expense->id }}" name="frieght" value="{{ $expense->frieght }}" class="form-control" placeholder="Type Frieght Amount" required="">
                                                                    <label >Agent Amount</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="currency_id" class="form-control form-select" required="">
                                                                        <option value="{{ $expense->currency_id }}" selected> {{ $expense->currency->name }}</option>
                                                                        @foreach ($currencies as $currency)
                                                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <label >Currency</label>
                                                                </div>
                                                            </div>
                                                            {{-- <div class="col-12">
                                                                <div class="form-floating">
                                                                    <label >Exchange Rate (*)</label>
                                                                </div>
                                                            </div> --}}
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="hidden" step="any" name="exchange_rate" id="exchange_rate{{ $expense->id }}" value="{{ $expense->exchange_rate }}" class="form-control" onkeyup="calc_edit({{ $expense->id }})" placeholder="Type Exchange Rate" required="">

                                                                    <input type="hidden" step="any" name="container_code" class="form-control" value="{{ $container }}">
                                                                    <input type="number" step="any" id="amount{{ $expense->id }}" name="amount" value="{{ $expense->amount }}" class="form-control amount1" readonly>
                                                                    <label >Amount Converted to USD</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" id="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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
                                                <form action="{{ route('custom.destroy', $expense->id) }}" method="post">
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
    <script>
        $(document).ready(function () {
            $("#expense").submit(function () {
                $("#submit").attr("disabled", true);
                return true;
            });
        });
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

<script>
    $(document).ready(function() {
      $('input[name="frieght"]').on('input', function() {
        var frieghtAmount = parseFloat($(this).val());
        $('input[name="amount"]').val(frieghtAmount.toFixed(2));
      });
    });
</script>
@endsection
