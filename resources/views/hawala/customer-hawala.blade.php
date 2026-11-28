@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
@stop
@section('body')
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-8">
                <div class="card border-dark mx-2">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">Total Debit (جمع)</h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2">$ {{ number_format($total_debit->total, 2) }}</span>
                    </div>
                </div>
                <div class="card border-danger mx-2">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">Total Credit (بنام)</h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($total_credit->total, 2) }}</span>
                    </div>
                </div>
                <div class="card border-info mx-2">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">Balance</h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2" style="color:blue">$ {{ number_format($balance, 2) }}</span>
                    </div>
                </div>
                <div class="card border-success mx-2">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">Profit</h6>
                    </div>
                    <div class="card-body">
                        @if ($profit >= 0)
                        <span class="h3 d-block mb-2" style="color:green">$ {{ number_format($profit, 2) }}</span>
                        @elseif($profit < 0)
                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($profit, 2) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">Hawala History of: {{ $customer_name }}</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-success border lift mt-1 text-white" onclick="history.back()"><i class="icofont-arrow-left me-2 fs-6"></i>Go Back!</button>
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
                                        <th>#</th>
                                        <th>Customer Code</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        {{-- <th>Debit / Credit</th> --}}
                                        <th>Actual Amount</th>
                                        <th>Exchange Rate</th>
                                        <th>Debit (USD)</th>
                                        <th>Credit (USD)</th>
                                        <th>Profit (USD)</th>
                                        <th>Payment Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hawalas as $hawala)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><a href="{{ url('customer-hawala', $hawala->customer_code) }}" class="fw-bold text-secondary">{{ $hawala->customer_code }}</a></td>
                                        <td>{{ $hawala->name }}</td>
                                        <td>{{ $hawala->description }}</td>
                                        {{-- <td>
                                            @if ($hawala->type == 'debit')
                                            <span class="badge bg-success">Debit</span>
                                            @elseif ($hawala->type == 'credit')
                                            <span class="badge bg-danger">Credit</span>
                                            @endif
                                        </td> --}}
                                        <td>@if ($hawala->type == 'debit')
                                             {{ $hawala->actual_amount }}
                                        @elseif($hawala->type == 'credit')
                                             {{ $hawala->actual_amount }}
                                        @endif</td>
                                        <td>{{ $hawala->exchange_rate }}</td>
                                        <td><span class="fw-bold ms-1">$ {{ $hawala->debit }}</span></td>
                                        <td><span class="fw-bold ms-1">$ {{ $hawala->credit }}</span></td>
                                        <td>@if ($hawala->profit >= 0)
                                                <span style="color:blue; font-weight:200;">$ {{ $hawala->profit }}
                                            @elseif($hawala->profit < 0)
                                                <span style="color:red; font-weight:200;">$ {{ $hawala->profit }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $hawala->hawala_date }}</td>
                                        <td>
                                            @if (auth()->user()->role == 'admin')
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-info mx-2" data-bs-toggle="modal" data-bs-target="#editHawala{{ $hawala->hawala_id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteHawala{{ $hawala->hawala_id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                            @endif
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editHawala{{ $hawala->hawala_id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Hawala (Debit / Credit)</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('hawala.update', $hawala->hawala_id) }}" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Customer Code</label>
                                                            <input type="text" name="customer_code" class="form-control customer_code" value="{{ $hawala->customer_code }}">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Description</label>
                                                            <textarea class="form-control" id="exampleFormControlTextarea78" rows="3" name="description">{{ $hawala->description }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Actual Amount (Cash or Transfer)</label>
                                                            <div class="input-group has-validation">
                                                                <input type="number" class="form-control" id="validationCustomUsername"
                                                                onkeyup="calc()" name="actual_amount" aria-describedby="inputGroupPrepend" value="{{ $hawala->actual_amount }}" autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Exchange Rate</label>
                                                            <div class="input-group has-validation">
                                                                <input type="number" class="form-control" step="any" id="validationCustomUsername"
                                                                onkeyup="calc()" name="exchange_rate" aria-describedby="inputGroupPrepend" value="{{ $hawala->exchange_rate }}" autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Total Amount <span class="strong"> (Converted)</span></label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-dollar fs-5"></i></span>
                                                                <input type="number" class="form-control" id="validationCustomUsername" name="debit"
                                                                aria-describedby="inputGroupPrepend" value="{{ $hawala->debit_amount }}" readonly autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Date of Hawala (Transfer)</label>
                                                            <div class="input-group has-validation">
                                                                <input type="date" class="form-control" id="validationCustomUsername" name="hawala_date"
                                                                aria-describedby="inputGroupPrepend" value="{{ $hawala->hawala_date }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    <!--Delete Hawala -->
                                    <div class="modal fade" id="deleteHawala{{ $hawala->hawala_id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <form action="{{ route('hawala.destroy', $hawala->hawala_id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Hawala Permanently?</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body justify-content-center flex-column d-flex">
                                                    <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                    <p class="mt-4 fs-5 text-center">You can only delete this Hawala Permanently</p>
                                                </div>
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
    function calc(){
        let transfer_amount = $(".transfer_amount").val();
        let exchange_rate = $('.exchange_rate').val();
        let total = parseFloat(transfer_amount) / parseFloat(exchange_rate);
        $('.usd_amount').val(total.toFixed(2));
    }
    </script>
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js">
</script>
<script type="text/javascript">
    var route = "{{ url('autocompleteSearch') }}";
    $('.customer_code').typeahead({
        source: function (query, process) {
            return $.get(route, {
                query: query
            }, function (data) {
                return process(data);
            });
        }
    });
</script>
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
