@extends('layouts.base')
@section('body')
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">

        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-pane fade show active" id="Currency">
                    <div class="row g-3 gy-5 py-3 row-deck">
                        <div class="row align-items-center">
                            <div class="border-0 mb-4">
                                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                        <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addCurrency"><i class="icofont-plus-circle me-2 fs-6"></i>Add Currency</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @foreach ($currencies as $currency)
                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                            <div class="card">


                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mt-5">
                                        <div class="lesson_name">
                                            <div class="project-block light-info-bg">
                                                <i class="icofont-dollar"></i>
                                            </div>
                                            <span class="small text-muted project_name fw-bold"> Currency </span>
                                            <h6 class="mb-0 fw-bold  fs-6  mb-2">{{ $currency->name }}</h6>
                                        </div>

                                    </div>

                                    <div class="row g-2 pt-4">

                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <span class="ms-2 bold">Symbol:</span>
                                                <span class="ms-2">{{ $currency->symbol }}</span>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <span class="ms-2 bold">Rate:</span>
                                                <span class="ms-2">{{ number_format($currency->rate, 3) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-list pt-4">
                                            <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editCurrency{{ $currency->id }}"><i class="icofont-edit text-info"></i></button>
                                            <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deleteCurrency{{ $currency->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Update Currency -->
                        <div class="modal fade" id="editCurrency{{ $currency->id }}" tabindex="-1"  aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Currency</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="{{ route('currencies.update', $currency->id) }}" method="post">
                                    @method('PUT')
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput77" class="form-label">Currency Name</label>
                                            <input type="text" class="form-control" id="exampleFormControlInput77" name="name" value="{{ $currency->name }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput77" class="form-label">Currency Symbol</label>
                                            <input type="text" class="form-control" id="exampleFormControlInput77" name="symbol" value="{{ $currency->symbol }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="exampleFormControlInput77" class="form-label">Currency Rate</label>
                                            <input type="text" class="form-control" id="exampleFormControlInput77" name="rate" value="{{ $currency->rate }}">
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
                        <div class="modal fade" id="deleteCurrency{{ $currency->id }}" tabindex="-1"  aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                            <div class="modal-content">
                                <form action="{{ route('currencies.destroy', $currency->id) }}" method="post">
                                @method('DELETE')
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Currency Permanently?</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body justify-content-center flex-column d-flex">
                                    <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                    <p class="mt-4 fs-5 text-center">You can only delete this Currency Permanently</p>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Add Currency -->
<div class="modal fade" id="addCurrency" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Currency</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('currencies.store') }}" method="post">
            @method('POST')
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Currency Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Currency Name" required>
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="symbol" name="symbol" placeholder="Enter Currency Symbol" required>
                </div>

                <div class="mb-3">
                    <label for="rate" class="form-label">Currency Rate <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="rate" name="rate" placeholder="Enter Currency Rate" required>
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

