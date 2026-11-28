@extends('layouts.base')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
@stop
@section('body')
    @if (auth()->user()->role == 'admin')
        <div class="body d-flex py-lg-3 py-md-2">
            <div class="container-xxl">
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        <div class="card border-dark mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ __('pages.total_rent') }}</h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2"> {{ $total_rents->symbol }}@if ($total_rents->customer_rent <= 0)
                                        0
                                    @else
                                        {{ number_format($total_rents->customer_rent, 2) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ __('pages.total_payment') }}</h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2" style="color:blue">{{ $total_payments->symbol }} @if ($total_payments->total_amount <= 0)
                                        0
                                    @else
                                        {{ number_format($total_payments->total_amount, 2) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ __('pages.total_due') }}</h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2" style="color:red">{{ $total_rents->symbol }}
                                    {{ number_format($total_rents->customer_rent - $total_payments->total_amount, 2) }}</span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold">{{ __('pages.total_cortons') }}</h6>
                            </div>
                            <div class="card-body">
                                <span class="h6 d-block mb-2" style="color:blue">{{ __('pages.total_cortons_out') }} : @if ($total_cortons_out <= 0)
                                        0
                                    @else
                                        {{ $total_cortons_out }}
                                    @endif
                                </span>
                                <span class="h6 d-block mb-2" style="color:green">{{ __('pages.total_cortons_in') }} : @if ($total_cortons_in <= 0)
                                        0
                                    @else
                                        {{ $total_cortons_in }}
                                    @endif
                                </span>
                            </div>
                        </div>
                </div>
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div
                            class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h5 class="h4 mb-0">{{ __('pages.customer_name') }}: {{ $customer->name }}</h5>
                            @if (auth()->user()->role == 'admin')
                                <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                                    <button type="button" class="btn w-sm-100 mb-2 mb-md-0 mr-1 mx-1"
                                        style="background-color: blue; color:white;"
                                        onclick="printCustomerReport('{{ $customer->id }}')"><i
                                            class="icofont-download me-2 fs-6"></i>{{ __('pages.download_cargo_report') }}</button>
                                    <button type="button" class="btn w-sm-100 mb-2 mb-md-0 mr-1 mx-1"
                                        style="background-color: rgb(255, 132, 0); color:white;"
                                        onclick="printCustomerPaymentReport('{{ $customer->id }}')"><i
                                            class="icofont-download me-2 fs-6"></i>{{ __('pages.download_payments_report') }}</button>
                                    <button type="button"
                                        class="btn btn-success w-sm-100 mb-2 mb-md-0 mr-1 mx-1 text-white"
                                        onclick="history.back()"><i class="icofont-arrow-left me-2 fs-6"></i>{{ __('pages.go_back') }}!</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="body d-flex">
        <div class="container-xxl">
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-body">
                            <table id="myProjectTable" class="table table-hover align-middle text-center mb-0"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('pages.container') }}</th>
                                        <th>{{ __('pages.port') }}</th>
                                        <th>{{ __('pages.loading_date') }}</th>
                                        <th>{{ __('pages.cortons') }}</th>
                                        <th>{{ __('pages.cbm') }}</th>
                                        <th>{{ __('pages.weight') }}</th>
                                        @if (auth()->user()->role == 'admin')
                                            <th>{{ __('pages.price') }}</th>
                                            <th>{{ __('pages.rent') }}</th>
                                            <th>{{ __('pages.arrived') }}</th>
                                            <th>{{ __('pages.availability') }}</th>
                                            <th>{{ __('pages.actions') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customer_items as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->container->container_type }}</td>
                                            <td>{{ $item->port_name }}</td>
                                            <td>{{ $item->container->loading_date }}
                                            </td>
                                            <td>{{ $item->cortons }}</td>
                                            <td>{{ $item->cbm }}</td>
                                            <td>{{ $item->weight }}</td>
                                            <td>{{ $item->price }}</td>
                                            <td>{{ number_format($item->total_rent) }}</td>
                                            <td class="text-center">
                                                @if ($item->container->status == 'Arrived')
                                                    <span class="badge bg-success w-50 fs-bold">{{ __('pages.yes') }}</span>
                                                @else
                                                    <span class="badge bg-danger w-50 fs-bold">{{ __('pages.no') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($item->in_out == 'IN')
                                                    <span class="badge bg-info w-50 text-dark fs-bold">{{ __('pages.in') }}</span>
                                                @elseif($item->in_out == 'OUT')
                                                    <span class="badge bg-warning w-50 text-dark fs-bold">{{ __('pages.out') }}</span>
                                                @endif
                                            </td>
                                            <td>

                                                @if ($item->in_out == 'IN')
                                                    <button type="button" class="btn btn-outline-success btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#approveItem{{ $item->item_id }}"><i
                                                            class="icofont-ui-check text-success"></i>{{ __('pages.approve') }}</button>
                                                @elseif($item->in_out == 'OUT')
                                                    <span class="badge bg-success" title="{{ __('pages.approved') }}">{{ __('pages.item_is_out') }}</span>
                                                @endif
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="approveItem{{ $item->item_id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div
                                                class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="deleteItemLabel"> {{ __('pages.mark_as_out') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body justify-content-center flex-column d-flex">
                                                        <i
                                                            class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                                        <p class="mt-4 fs-5 text-center">{{ __('pages.you_can_only_mark_as_out') }}
                                                        </p>
                                                    </div>
                                                    <form action="{{ route('customers.edit', $item->id) }}" method="post">
                                                        @method('HEAD')
                                                        @csrf
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">{{ __('pages.cancel') }}</button>
                                                            <button type="submit"
                                                                class="btn btn-info color-fff">{{ __('pages.update') }}</button>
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

@endsection
@section('script')

    <script>
        function printCustomerReport(code_number) {
            $.ajax({
                url: '/printCustomerReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'NO DATA FOUND FOR THIS CUSTOMER!',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        const data = res;
                        const link = document.createElement('a');
                        link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                        link.setAttribute('href', '/' + 'customer/' + data);
                        link.setAttribute('download', data);
                        link.click();
                    }
                }
            });
        }
    </script>

    <script>
        function printCustomerPaymentReport(code_number) {
            $.ajax({
                url: '/printCustomerPaymentReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'NO DATA FOUND FOR THIS CUSTOMER!',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        const data = res;
                        const link = document.createElement('a');
                        link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                        link.setAttribute('href', '/' + 'customer/' + data);
                        link.setAttribute('download', data);
                        link.click();
                    }
                }
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
    <script type="text/javascript">
        var route = "{{ url('autocompleteSearch') }}";
        $('.customer_code').typeahead({
            source: function(query, process) {
                return $.get(route, {
                    query: query
                }, function(data) {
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
