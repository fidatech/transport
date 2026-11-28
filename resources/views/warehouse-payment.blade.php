@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                <div class="card">
                    <div class="card-body py-xl-4 py-3">
                        <span class="text-muted">{{ __('pages.warehouse_labourer_rent') }}</span>
                        <div><span class="fs-6 fw-bold me-2" style="color:blue">{{ __('pages.paid') }}: {{ $total_paid_amount }} ؋</span> <br>
                            <span class="fs-6 fw-bold me-2" style="color: red">{{ __('pages.due') }}: {{ $total_rent_amount - $total_paid_amount }} ؋</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                <div class="card">
                    <div class="card-body py-xl-4 py-3 position-relative">
                        <span class="text-muted">{{ __('pages.exported_cortons') }}</span>
                        <div><span class="fs-6 fw-bold me-2">{{ $exported_cortons }}</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                <div class="card">
                    <div class="card-body py-xl-4 py-3">
                        <span class="text-muted">{{ __('pages.available_cortons') }}</span>
                        <div><span class="fs-6 fw-bold me-2">{{ $avalaible_cortons }}</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                <div class="card">
                    <div class="card-body py-xl-4 py-3">
                        <span class="text-muted">{{ __('pages.imported_cortons') }}</span>
                        <div><span class="fs-6 fw-bold me-2">{{ $imported_cortons }}</span></div>
                    </div>
                </div>
            </div>
        </div> <!--Row: End -->
    </div>
</div>


<div class="body d-flex py-lg-3 py-md-2">
    <div class="payment-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h5 class="h4 mb-0">{{ __('pages.customer_items_list') }}</h5>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <a href="{{ url('warehouse') }}" class="btn btn-info border lift mt-1"><i class="icofont-arrow-left me-2 fs-6"></i>{{ __('pages.go_back') }}</a>
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#Export"><i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_payment') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Report -->
<div class="modal fade" id="Export" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> {{ __('pages.export_cortons') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('labourer-rent.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="customer_code" value="{{ $customer->customer_code }}" readonly>
                                <label >{{ __('pages.customer_code') }}</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" name="description" placeholder="{{ __('pages.leave_a_comment_here') }}" style="height: 100px"></textarea>
                                <label >{{ __('pages.description') }}</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" class="form-control" name="rent_amount" placeholder="{{ __('pages.warehouse_and_labourer_rent') }}">
                                <label >{{ __('pages.rent_amount') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" class="form-control" name="paid_amount" placeholder="{{ __('pages.payment_amount') }}">
                                <label >{{ __('pages.payment_amount') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('pages.proceed') }}</button>
                </div>
            </form>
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
                                    <th>{{ __('pages.container_code') }}</th>
                                    <th>{{ __('pages.description') }}</th>
                                    <th>{{ __('pages.cortons') }}</th>
                                    <th>{{ __('pages.cbm') }}</th>
                                    <th>{{ __('pages.weight') }}</th>
                                    <th>{{ __('pages.rent') }}</th>
                                    <th>{{ __('pages.export') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                <tr>
                                    <td>
                                        {{ $item->container_number }}
                                    </td>
                                    <td>
                                        {{ $item->description }}
                                    </td>
                                    <td>
                                        {{ $item->cortons }}
                                    </td>
                                    <td>
                                        {{ $item->cubic_meters }}
                                    </td>
                                    <td>
                                        {{ $item->weight }}
                                    </td>
                                    <td>
                                        {{ $item->total_rent }}
                                    </td>
                                    <td>
                                        @if ($item->unloaded == 'NO')
                                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#approveItem{{ $item->id }}"><i class="icofont-tick-mark text-success"></i></button>
                                        @endif
                                    </td>
                                </tr>

                                <div class="modal fade" id="approveItem{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteItemLabel">{{ __('pages.export_item') }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">{{ __('pages.export_item_confirm') }}</p>
                                        </div>
                                        <form action="{{ route('warehouse.edit', $item->c_id) }}" method="post">
                                        @method('HEAD')
                                        @csrf
                                        <div class="modal-footer d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                                            <button type="submit" class="btn btn-info color-fff">{{ __('pages.update') }}</button>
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
