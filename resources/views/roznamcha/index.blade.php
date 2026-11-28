@extends('layouts.base')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')

    <!-- Body: Body -->
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">

                        <h3 class="h4 py-3 mb-0">Journal</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <a href="{{ route('roznamcha.create') }}" class="btn btn-primary border lift mt-1">
                                <i class="icofont-plus-circle me-2 fs-6"></i>Add Roznamcha</a>
                                <button type="button" class="btn btn-warning border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Expense</button>
                        </div>
                    </div>
                    {{--<a class="pull-right" href="#">Add Roznamcha</a>--}}
                </div>
            </div> <!-- Row end  -->
        </div>

        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                            <div class="col-md-6">
                                <input type="date" name="start_date" id="start_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <input type="date" id="end_date" name="end_date" class="form-control">
                            </div>
                            </div>
                            </div>
                            <div class="col-md-2">
                                <button onclick="searchDate()" class="btn btn-w-m btn-danger">Search</button>
                            </div>
                        </div>
                        <br>
                        <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Details</th>
                                <th>Paid</th>
                                <th>Received</th>
                                <th>Currency</th>
                                <th width="8%">Action</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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
<script>
    function calc(){

        var amount_afn = jQuery("#expense input[name=amount_afn]").val();
        var exchange = jQuery("#expense input[name=exchange_rate]").val();
        var converted = parseFloat(amount_afn) / parseFloat(exchange);
        $('.amount_usd').val(converted).toFixed(2);
    }
    </script>

    <script>
        var myModal = document.getElementById('addPackage')
        var myInput = document.getElementById('category_name')

        myModal.addEventListener('shown.bs.modal', function () {
            myInput.focus()
        })
    </script>
@endsection

@section('script')
    <script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
    <script>
        var table;

        $(document).ready(function() {
            initializeDataTable();
        });

        function initializeDataTable() {
            if ($.fn.DataTable.isDataTable('#myProjectTable')) {
                // Destroy the existing DataTable instance
                $('#myProjectTable').DataTable().destroy();
            }

            table = $('#myProjectTable').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "processing": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                ajax: {
                    url: '{{ route('ajaxController.filterDate') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    "data": function(d) {
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                    }
                },
                columns: [
                    { data: '#', name: '#' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'date', name: 'date' },
                    { data: 'description', name: 'description' },
                    { data: 'credit', name: 'credit' },
                    { data: 'debit', name: 'debit' },
                    { data: 'currency', name: 'currency' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });
        }

        function searchDate() {
            if (table) {
                // Destroy the existing DataTable instance
                table.destroy();
            }

            initializeDataTable();
        }
    </script>
@endsection
