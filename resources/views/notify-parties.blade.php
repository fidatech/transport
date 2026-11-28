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
                    <h3 class="h4 mb-0">Notify Parties List</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addnotify-party"><i class="icofont-plus-circle me-2 fs-6"></i>Add Notify Party</button>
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
                                        <th>Party Name</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Postal Code</th>
                                        <th>Fax</th>
                                        <th>NTN</th>
                                        <th>National ID</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($notify_parties as $item)
                                    <tr>
                                        <td class="text-left fw-bold text-primary">
                                            {{ $item->name }}
                                        </td>
                                        <td>{{ $item->phone ?? '--' }}</td>
                                        <td>
                                        {{ $item->address }}
                                        </td>
                                        <td>
                                            {{ $item->postal_code }}
                                        </td>
                                        <td>
                                            {{ $item->fax }}
                                        </td>
                                        <td>
                                            {{ $item->ntn }}
                                        </td>
                                        <td>
                                            {{ $item->national_id }}
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editnotify-party{{ $item->id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deletenotify-party{{ $item->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>

                                        <!-- Edit notify-party-->
                                        <div class="modal fade" id="editnotify-party{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit notify-party</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('notify-party.update', $item->id) }}" method="post">
                                                        @method('PUT')
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="name" value="{{ $item->name }}">
                                                                        <label >Notify Party Name</label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="address" value="{{ $item->address }}">
                                                                        <label >Address</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="postal_code" value="{{ $item->postal_code }}">
                                                                        <label>Postal Code</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="phone" value="{{ $item->phone }}">
                                                                        <label for="phone" class="form-label">Phone</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="fax" value="{{ $item->fax }}">
                                                                        <label for="phone" class="form-label">Fax</label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="ntn" value="{{ $item->ntn }}">
                                                                        <label for="ntn" class="form-label">NTN</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="national_id" value="{{ $item->national_id }}">
                                                                        <label for="national_id" class="form-label">National ID</label>
                                                                    </div>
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


                                        <!--Delete notify-party -->
                                        <div class="modal fade" id="deletenotify-party{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form action="{{ route('notify-party.destroy', $item->id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Notify Party Permanently?</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body justify-content-center flex-column d-flex">
                                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                        <p class="mt-4 fs-5 text-center">You can only delete this Notify Party Permanently</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                                    </div>
                                                </form>
                                            </div>
                                            </div>
                                        </div>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </div><!-- Row End -->
    </div>
</div>


<!-- Add notify-party -->
<div class="modal fade" id="addnotify-party" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add New Notify Party</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('notify-party.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="name" required>
                                <label >Notify Party Name</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="address">
                                <label >Address</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="postal_code">
                                <label>Postal Code</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="phone">
                                <label for="phone" class="form-label">Phone</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="fax">
                                <label for="phone" class="form-label">Fax</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="ntn">
                                <label for="ntn" class="form-label">NTN</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="national_id">
                                <label for="national_id" class="form-label">National ID</label>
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
