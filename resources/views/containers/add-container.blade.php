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
                    <h3 class="h4 mb-0">Containers List</h3>
                    @if (auth()->user()->role == 'admin')
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addContainer"><i class="icofont-plus-circle me-2 fs-6"></i>Add New Container</button>
                    </div>
                    @endif
                </div>
            </div>
        </div> <!-- Row end  -->

    </div>
</div>

<script>
    var input = document.getElementById("container_code");
    input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        event.preventDefault();
        window.location.replace("load-container/" + input.value );
      }
    });
</script>

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row clearfix g-3">
        <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-header pt-3 d-flex  bg-transparent">
                        <h6 class="mb-0 fw-bold">Recent Containers </h6>
                    </div>
                    <div class="card-body">
                        <table id="containersTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Container Number</th>
                                    <th>Agent Name</th>
                                    <th>Port Name</th>
                                    <th>Warehouse</th>
                                    <th>Shipping Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
        </div>
        </div><!-- Row End -->
    </div>
</div>


<!-- Add Container -->
<div class="modal fade" id="addContainer" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add New Container</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('containers.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Code Number</label>
                                <input type="number" class="form-control" min="0" id="exampleFormControlInput977" name="container_code" required placeholder="Type Code Number">
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput877" class="form-label">Container Number</label>
                                <input type="text" class="form-control" id="exampleFormControlInput877" name="container_number" required placeholder="Type Container Number">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Container B/L</label>
                        <input type="text" class="form-control" id="exampleFormControlInput977" name="b_l" placeholder="Type Container Bill Number" required>
                    </div>

                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Port</label>
                                <select name="port" class="form-select">
                                    <option value="" selected>Select a Port</option>
                                    @foreach ($ports as $port)
                                    <option value="{{ $port->id }}">{{ $port->port_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Warehouse</label>
                                <select name="warehouse_id" class="form-select">
                                    @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="exampleFormControlInput977" class="form-label">Shipline *</label>
                                <div class="input-group has-validation">
                                    <input type="text" class="form-control" id="validationCustomUsername" aria-describedby="inputGroupPrepend" required name="ship_line" placeholder="Type Shipline">
                                    <div class="invalid-feedback">
                                    Error!
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <label for="exampleFormControlInput777" class="form-label">Free Time</label>
                                <div class="input-group has-validation">
                                    <input type="number" class="form-control" id="validationCustomUsername" required aria-describedby="inputGroupPrepend" name="free_time" placeholder="Type Free Time">
                                    <div class="invalid-feedback">
                                      Error!
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Route Agent</label>
                       <select name="agent" class="form-select" required>
                           <option value="" selected>Select a Route Agent</option>
                           @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                           @endforeach
                       </select>
                    </div>

                    <div class="mb-3">
                        <label for="exampleFormControlInput977" class="form-label">Shipment Date</label>
                        <input type="date" class="form-control" id="exampleFormControlInput977" name="shipping_date" value="{{ date('Y-m-d') }}" required>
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

<script type="text/javascript">
    $(function() {

        var table = $('#containersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('containers.index') }}",
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'container_number',
                    name: 'container_number'
                },
                {
                    data: 'agent',
                    name: 'agent'
                },
                {
                    data: 'port',
                    name: 'port'
                },
                {
                    data: 'warehouse',
                    name: 'warehouse'
                },
                {
                    data: 'shipment_source',
                    name: 'shipment_source'
                },
                {
                    data: 'shipping_date',
                    name: 'shipping_date'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });

    function reloadTable() {
        /*
            reload the data on the datatable
        */
        $('#customersTable').DataTable().ajax.reload();
    }

</script>
@endsection
