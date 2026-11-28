@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
@stop
@section('body')
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
            <ul class="nav nav-tabs tab-body-header rounded ms-0 ms-md-3 prtab-set w-sm-100" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#All" role="tab">All Time</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#Today" role="tab">Today</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#ThisMonth" role="tab">This Month</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#ThisYear" role="tab">This Year</a></li>
            </ul>
        </div>

        <div class="row g-3">
            <div class="col-lg-12 col-md-12">
                <div class="tab-content">
                    <!-- ALL -->
                    <div class="tab-pane fade show active" id="All">
                        <div class="row pb-3 row-deck">
                            <div class="col-xl-8">
                                <div class="card border-dark mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Debit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2">$ {{ number_format($total_debit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-danger mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Credit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($total_credit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-info mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Balance</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:blue">$ {{ number_format($balance, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Profit</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:green">$ {{ number_format($profit, 2) }}</span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-4">
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Search by Customer Code</h6>
                                    </div>
                                    <div class="card-body">
                                        <input type="text" name="customer_code" class="form-control customer_code" id="customer_code" autofocus placeholder="Type Customer Code and hit Enter">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today -->
                    <div class="tab-pane fade" id="Today">
                        <div class="row pb-3 row-deck">
                            <div class="col-xl-8">
                                <div class="card border-dark mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Debit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2">$ {{ number_format($td_total_debit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-danger mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Credit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($td_total_credit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-info mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Balance</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:blue">$ {{ number_format($td_balance, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Profit</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:green">$ {{ number_format($td_profit, 2) }}</span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-4">
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Search by Customer Code</h6>
                                    </div>
                                    <div class="card-body">
                                        <input type="text" name="customer_code" class="form-control customer_code" id="customer_code" autofocus placeholder="Type Customer Code and hit Enter">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Yesterday -->
                    <div class="tab-pane fade" id="ThisMonth">
                        <div class="row pb-3 row-deck">
                            <div class="col-xl-8">
                                <div class="card border-dark mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Debit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2">$ {{ number_format($tm_total_debit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-danger mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Credit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($tm_total_credit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-info mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Balance</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:blue">$ {{ number_format($tm_balance, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Profit</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:green">$ {{ number_format($tm_profit, 2) }}</span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-4">
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Search by Customer Code</h6>
                                    </div>
                                    <div class="card-body">
                                        <input type="text" name="customer_code" class="form-control customer_code" id="customer_code" autofocus placeholder="Type Customer Code and hit Enter">
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="tab-pane fade" id="ThisYear">
                        <div class="row pb-3 row-deck">

                            <div class="col-xl-8">
                                <div class="card border-dark mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Debit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2">$ {{ number_format($ty_total_debit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-danger mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Total (Credit)</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:red">$ {{ number_format($ty_total_credit, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-info mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Balance</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:blue">$ {{ number_format($ty_balance, 2) }}</span>
                                    </div>
                                </div>
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Profit</h6>
                                    </div>
                                    <div class="card-body">
                                        <span class="h3 d-block mb-2" style="color:green">$ {{ number_format($ty_profit, 2) }}</span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-4">
                                <div class="card border-success mx-2">
                                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                        <h6 class="mb-0 fw-bold">Search by Customer Code</h6>
                                    </div>
                                    <div class="card-body">
                                        <input type="text" name="customer_code" class="form-control customer_code" id="customer_code" autofocus placeholder="Type Customer Code and hit Enter">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">Hawala List</h3>
                    @if (auth()->user()->role == 'admin')
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1 mx-2" data-bs-toggle="modal" data-bs-target="#addPayment"><i class="icofont-plus-circle me-2 fs-6"></i>New <span style="font-size: 16px">(Debit)</span></button>
                        <button type="button" class="btn btn-warning border lift mt-1" data-bs-toggle="modal" data-bs-target="#addBanam"><i class="icofont-minus-circle me-2 fs-6"></i>New <span style="font-size: 16px">(Credit)</span></button>
                    </div>
                    @endif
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
                            <table id="myProjectTable" class="table table-hover align-middle" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer Code</th>
                                        <th>Name</th>
                                        <th>Actual Amount</th>
                                        <th>Exchange Rate</th>
                                        <th>Debit ($)</th>
                                        <th>Credit ($)</th>
                                        <th>Type</th>
                                        <th>Payment Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hawalas as $hawala)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><a href="{{ url('customer-hawala', $hawala->customer_code) }}" class="fw-bold text-secondary">{{ $hawala->customer_code }}</a></td>
                                        <td>{{ $hawala->name }}</td>
                                        <td>@if ($hawala->type == 'debit')
                                             {{ $hawala->actual_amount }}
                                        @elseif($hawala->type == 'credit')
                                             {{ $hawala->actual_amount }}
                                        @endif</td>
                                        <td>{{ $hawala->exchange_rate }}</td>
                                        <td><span class="fw-bold ms-1">$ {{ $hawala->debit }}</span></td>
                                        <td><span class="fw-bold ms-1">$ {{ $hawala->credit }}</span></td>
                                        <td>@if ($hawala->hawala_type == 'onhold')
                                            Amanat
                                       @elseif($hawala->hawala_type == 'released')
                                            Release
                                       @endif</td>
                                        <td>{{ $hawala->hawala_date }}</td>
                                        <td>
                                            @if (auth()->user()->role == 'admin')
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                @if ($hawala->hawala_type == 'onhold')
                                                   <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#releaseHawala{{ $hawala->id }}"><i class="icofont-tick-mark text-success"></i></button>
                                                @endif
                                                {{-- <button type="button" class="btn btn-outline-info mx-2" data-bs-toggle="modal" data-bs-target="#editHawala{{ $hawala->hawala_id }}"><i class="icofont-edit text-success"></i></button> --}}
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteHawala{{ $hawala->hawala_id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- <div class="modal fade" id="editHawala{{ $hawala->hawala_id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Hawala (Debit / Credit)</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('hawala.update', $hawala->hawala_id) }}" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Hawala Type</label>
                                                            <select name="hawala_type" class="form-control form-select">
                                                                <option value="{{ $hawala->hawala_type }}">
                                                                @if ($hawala->hawala_type == 'onhold')
                                                                Amanat
                                                                @elseif ($hawala->hawala_type == 'released')
                                                                Released
                                                                @endif
                                                                </option>
                                                                <option value="released">Release</option>
                                                                <option value="onhold">Amanat</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Customer Code</label>
                                                            <input type="text" name="customer_code" class="form-control customer_code" value="{{ $hawala->customer_code }}">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Description</label>
                                                            <textarea class="form-control" id="exampleFormControlTextarea78" rows="3" name="description">{{ $hawala->description }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Actual Amount (Cash or Transfer)</label>
                                                            <div class="input-group has-validation">
                                                                <input type="number" class="form-control" id="validationCustomUsername"
                                                                onkeyup="calc()" name="actual_amount" aria-describedby="inputGroupPrepend" value="{{ $hawala->actual_amount }}" autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Exchange Rate</label>
                                                            <div class="input-group has-validation">
                                                                <input type="number" class="form-control" step="any" id="validationCustomUsername"
                                                                onkeyup="calc()" name="exchange_rate" aria-describedby="inputGroupPrepend" value="{{ $hawala->exchange_rate }}" autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Total Amount <span class="strong"> (Converted)</span></label>
                                                            <div class="input-group has-validation">
                                                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-dollar fs-5"></i></span>
                                                                <input type="number" class="form-control" id="validationCustomUsername" name="debit"
                                                                aria-describedby="inputGroupPrepend" value="{{ $hawala->debit_amount }}" readonly autocomplete="false">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleFormControlInput977" class="form-label">Date of Hawala (Transfer)</label>
                                                            <div class="input-group has-validation">
                                                                <input type="date" class="form-control" id="validationCustomUsername" name="hawala_date"
                                                                aria-describedby="inputGroupPrepend" value="{{ $hawala->hawala_date }}">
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
                                    </div> --}}

                                    <div class="modal fade" id="releaseHawala{{ $hawala->id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title  fw-bold" id="deleteItemLabel"> Release this Hawala?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body justify-content-center flex-column d-flex">
                                                <i class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                                <p class="mt-4 fs-5 text-center">You can only RELEASE this Hawala Permanently</p>
                                            </div>
                                            <form action="{{ route('hawala.edit', $hawala->id) }}" method="post">
                                            @method('HEAD')
                                            @csrf
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-info color-fff">Update</button>
                                            </div>
                                            </form>
                                        </div>
                                        </div>
                                    </div>

                                    <!--Delete Hawala -->
                                    <div class="modal fade" id="deleteHawala{{ $hawala->hawala_id }}" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <form action="{{ route('hawala.destroy', $hawala->hawala_id) }}" method="post">
                                                @method('DELETE')
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Hawala Permanently?</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body justify-content-center flex-column d-flex">
                                                    <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                    <p class="mt-4 fs-5 text-center">You can only delete this Hawala Permanently</p>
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


<!-- Add Hawala (Jama) -->
<div class="modal fade" id="addPayment" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> New Hawala (Debit)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('hawala.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Hawala Type</label>
                        <select name="hawala_type" class="form-control form-select">
                            <option value="released">Release</option>
                            <option value="onhold">Amanat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Customer Code</label>
                        <input type="text" name="customer_code" class="form-control customer_code" placeholder="Search By Customer Code" required>
                        <input type="hidden" name="type" class="form-control" value="debit">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Description</label>
                        <textarea class="form-control" id="exampleFormControlTextarea78" rows="2" name="description"
                        placeholder="Type payment description here" required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Amount (Cash or Transfer)</label>
                            <input type="number" class="form-control actual_amount" id="validationCustomUsername" onkeyup="calc()"
                            name="actual_amount" aria-describedby="inputGroupPrepend" placeholder="Type Amount" autocomplete="false" required>
                        </div>
                        <div class="col">
                            <label for="datepickerdedone" class="form-label">Currency</label>
                            <select name="currency_id" class="form-control form-select">
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Exchange Rate</label>
                        <div class="input-group has-validation">
                            <input type="number" class="form-control exchange_rate" step="any" id="validationCustomUsername" onkeyup="calc()"
                            name="exchange_rate" aria-describedby="inputGroupPrepend" placeholder="Type Exchange Rate" autocomplete="false" required>
                        </div>
                        </div>
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Total Amount <span class="strong"> (Converted)</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-dollar fs-5"></i></span>
                                <input type="number" class="form-control dr" id="dr" name="debit"
                                aria-describedby="inputGroupPrepend" value="0" readonly autocomplete="false" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Date of Hawala (Transfer)</label>
                        <div class="input-group has-validation">
                            <input type="date" class="form-control" id="validationCustomUsername" name="hawala_date" value="{{ date('Y-m-d') }}" required>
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
<!-- Add Hawala (Credit) -->
<div class="modal fade" id="addBanam" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> New Hawala (Credit)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('hawala.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Customer Code</label>
                        <input type="text" name="customer_code" class="form-control customer_code" placeholder="Search By Customer Code" required>
                        <input type="hidden" name="type" class="form-control" value="credit">
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Description</label>
                        <textarea class="form-control" id="exampleFormControlTextarea78" rows="1" name="description"
                        placeholder="Type payment description here" required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Amount (Cash or Transfer)</label>
                            <input type="number" class="form-control cractual_amount" id="validationCustomUsername" onkeyup="banam()"
                            name="actual_amount" aria-describedby="inputGroupPrepend" placeholder="Type Amount" autocomplete="false" required>
                        </div>
                        <div class="col">
                            <label for="datepickerdedone" class="form-label">Currency</label>
                            <select name="currency_id" class="form-control form-select">
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Exchange Rate</label>
                            <div class="input-group has-validation">
                                <input type="number" class="form-control crexchange_rate" step="any" id="validationCustomUsername" onkeyup="banam()"
                                name="exchange_rate" aria-describedby="inputGroupPrepend" placeholder="Type Exchange Rate" autocomplete="false" required>
                            </div>
                        </div>
                        <div class="col">
                            <label for="exampleFormControlInput977" class="form-label">Total Amount <span class="strong"> (Converted)</span></label>
                            <div class="input-group has-validation">
                                <input type="number" class="form-control cr" id="cr" name="credit"
                                aria-describedby="inputGroupPrepend" value="0" readonly autocomplete="false" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Profit <span class="strong"> (In USD)</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" id="inputGroupPrepend"><i class="icofont-dollar fs-5"></i></span>
                            <input type="number" class="form-control" name="profit" step="any"
                            aria-describedby="inputGroupPrepend" value="0" autocomplete="false" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Date of Hawala (Transfer)</label>
                        <div class="input-group has-validation">
                            <input type="date" class="form-control" id="validationCustomUsername" name="hawala_date" value="{{ date('Y-m-d') }}" aria-describedby="inputGroupPrepend" required>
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


<script>
    function calc(){
        let actual_amount = $(".actual_amount").val();
        let exchange_rate = $('.exchange_rate').val();
        let total = parseFloat(actual_amount) / parseFloat(exchange_rate);
        $('.dr').val(total.toFixed(2));
    }

    function banam(){
        let actual_amount = $(".cractual_amount").val();
        let exchange_rate = $('.crexchange_rate').val();
        let net = parseFloat(actual_amount) / parseFloat(exchange_rate);
        $('.cr').val(net.toFixed(2));
    }


    var input = document.getElementByClass("customer_code");
    input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        event.preventDefault();
        window.location.replace("customer-hawala/" + input.value );
      }
    });
</script>
@endsection
@section('script')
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
});
</script>
@endsection
