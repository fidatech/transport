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
                <h1 class="text-center">{{ __('pages.debits') }}</h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        @foreach ($currencyTotals as $currencyTotal)
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }} {{ number_format($currencyTotal->total_debit,2)  }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <h1 class="text-center">{{ __('pages.credits') }}</h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        @foreach ($currencyTotals as $currencyTotal)
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }} {{ number_format($currencyTotal->total_credit,2)  }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <h1 class="text-center">{{ __('pages.balance') }}</h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        @foreach ($currencyTotals as $currencyTotal)
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    @if($currencyTotal->balance > 0)
                                        <span class="h3 d-block mb-2 text-success">{{ $currencyTotal->currency_symbol }}
                                            {{ number_format($currencyTotal->balance, 2) }}
                                        </span>
                                    @elseif($currencyTotal->balance < 0)
                                        <span class="h3 d-block mb-2 text-danger">{{ $currencyTotal->currency_symbol }}
                                        {{ number_format($currencyTotal->balance, 2) }}
                                        </span>
                                    @else
                                        <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }}  {{ number_format($currencyTotal->balance, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{--<div class="row align-items-center">--}}
                {{--<div class="border-0 mb-4">--}}
                {{--<div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">--}}
                {{--<h5 class="h4 mb-0">Main Account</h5>--}}
                {{--@if (auth()->user()->role == 'admin')--}}
                {{--<div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">--}}
                {{--<button type="button" class="btn w-sm-100 mb-2 mb-md-0 mr-1 mx-1" style="background-color: blue; color:white;" onclick="printCustomerReport('')"><i class="icofont-download me-2 fs-6"></i>Download Excel</button>--}}
                {{--<button type="button" class="btn btn-success w-sm-100 mb-2 mb-md-0 mr-1 mx-1 text-white" onclick="history.back()"><i class="icofont-arrow-left me-2 fs-6"></i>Go Back!</button>--}}
                {{--</div>--}}
                {{--@endif--}}
                {{--</div>--}}
                {{--</div>--}}
                {{--</div>--}}
            </div>
        </div>
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0 expense" style="width:100%">
                            <thead>
                            <tr>
                                <th>{{ __('pages.date') }}</th>
                                <th>{{ __('pages.currency') }}</th>
                                <th>{{ __('pages.description') }}</th>
                                <th>{{ __('pages.amount') }}</th>
                                <th>{{ __('pages.type') }}</th>
                                <th>{{ __('pages.actions') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($transactions as $item)
                                <tr>
                                    <td>{{ $item->date }}</td>
                                    <td>{{ $item->_currency->name }}</td>
                                    <td>{{ $item->description }}</td>
                                    @if($item->status == 'debit')
                                        <td>{{ number_format($item->debit, 2) }}</td>
                                    @elseif($item->status == 'credit')
                                        <td>{{ number_format($item->credit, 2) }}</td>
                                    @endif
                                    @if($item->status == 'debit')
                                        <td class="text-success">{{ $item->status }}</td>

                                    @elseif($item->status == 'credit')
                                        <td class="text-danger">{{ $item->status }}</td>

                                    @endif
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteItem{{ $item->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteItem{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title  fw-bold" id="deleteItemLabel"> Delete Credit/Debit Permanently?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body justify-content-center flex-column d-flex">
                                                <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                <p class="mt-4 fs-5 text-center">You can only delete this Expense Permanently</p>
                                            </div>
                                            <form action="{{ route('transaction.destroy', $item->id) }}" method="post">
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
    @endif

    {{--<div class="body d-flex">--}}
    {{--<div class="container-xxl">--}}
    {{--<div class="row clearfix g-3">--}}
    {{--<div class="col-sm-12">--}}
    {{--<div class="card border-dark mb-3">--}}
    {{--<div class="card-body">--}}
    {{--<table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">--}}
    {{--<thead>--}}
    {{--<tr>--}}
    {{--<th>#</th>--}}
    {{--<th>Container Number</th>--}}
    {{--<th>Port</th>--}}
    {{--<th>Arrival Date</th>--}}
    {{--<th>Cortons</th>--}}
    {{--<th>Area (M^2)</th>--}}
    {{--<th>Weight</th>--}}
    {{--@if (auth()->user()->role == 'admin')--}}
    {{--<th>Price</th>--}}
    {{--<th>Rent</th>--}}
    {{--<th>(IN/OUT)</th>--}}
    {{--<th>Action</th>--}}
    {{--@endif--}}
    {{--</tr>--}}
    {{--</thead>--}}
    {{--<tbody>--}}

    {{--</tbody>--}}
    {{--</table>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div>--}}
    {{--</div><!-- Row End -->--}}
    {{--</div>--}}
    {{--</div>--}}

@endsection
@section('script')

    <script>
        function printCustomerReport(code_number){
            $.ajax({
                url : '/printCustomerReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res){
                    const data = res;

                    const link = document.createElement('a');
                    link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                    link.setAttribute('href','/' + 'customer/' + data);
                    link.setAttribute('download', data);
                    link.click();
                }
            });
        }
    </script>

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
