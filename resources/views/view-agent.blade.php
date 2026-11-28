@extends('layouts.base')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')

    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">

                        <h3 class="h4 py-3 mb-0">AGENT ACCOUNTS: <strong>({{ $agent->name }})</strong></h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <a href="{{ route('roznamcha.create') }}" class="btn btn-danger border lift mt-1 text-white">
                                <i class="icofont-minus-circle me-2 fs-6"></i>Add Debit</a>

                                <a href="{{ route('roznamcha.create') }}" class="btn btn-success border lift mt-1 text-white">
                                    <i class="icofont-plus-circle me-2 fs-6"></i>Add Credit</a>
                        </div>
                    </div>
                    {{--<a class="pull-right" href="#">Add Roznamcha</a>--}}
                </div>
            </div> <!-- Row end  -->
        </div>
        <div class="container-xxl">
            <div class="row g-3 mb-3 row-deck">
                <h3 class="text-center mb-0 fw-bold">Expense</h3>
                <div class="col-xl-12">
                    @foreach ($result as $item)
                        <div class="card border-dark mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ $item->name }}</h6>
                            </div>
                            <div class="card-body">
                                @if ($item->total_amount > 0)
                                    <span class="h3 d-block mb-2 text-danger">
                                        {{ number_format($item->total_amount, 2) }}
                                    </span>
                                @else
                                    <span class="h3 d-block mb-2">
                                        0
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
                <h3 class="mb-0 fw-bold text-center">Payment</h3>
                <div class="col-xl-12">
                    @foreach ($debits as $item)
                        <div class="card border-dark mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ $item->name }}</h6>
                            </div>
                            <div class="card-body">
                                @if ($item->total_amount > 0)
                                    <span class="h3 d-block mb-2 text-success">
                                        {{ number_format($item->total_amount, 2) }}
                                    </span>
                                @else
                                    <span class="h3 d-block mb-2">
                                        0
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
                <h3 class="mb-0 fw-bold text-center">Balance</h3>
                <div class="col-xl-12">
                    @foreach ($balances as $item)
                        <div class="card border-dark mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ $item->name }}</h6>
                            </div>
                            <div class="card-body">
                                @if ($item->total_amount > 0)
                                    <span class="h3 d-block mb-2 text-success">
                                        {{ number_format($item->total_amount, 2) }}
                                    </span>
                                @else
                                    <span class="h3 d-block mb-2 text-danger">
                                        {{ number_format($item->total_amount, 2) }}

                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach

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
                            <table id="myProjectTable" class="table table-hover align-middle mb-0 expense"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Agent Name</th>
                                        <th>Description</th>
                                        <th>Currency</th>
                                        <th>Credit</th>
                                        <th>Debit</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($accounts as $item)
                                        <tr>
                                            <td>{{ $item->created_at }}</td>
                                            <td>{{ $item->_customer->name }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>{{ $item->_currency->name }}</td>
                                            <td>{{ number_format($item->credit, 2) }}</td>
                                            <td>{{ number_format($item->debit, 2) }}</td>
                                            <td>
                                                <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                    <button type="button" class="btn btn-outline-secondary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteItem{{ $item->id }}"><i
                                                            class="icofont-ui-delete text-danger"></i></button>
                                                </div>
                                            </td>
                                        </tr>


                                        <!-- Delete Expense -->
                                        <div class="modal fade" id="deleteItem{{ $item->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div
                                                class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="deleteItemLabel"> Delete
                                                            Credit/Debit Permanently?</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body justify-content-center flex-column d-flex">
                                                        <i
                                                            class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                        <p class="mt-4 fs-5 text-center">You can only delete this Expense
                                                            Permanently</p>
                                                    </div>
                                                    <form action="{{ route('transport.destroy', $item->id) }}"
                                                        method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit"
                                                                class="btn btn-danger color-fff">Delete</button>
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
        $(document).ready(function() {
            $(".formsubmit").submit(function() {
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
                .addClass('nowrap')
                .dataTable({
                    responsive: true,
                    columnDefs: [{
                        targets: [-1, -3],
                        className: 'dt-body-right'
                    }]
                });
            $('.deleterow').on('click', function() {
                var tablename = $(this).closest('table').DataTable();
                tablename
                    .row($(this)
                        .parents('tr'))
                    .remove()
                    .draw();

            });
        });
    </script>
@endsection
