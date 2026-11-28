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
                    <h3 class="h4 mb-0">Companies List</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-dark btn-set-task w-sm-100" data-bs-toggle="modal" data-bs-target="#addcompany"><i class="icofont-plus-circle me-2 fs-6"></i>Add Company</button>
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
                                <th>Company Name</th>
                                <th>Owner Name</th>
                                <th>Email</th>
                                {{-- <th>Phone</th> --}}
                                <th>Whatsapp</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Package</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($companies as $company)
                            <tr>
                                <td>
                                    <span class="fw-bold ms-1">{{ $company->company_name }}</span>
                                </td>
                                <td>
                                    {{ $company->owner_name }}
                                </td>
                                <td>
                                    <a href="mailto:">{{ $company->owner_email }}</a>
                                </td>
                                {{-- <td>
                                    <i class="icofont-android-tablet fs-6"></i> <a href="tel:{{ $company->owner_number }}">{{ $company->owner_number }}</a>
                                </td> --}}
                                <td>
                                    <span class="avatar rounded-circle text-center pointer sm" data-bs-toggle="modal" data-bs-target="#addUser"><i class="icofont-brand-whatsapp fs-6"></i>{{ $company->whatsapp }}</span>
                                </td>
                                <td>
                                    {{ $company->start_date }}
                                </td>
                                <td>
                                    {{ $company->end_date }}
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $company->package_name }}</span>
                                </td>
                                <td>
                                    @if ($company->enable == 1)
                                    <span class="badge rounded-pill bg-success">Enable</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger">Disable</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic outlined example">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#viewcompany{{ $company->company_id }}"><i class="icofont-eye text-success"></i></button>
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editcompany{{ $company->company_id }}"><i class="icofont-edit text-success"></i></button>
                                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deletecompany{{ $company->company_id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                    </div>
                                </td>
                            </tr>

                            <!-- View Company-->
                            <div class="modal fade" id="viewcompany{{ $company->company_id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> View Company: {{ $company->company_name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput877" class="form-label">Company Name</label>
                                                <input type="text" class="form-control" id="company_name" name="company_name" readonly value="{{ $company->company_name }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput977" class="form-label">Owner Name</label>
                                                <input type="text" class="form-control" name="owner_name" readonly value="{{ $company->owner_name }}">
                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Email</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                                                            <input type="text" class="form-control" name="owner_email" required aria-describedby="inputGroupPrepend" value="{{ $company->owner_email }}" readonly>
                                                            <div class="invalid-feedback">
                                                            Type Email Address
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Package</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-package fs-5"></i></span>
                                                            <input value="{{ $company->package_name }}" class="form-control" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                                            <input type="text" class="form-control" name="whatsapp" readonly aria-describedby="inputGroupPrepend" value="{{ $company->whatsapp }}">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                                            <input type="text" class="form-control" name="owner_number" aria-describedby="inputGroupPrepend" readonly value="{{ $company->owner_number }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlInput977" class="form-label">Start Date *</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                                            <input type="date" class="form-control" name="start_date" readonly value="{{ $company->start_date }}" aria-describedby="inputGroupPrepend">
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlInput777" class="form-label">Expiry Date *</label>
                                                        <div class="input-group has-validation">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                                            <input type="date" class="form-control" name="end_date" value="{{ $company->end_date }}" aria-describedby="inputGroupPrepend" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="deadline-form">
                                                <div class="row g-3 mb-3">
                                                    <div class="col">
                                                        <label for="exampleFormControlTextarea78" class="form-label">Address</label>
                                                        <textarea class="form-control" name="address" id="exampleFormControlTextarea78" rows="1" readonly placeholder="Type company's address here">{{ $company->address }}</textarea>
                                                    </div>
                                                    <div class="col">
                                                        <label for="exampleFormControlTextarea78" class="form-label">Status</label>
                                                        @if($company->enable == 1)
                                                        <input type="text" name="status" class="form-control" readonly value="enable">
                                                        @elseif($company->enable == 0)
                                                        <input type="text" name="status" class="form-control" readonly value="disable">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Edit Company-->
                            <div class="modal fade" id="editcompany{{ $company->company_id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Company</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('companies.update', $company->company_id) }}" method="post">
                                            @method('PUT')
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="exampleFormControlInput877" class="form-label">Company Name</label>
                                                    <input type="text" class="form-control" id="company_name" name="company_name" value="{{ $company->company_name }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleFormControlInput977" class="form-label">Owner Name</label>
                                                    <input type="text" class="form-control" name="owner_name" value="{{ $company->owner_name }}">
                                                </div>
                                                <div class="mb-3">

                                                </div>
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Email</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                                                                <input type="text" class="form-control" name="owner_email" required aria-describedby="inputGroupPrepend" value="{{ $company->owner_email }}">
                                                                <div class="invalid-feedback">
                                                                Type Email Address
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Package</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-package fs-5"></i></span>
                                                                <select name="package_id" class="form-select">
                                                                    <option value="{{ $company->package_id }}">{{ $company->package_name }}</option>
                                                                    @foreach ($packages as $package)
                                                                    <option value="{{ $package->id }}">{{ $package->package_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                                                <input type="text" class="form-control" name="whatsapp" aria-describedby="inputGroupPrepend" value="{{ $company->whatsapp }}">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                                                <input type="text" class="form-control" name="owner_number" aria-describedby="inputGroupPrepend" value="{{ $company->owner_number }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlInput977" class="form-label">Start Date *</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                                                <input type="date" class="form-control" name="start_date" value="{{ $company->start_date }}" aria-describedby="inputGroupPrepend">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlInput777" class="form-label">Expiry Date *</label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                                                <input type="date" class="form-control" name="end_date" value="{{ $company->end_date }}" aria-describedby="inputGroupPrepend">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="deadline-form">
                                                    <div class="row g-3 mb-3">
                                                        <div class="col">
                                                            <label for="exampleFormControlTextarea78" class="form-label">Address</label>
                                                            <textarea class="form-control" name="address" id="exampleFormControlTextarea78" rows="1">{{ $company->address }}</textarea>
                                                        </div>
                                                        <div class="col">
                                                            <label for="exampleFormControlTextarea78" class="form-label">Status</label>
                                                            <select name="enable" class="form-select">
                                                                <option value="{{ $company->status }}">@if($company->enable == 1)
                                                                    enable
                                                                    @elseif($company->enable == 0)
                                                                    disable
                                                                    @endif
                                                                </option>
                                                                <option value="1">enable</option>
                                                                <option value="0">disable</option>
                                                            </select>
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

                            <!-- Modal  Delete Company-->
                            <div class="modal fade" id="deletecompany{{ $company->company_id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deleteCompanyLabel"> Delete Company Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this Company Permanently</p>
                                    </div>
                                    <form action="{{ route('companies.destroy', $company->company_id) }}" method="post">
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


                            <!-- Send Whatsapp Message-->
                            <div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addUserLabel">Invitation</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="inviteby_email">
                                            <div class="input-group mb-3">
                                                <input type="email" class="form-control" placeholder="Email address" id="exampleInputEmail1" aria-describedby="exampleInputEmail1">
                                                <button class="btn btn-dark" type="button" id="button-addon2">Sent</button>
                                            </div>
                                        </div>
                                        <div class="members_list">
                                            <h6 class="fw-bold ">Person </h6>
                                            <ul class="list-unstyled list-group list-group-custom list-group-flush mb-0">
                                                <li class="list-group-item py-3 text-center text-md-start">
                                                    <div class="d-flex align-items-center flex-column flex-sm-column flex-md-column flex-lg-row">
                                                        <div class="no-thumbnail mb-2 mb-md-0">
                                                            <img class="avatar lg rounded-circle" src="assets/images/xs/avatar2.svg" alt="">
                                                        </div>
                                                        <div class="flex-fill ms-3 text-truncate">
                                                            <h6 class="mb-0  fw-bold">Rachel Carr(you)</h6>
                                                            <span class="text-muted">rachel.carr@gmail.com</span>
                                                        </div>
                                                        <div class="members-action">
                                                            <span class="members-role ">Admin</span>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn bg-transparent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="icofont-ui-settings  fs-6"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                <li><a class="dropdown-item" href="#"><i class="icofont-ui-password fs-6 me-2"></i>ResetPassword</a></li>
                                                                <li><a class="dropdown-item" href="#"><i class="icofont-chart-line fs-6 me-2"></i>ActivityReport</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item py-3 text-center text-md-start">
                                                    <div class="d-flex align-items-center flex-column flex-sm-column flex-md-column flex-lg-row">
                                                        <div class="no-thumbnail mb-2 mb-md-0">
                                                            <img class="avatar lg rounded-circle" src="assets/images/xs/avatar3.svg" alt="">
                                                        </div>
                                                        <div class="flex-fill ms-3 text-truncate">
                                                            <h6 class="mb-0  fw-bold">Lucas Baker<a href="#" class="link-secondary ms-2">(Resend invitation)</a></h6>
                                                            <span class="text-muted">lucas.baker@gmail.com</span>
                                                        </div>
                                                        <div class="members-action">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn bg-transparent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    Members
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="icofont-check-circled"></i>

                                                                        <span>All operations permission</span>
                                                                    </a>

                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fs-6 p-2 me-1"></i>
                                                                            <span>Only Invite & manage team</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="btn-group">
                                                                <button type="button" class="btn bg-transparent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="icofont-ui-settings  fs-6"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                <li><a class="dropdown-item" href="#"><i class="icofont-delete-alt fs-6 me-2"></i>Delete Member</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item py-3 text-center text-md-start">
                                                    <div class="d-flex align-items-center flex-column flex-sm-column flex-md-column flex-lg-row">
                                                        <div class="no-thumbnail mb-2 mb-md-0">
                                                            <img class="avatar lg rounded-circle" src="assets/images/xs/avatar8.svg" alt="">
                                                        </div>
                                                        <div class="flex-fill ms-3 text-truncate">
                                                            <h6 class="mb-0  fw-bold">Una Coleman</h6>
                                                            <span class="text-muted">una.coleman@gmail.com</span>
                                                        </div>
                                                        <div class="members-action">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn bg-transparent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    Members
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">
                                                                        <i class="icofont-check-circled"></i>

                                                                        <span>All operations permission</span>
                                                                    </a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fs-6 p-2 me-1"></i>
                                                                            <span>Only Invite & manage team</span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="btn-group">
                                                                <div class="btn-group">
                                                                    <button type="button" class="btn bg-transparent dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="icofont-ui-settings  fs-6"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li><a class="dropdown-item" href="#"><i class="icofont-ui-password fs-6 me-2"></i>ResetPassword</a></li>
                                                                    <li><a class="dropdown-item" href="#"><i class="icofont-chart-line fs-6 me-2"></i>ActivityReport</a></li>
                                                                    <li><a class="dropdown-item" href="#"><i class="icofont-delete-alt fs-6 me-2"></i>Suspend member</a></li>
                                                                    <li><a class="dropdown-item" href="#"><i class="icofont-not-allowed fs-6 me-2"></i>Delete Member</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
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


<!-- Create company-->
<div class="modal fade" id="addcompany" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('companies.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleFormControlInput877" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" required placeholder="Type Company Name">
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Owner Name</label>
                                <input type="text" class="form-control" name="owner_name" required placeholder="Type Company Owner Name">
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Package</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-package fs-5"></i></span>
                                    <select name="package_id" id="package_id" class="form-select">
                                        @foreach ($packages as $package)
                                        <option value="{{ $package->id }}">{{ $package->package_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Email</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-email fs-5"></i></span>
                                    <input type="text" class="form-control" name="owner_email" required aria-describedby="inputGroupPrepend" placeholder="Type Email Address" required>
                                    <div class="invalid-feedback">
                                    Type Email Address
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required placeholder="Type Password">

                            </div>
                        </div>
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">WhatsApp *</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-whatsapp fs-5"></i></span>
                                    <input type="text" class="form-control" name="whatsapp" required aria-describedby="inputGroupPrepend" required placeholder="Type WhatsApp Number">
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Phone</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-mobile-phone fs-5"></i></span>
                                    <input type="text" class="form-control" name="owner_number" aria-describedby="inputGroupPrepend" required required placeholder="Type Phone Number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Start Date *</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                    <input type="date" class="form-control" name="start_date" required aria-describedby="inputGroupPrepend" required>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Expiry Date *</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-ui-timer fs-5"></i></span>
                                    <input type="date" class="form-control" name="end_date" aria-describedby="inputGroupPrepend" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea78" class="form-label">Address (optional)</label>
                        <textarea class="form-control" name="address" id="exampleFormControlTextarea78" rows="2" placeholder="Type company's address here"></textarea>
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
        var addcompany = document.getElementById('addcompany')
        var company = document.getElementById('company_name')

        addcompany.addEventListener('shown.bs.modal', function () {
        company.focus()
        })
    </script>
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
