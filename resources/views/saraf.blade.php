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
                    <h3 class="h4 mb-0">Saraf List</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addAgent"><i class="icofont-plus-circle me-2 fs-6"></i>Add Saraf</button>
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
                                        <th>Saraf Name</th>
                                        <th>Address</th>
                                        <th>Whatsapp</th>
                                        <th>Phone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agents as $agent)
                                    <tr>
                                        <td>
                                            <img class="avatar rounded-circle" src="assets/images/xs/avatar1.svg" alt="">
                                            <a href="{{ url('view-saraf', $agent->id) }}" class="fw-bold text-secondary">{{ $agent->name }}</a>
                                        </td>
                                        <td>
                                        {{ $agent->city }}
                                        </td>
                                        <td>
                                            <i class="icofont-brand-whatsapp fs-6"></i> <a href="tel:{{ $agent->whatsapp }}">{{ $agent->whatsapp }}</a>
                                        </td>
                                        <td>
                                            <a href="tel:{{ $agent->phone }}">{{ $agent->phone }}</a>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editAgent{{ $agent->id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteAgent{{ $agent->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>

                                        <!-- Edit Agent-->
                                        <div class="modal fade" id="editAgent{{ $agent->id }}" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Agent</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('saraf.update', $agent->id) }}" method="post">
                                                        @method('PUT')
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="name" value="{{ $agent->name }}">
                                                                        <label >Saraf Name</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="location" value="{{ $agent->city }}">
                                                                        <label >Location</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" step="any" class="form-control" id="validationCustomUsername" name="phone" aria-describedby="inputGroupPrepend" value="{{ $agent->phone }}">
                                                                        <label for="exampleFormControlInput977" class="form-label">Phone Number</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" step="any" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" value="{{ $agent->whatsapp }}">
                                                                        <label for="exampleFormControlInput977" class="form-label">WhatsApp</label>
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


                                        <!--Delete Agent -->
                                        <div class="modal fade" id="deleteAgent{{ $agent->id }}" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <form action="{{ route('saraf.destroy', $agent->id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Saraf Permanently?</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body justify-content-center flex-column d-flex">
                                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                        <p class="mt-4 fs-5 text-center">You can only delete this Saraf Permanently</p>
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


<!-- Add Agent -->
<div class="modal fade" id="addAgent" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add New Saraf</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('saraf.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="name" placeholder="Name" required>
                                <label >Saraf Name</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="location" placeholder="Agent Location" required>
                                <label >Location</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" id="validationCustomUsername" name="phone" aria-describedby="inputGroupPrepend" required placeholder="Type Contact Number">
                                <label for="exampleFormControlInput977" class="form-label">Phone Number</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" required placeholder="Type Contact Number">
                                <label for="exampleFormControlInput977" class="form-label">WhatsApp</label>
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
