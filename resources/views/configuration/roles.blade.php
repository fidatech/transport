@extends('layouts.base')
@section('body')
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                    <h3 class="h4 py-3 mb-0">Roles</h3>
                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                        <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addrole"><i class="icofont-plus-circle me-2 fs-6"></i>Add Role</button>
                    </div>
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">
                    <div class="tab-pane fade show active" id="All-list">
                        <div class="row g-3 gy-5 py-3 row-deck">

                            @forelse ($roles as $role)
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-crown-king"></i>
                                                </div>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2">{{ $role->name }}</h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editrole{{ $role->id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleterole{{ $role->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit role-->
                            <div class="modal fade" id="editrole{{ $role->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="{{ route('roles.update', $role->id) }}" method="post">
                                        @method('PUT')
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="editroleLabel"> Edit Role</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Role Name</label>
                                                <input type="text" class="form-control" value="{{ $role->name }}" name="name">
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

                            <!-- Modal  Delete Folder/ File-->
                            <div class="modal fade" id="deleterole{{ $role->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="post">
                                    @method('DELETE')
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deleteroleLabel"> Delete Role Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this role Permanently</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                    </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            @empty

                            @endforelse


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Add role-->
<div class="modal fade" id="addrole" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Role</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('roles.store') }}" method="post">
            @method('POST')
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Role Name</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="Enter Role Name">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Done</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection

