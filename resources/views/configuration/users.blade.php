@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@endsection

@section('body')
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">Users List</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-dark btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#adduser"><i class="icofont-plus-circle me-2 fs-6"></i>Add User</button>
                    </div>
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="row clearfix g-3">
        <div class="col-sm-12">
            <div class="card border-dark mb-3">
                <div class="card-body">
                    <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <td>
                                    <img class="avatar rounded-circle" src="assets/images/xs/avatar2.svg" alt="">
                                    <span class="fw-bold ms-1">{{ $user->name }}</span>
                                </td>

                                <td>
                                    <a href="mailto:">{{ $user->email }}</a>
                                </td>
                                <td>
                                    <a href="tel:{{ $user->phone }}">{{ $user->phone ?? 'N/A' }}</a>
                                </td>
                                <td>{{ $user->role }}</td>
                                <td>
                                    @if ($user->enable == 1)
                                    <span class="badge rounded-pill bg-success">Enable</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Disable</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic outlined example">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-placement="bottom" title="View" data-toggle="tooltip" data-bs-toggle="modal" data-bs-target="#viewuser{{ $user->id }}"><i class="icofont-eye text-success"></i></button>
                                        <button type="button" class="btn btn-outline-secondary" data-bs-placement="bottom" title="Edit" data-toggle="tooltip" data-bs-toggle="modal" data-bs-target="#edituser{{ $user->id }}"><i class="icofont-edit text-success"></i></button>
                                        @if ($user->id != 1)
                                        <button type="button" class="btn btn-outline-secondary" data-bs-placement="bottom" title="Delete" data-toggle="tooltip" data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                        @endif
                                    </div>
                                </td>
                            </tr>


                            <!-- View user-->
                            <div class="modal fade" id="viewuser{{ $user->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> View User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput877" class="form-label">User Name</label>
                                                        <input type="text" class="form-control" id="exampleFormControlInput877" name="name" value="{{ $user->name }}">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="exampleFormControlInput777" class="form-label">Email</label>
                                                <div class="input-group has-validation">
                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                                                    <input type="text" class="form-control" id="validationCustomUsername" name="email" aria-describedby="inputGroupPrepend" value="{{ $user->email }}">
                                                </div>
                                            </div>
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                                            <input type="text" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" value="{{ $user->whatsapp }}">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                                            <input type="text" class="form-control" id="validationCustomUsername" name="phone" aria-describedby="inputGroupPrepend" value="{{ $user->phone }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput977" class="form-label">User Role *</label>
                                                        <div class="input-group has-validation">
                                                            <input type="text" class="form-control" id="validationCustomUsername" name="role" readonly aria-describedby="inputGroupPrepend" required value="{{ $user->warehouse }}">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Warehouse</label>
                                                        <div class="input-group has-validation">
                                                            <select name="warehouse_id" class="form-select">
                                                                @foreach ($warehouses as $warehouse)
                                                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlTextarea78" class="form-label">Address (optional)</label>
                                                <textarea class="form-control" id="exampleFormControlTextarea78" rows="2" name="address">{{ $user->address }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Edit user-->
                            <div class="modal fade" id="edituser{{ $user->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit user</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('users.update', $user->id) }}" method="post">
                                            @method('PUT')
                                            @csrf
                                            <div class="modal-body">
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput877" class="form-label">User Name</label>
                                                            <input type="text" class="form-control" id="exampleFormControlInput877" name="name" value="{{ $user->name }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="exampleFormControlInput777" class="form-label">Email</label>
                                                    <div class="input-group has-validation">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                                                        <input type="text" class="form-control" id="validationCustomUsername" name="email" aria-describedby="inputGroupPrepend" value="{{ $user->email }}">
                                                    </div>
                                                </div>
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                                                <input type="text" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" value="{{ $user->whatsapp }}">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                                                <input type="text" class="form-control" id="validationCustomUsername" name="phone" aria-describedby="inputGroupPrepend" value="{{ $user->phone }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput977" class="form-label">User Role *</label>
                                                            <div class="input-group has-validation">
                                                                <input type="text" class="form-control" id="validationCustomUsername" name="role" readonly aria-describedby="inputGroupPrepend" required value="{{ $user->warehouse }}">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Warehouse</label>
                                                            <div class="input-group has-validation">
                                                                <select name="warehouse_id" class="form-select">
                                                                    @foreach ($warehouses as $warehouse)
                                                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleFormControlTextarea78" class="form-label">Address (optional)</label>
                                                    <textarea class="form-control" id="exampleFormControlTextarea78" rows="2" name="address">{{ $user->address }}</textarea>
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

                            <!-- Delete user-->
                            <div class="modal fade" id="deleteUser{{ $user->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="{{ route('users.destroy', $user->id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete User Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this User Permanently</p>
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


<!-- Create user-->
<div class="modal fade" id="adduser" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput877" class="form-label">User Name</label>
                                <input type="text" class="form-control" id="exampleFormControlInput877" name="name" placeholder="Type User Name">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput777" class="form-label">Email</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                            <input type="text" class="form-control" id="validationCustomUsername" name="email" aria-describedby="inputGroupPrepend" placeholder="Type Email Address" required>
                            <div class="invalid-feedback">
                              Type Email Address
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput877" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleFormControlInput877" name="password" placeholder="Type Password">
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                    <input type="text" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" required placeholder="Type WhatsApp Number">
                                    <div class="invalid-feedback">
                                    Error!
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                    <input type="text" class="form-control" id="validationCustomUsername" name="phone" aria-describedby="inputGroupPrepend" required placeholder="Type Phone Number">
                                    <div class="invalid-feedback">
                                      Error!
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">User Role *</label>
                                <div class="input-group has-validation">
                                    <select name="warehouse_id" class="form-select">
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Warehouse</label>
                                <div class="input-group has-validation">
                                    <select name="warehouse_id" class="form-select">
                                        @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea78" class="form-label">Address (optional)</label>
                        <textarea class="form-control" id="exampleFormControlTextarea78" rows="2" name="address" placeholder="Type user's address here"></textarea>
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

<!-- Jquery Page Js -->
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
