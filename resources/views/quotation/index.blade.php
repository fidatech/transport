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

                        <h3 class="h4 py-3 mb-0">Quotations</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <a href="{{ route('quotations.create') }}" class="btn btn-primary border lift mt-1">
                                <i class="icofont-plus-circle me-2 fs-6"></i>Add Quotation</a>
                        </div>
                    </div>
                    {{--<a class="pull-right" href="#">Add Roznamcha</a>--}}
                </div>
            </div> <!-- Row end  -->
        </div>

        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">
                    <div class="tab-pane fade show active" id="All-list">
                        <div class="row g-3 gy-5 py-3 row-deck">

                            <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="card border-dark mb-3">
                                    <div class="card-body">
                                        <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Customer</th>
                                                <th>Date</th>
                                                <th>Title</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($items as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        @if($item->customer_id == 0)
                                                            {{ $item->customer_name }}
                                                        @else
                                                            {{ $item->customer->name }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->date }}</td>
                                                    <td>{{ $item->title }}</td>
                                                    <td>{{ $item->currency->symbol }} {{ $item->total }}</td>
                                                    <td><a title="Print PDF" href="{{ url('generate-pdf/'.$item->id) }}"><i class="icofont-file-alt me-2 fs-6"></i></a>
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteAccount{{ $item->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                                        <div class="modal fade" id="deleteAccount{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                                <div class="modal-content">
                                                                    <form id="delete-form-{{ $item->id }}" action="{{ route('quotations.destroy', $item->id) }}" method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Record Permanently?</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body justify-content-center flex-column d-flex">
                                                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                                            <p class="mt-4 fs-5 text-center">You can only delete this Record Permanently</p>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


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
