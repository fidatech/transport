@extends('layouts.base')
@section('styles')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            display: none;
            float: left;
            min-width: 100%;
            padding: 5px 0;
            margin: 2px 0 0;
            font-size: 14px;
            text-align: left;
            list-style: none;
            background-color: #fff;
            border: 1px solid #ccc;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: 4px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, .175);
        }

        .dropdown-menu>li>a {
            display: block;
            padding: 3px 20px;
            clear: both;
            font-weight: normal;
            line-height: 1.42857143;
            color: #333;
            white-space: nowrap;
        }

        .dropdown-menu>li>a:hover,
        .dropdown-menu>li>a:focus {
            text-decoration: none;
            color: #262626;
            background-color: #f5f5f5;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')
    <!-- Body: Body -->
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row clearfix g-3">

                <div class="col-xl-8 col-md-8 col-sm-12">
                    <div class="card border-dark">
                        <div class="card-header pt-3  bg-transparent">
                            <div class="row">
                                <h6 class="mb-2 fw-bold">{{ __('pages.container_number') }}: {{ $container->container_number }} - {{ __('pages.container_type') }}: {{ $container->container_type }}</h6>
                                @if (auth()->user()->role == 'admin')
                                    @if ($container->status == 'Loading')
                                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                                            {{-- <button type="button" class="btn btn-primary border lift mt-1"
                                                onclick="createItem()"><i class="icofont-plus-circle me-2 fs-6"></i>Add New Item</button> --}}
                                            <!-- Button to open the modal -->
                                            {{-- <button type="button" class="btn btn-primary border lift mt-1"
                                                data-toggle="modal" onclick="moveItem()">
                                                <i class="icofont-arrow-down me-2 fs-6"></i>Move from Warehouse</button> --}}


                                            <!-- Modal -->
                                            {{-- <div class="modal fade" id="movefrom" tabindex="-1" role="dialog"
                                                aria-labelledby="myModalLabel">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel">Modal Title</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="text" id="searchInput" class="form-control"
                                                                placeholder="Search...">

                                                            <ul id="autocompleteDropdown" class="dropdown-menu"
                                                                style="display: none;"></ul>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="button" id="moveButton"
                                                                class="btn btn-primary">Move</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.port_name') }}:
                                            <span class="">
                                                {{ $container->_port->port_name }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.agent_name') }}:
                                            <span class="badge bg-warning text-dark">
                                                {{ $container->_agent->name }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.ship_line') }}:
                                            <span class="">
                                                {{ $container->ship_line }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.free_time') }}:
                                            <span class="badge bg-dark">
                                                {{ $container->free_time }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.shipping_date') }}:
                                            <span class="form-label">
                                                <span class="mb-0 text-danger">{{ $container->shipping_date }}</span>
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.status') }}:
                                            <span class="form-label">
                                                @if ($container->status == 'Loading')
                                                    <span class="badge bg-info">{{ __('pages.loading') }}</span>
                                                @elseif ($container->status == 'Sealed')
                                                    <span class="badge bg-warning">{{ __('pages.sealed') }}</span>
                                                @elseif ($container->status == 'Arrived')
                                                    <span class="badge bg-success">{{ __('pages.arrived') }}</span>
                                                @elseif ($container->status == 'Unload')
                                                    <span class="badge bg-success">{{ __('pages.unloaded') }}</span>
                                                @endif
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            {{ __('pages.cortons') }}:
                                            <span class="">
                                                @if (empty($total_items))
                                                    0
                                                @else
                                                    {{ $total_items->total_cortons }}
                                                @endif
                                            </span>
                                        </li>
                                        @if (!empty($total_items) && $total_items->total_cbm > 0)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ __('pages.area_m2') }}:
                                                <span class="">
                                                    {{ $total_items->total_cbm }}
                                                </span>
                                            </li>
                                        @endif
                                        @if (!empty($total_items) && $total_items->total_weight > 0)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ __('pages.weight') }}:
                                                <span class="mb-0">{{ $total_items->total_weight }} (KGs)</span>
                                            </li>
                                        @endif
                                        @if (auth()->user()->role == 'admin')
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ __('pages.total_expense') }}:
                                                <span class="mb-0 text-danger">$ {{ number_format($total_expense, 2) }}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ __('pages.total_rent') }}:
                                                <span class="form-label">
                                                    @if (empty($total_items))
                                                        $ 0.00
                                                    @else
                                                        $ {{ number_format($total_items->total_rents, 2) }}
                                                    @endif
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ __('pages.balance') }}:
                                                <span class="form-label text-blue">
                                                    @if (empty($total_items))
                                                        $ 0.00
                                                    @else
                                                        $
                                                        {{ number_format($total_items->total_rents - $total_expense, 2) }}
                                                    @endif
                                                </span>
                                            </li>
                                        @endif
                                    </ul>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-4 col-sm-12">
                    <div class="card border-dark" id="summary">
                        <div class="card-header pt-2 d-flex  bg-transparent">
                            <h6 class="mb-0 fw-bold">{{ __('pages.container_expenses') }}</h6>
                        </div>

                        <div class="card-body">
                            @if (auth()->user()->role == 'admin')
                                <div class="mb-1">
                                    <button type="button" class="btn btn-block w-100 btn-primary"
                                        onclick="window.location='{{ url('transport-expense', $container->container_id) }}'">
                                        <i class="icofont-plus-circle fs-6"></i>
                                        {{ __('pages.transport_expense') }}
                                    </button>
                                </div>
                                <div class="mb-1">
                                    <button type="button" class="btn btn-block w-100 btn-info"
                                        onclick="window.location='{{ url('custom-expense', $container->container_id) }}'">
                                        <i class="icofont-plus-circle fs-6"></i>
                                        {{ __('pages.custom_expense') }}
                                    </button>
                                </div>
                                <div class="mb-1">
                                    <button type="button" class="btn btn-block w-100 btn-danger text-white"
                                        onclick="window.location='{{ url('other-expense', $container->container_id) }}'">
                                        <i class="icofont-plus-circle fs-6"></i>
                                        {{ __('pages.miscellaneous_expense') }}
                                    </button>
                                </div>

                                {{-- @if ($container->status == 'Loading')
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-block w-100 btn-danger"
                                            onclick="window.location='{{ url('sealContainer', $container->container_id) }}'">
                                            <i class="icofont-ui-close fs-6"></i>
                                            {{ __('pages.seal_container') }}
                                        </button>
                                    </div>
                                @else
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-block w-100 btn-danger disabled"
                                            onclick="window.location='{{ url('sealContainer', $container->container_id) }}'">
                                            <i class="icofont-ui-close fs-6"></i>
                                            {{ __('pages.container_sealed') }}
                                        </button>
                                    </div>
                                @endif
                                @if ($container->status == 'Sealed' || $container->status == 'Unload')
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-block w-100 btn-primary"
                                            onclick="window.location='{{ url('unloadContainer', $container->container_id) }}'">
                                            <i class="icofont-arrow-down fs-6"></i>
                                            {{ __('pages.unload_container') }}
                                        </button>
                                    </div>
                                @endif --}}

                                <div class="mb-1">
                                    <button type="button" class="btn btn-block w-100 btn-primary no-print"
                                        onclick="printSummary()">
                                        <i class="icofont-print fs-6"></i>
                                        {{ __('pages.print_report') }}
                                    </button>
                                </div>
                                <div class="mb-1">
                                    <a href="{{ url('print-container-items', $container->container_id) }}" type="button"
                                        class="btn btn-block w-100 btn-primary no-print">
                                        <i class="icofont-download fs-6"></i>
                                        {{ __('pages.download_sample_list') }}
                                    </a>
                                </div>
                                <div class="mb-1">
                                    <a href="{{ url('downloadPackingList', $container->container_id) }}" type="button"
                                        class="btn btn-block w-100 btn-success no-print">
                                        <i class="icofont-download fs-6"></i>
                                        {{ __('pages.download_packing_list') }}
                                    </a>
                                </div>
                                <div class="mb-1">
                                    <a href="{{ url('downloadInvoice', $container->container_id) }}" type="button"
                                        class="btn btn-block w-100 btn-success no-print">
                                        <i class="icofont-download fs-6"></i>
                                        {{ __('pages.download_invoice') }}
                                    </a>
                                </div>

                                @if ($pendings > 0)
                                    <div class="mb-1">
                                        <button type="button" class="btn btn-block w-100 btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#approveAll">
                                            <i class="icofont-tick-mark text-success"></i>
                                            {{ __('pages.approve_all_items') }}
                                        </button>
                                    </div>
                                @endif
                                <div class="modal fade" id="approveAll" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title  fw-bold" id="deleteItemLabel">
                                                    {{ __('pages.approve_all_items_at_once') }}?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body justify-content-center flex-column d-flex">
                                                <i class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                                <p class="mt-4 fs-5 text-center">{{ __('pages.do_you_want_approve_all_items') }}</p>
                                            </div>
                                            <form action="{{ url('approveAll', $container->container_id) }}"
                                                method="post">
                                                @method('HEAD')
                                                @csrf
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">{{ __('pages.cancel') }}</button>
                                                    <button type="submit" class="btn btn-info color-fff">{{ __('pages.approve_all') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .row .col-2 {
                    padding-right: 2px;
                    padding-left: 5px;
                }

                .row .col {
                    padding-right: 2px;
                    padding-left: 2px;
                }
            </style>
            <div class="col-xl-12 col-md-12 col-sm-12 py-2">
                <div class="card border-primary" id="summary">
                    <div class="card-header pt-2 d-flex">
                        <h6 class="mb-0 fw-bold" id="itemTitle">{{ __('pages.add_item') }}</h6>
                    </div>

                    <div class="card-body">
                        <form method="post" id="addItemForm">
                            @method('POST')
                            @csrf
                            <div class="row">
                                <div class="col-2">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <input type="hidden" name="currency_id" id="currency_id" value="2">
                                    <input type="hidden" name="measure_type" id="measure_type">
                                    <label for="customer_id" class="form-label">{{ __('pages.customer_name') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-select"
                                        data-placeholder="{{ __('pages.please_select') }}" required>
                                        <option label="{{ __('pages.please_select') }}"></option>
                                        @foreach ($customers as $item)
                                            <option value="{{ $item->id }}">[{{ $item->customer_code }}]
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-2">
                                    <label for="description" class="form-label">{{ __('pages.description') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="description" id="description" class="form-control">
                                </div>
                                <div class="col">
                                    <label for="cortons" class="form-label">{{ __('pages.cortons') }}</label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" id="cortons" min="0"
                                            aria-describedby="inputGroupPrepend" required name="cortons" placeholder="0">
                                        <div class="invalid-feedback">
                                            {{ __('pages.error') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="quantity" class="form-label">{{ __('pages.pcs') }}</label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" id="quantity" required
                                            aria-describedby="inputGroupPrepend" name="quantity" placeholder="0">
                                        <div class="invalid-feedback">
                                            {{ __('pages.error') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="measure_type1" class="form-label">{{ __('pages.type') }}</label>
                                    <select name="measure_type1" id="measure_type1" class="form-select"
                                        data-placeholder="{{ __('pages.select') }}" required>
                                        <option label="{{ __('pages.select') }}"></option>
                                        <option value='kgs'>{{ __('pages.kgs') }}</option>
                                        <option value='cbm'>{{ __('pages.cbm') }}</option>
                                        <option value='auto'>{{ __('pages.auto') }}</option>
                                    </select>
                                </div>

                                <div class="col">
                                    <label for="weight" class="form-label">{{ __('pages.cbm') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cbm" name="cbm"
                                        placeholder="0" required>
                                </div>
                                <div class="col">
                                    <label for="weight" class="form-label">{{ __('pages.weight') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="weight" name="weight"
                                        placeholder="0" required>
                                </div>
                                <div class="col">
                                    <label for="price" class="form-label">{{ __('pages.uw_price') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="price" name="price"
                                        placeholder="0" required>
                                </div>


                                <div class="col-2">
                                    <label for="total_rent" class="form-label">{{ __('pages.total_rent') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="total_rent" name="total_rent"
                                        placeholder="0" required>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn btn-success" style="margin-top: 31px;"
                                        id="save_item_btn"><i class="icofont-plus-circle fs-6"></i> {{ __('pages.add') }}</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- Container Items Table Here --}}
            <div class="col-lg-12 py-2">
                <div class="card border-warning mb-3">
                    <div class="card-header pt-3 d-flex  bg-transparent">
                        <h6 class="mb-0 fw-bold">{{ __('pages.container_items_list') }}</h6>
                    </div>
                    <div class="card-body">
                        <table id="LoadContainersTable" class="table table-hover align-middle text-center mb-0"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('pages.customer') }}</th>
                                    <th>{{ __('pages.description') }}</th>
                                    <th>{{ __('pages.cortons') }}</th>
                                    <th>{{ __('pages.quantity') }}</th>
                                    <th>{{ __('pages.cbm') }}</th>
                                    <th>{{ __('pages.weight') }}</th>
                                    <th>{{ __('pages.price') }}</th>
                                    <th>{{ __('pages.total_rent') }}</th>
                                    <th>{{ __('pages.measure_type') }}</th>
                                    <th>{{ __('pages.status') }}</th>
                                    <th>{{ __('pages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('#LoadContainersTable').DataTable({
                processing: true,
                serverSide: true,
                paging: false,
                ajax: "{{ url('load-container', request()->route('id')) }}",
                columns: [{
                        data: 'index',
                        name: 'index'
                    },
                    {
                        data: 'customer_code',
                        name: 'customer_code'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'cortons',
                        name: 'cortons'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'cbm',
                        name: 'cbm'
                    },
                    {
                        data: 'weight',
                        name: 'weight'
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'sub_total',
                        name: 'sub_total'
                    },
                    {
                        data: 'measure_type',
                        name: 'measure_type'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row, meta) {
                            if (data === 'Approved') {
                                return '<i class="fa fa-check"></i>'; // Replace with your tick icon HTML
                            } else {
                                return '<i class="fa fa-times"></i>'; // Replace with your x icon HTML
                            }
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).find('td:nth-child(6)').css({
                        'background-color': '#ADD8E6',
                        'color': '#000000'
                    });
                    $(row).find('td:nth-child(7)').css({
                        'background-color': '#E6BAAC',
                        'color': '#000000'
                    });
                    $(row).find('td:nth-child(8)').css({
                        'background-color': '#FFFFCC',
                        'color': '#000000'
                    });
                    $(row).find('td:nth-child(9)').css({
                        'background-color': '#FFFFCC', // Ivory
                        'color': '#000000'
                    });
                }
            });

            function numberWithCommas(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
        });

        function reloadTable() {
            $('#LoadContainersTable').DataTable().ajax.reload();
        }

        $("#save_item_btn").click(function(event) {
            event.preventDefault();

            let updateId = $('#addItemForm #update_id').val();

            if (updateId) {
                updateItem(updateId);
            } else {
                storeItem();
            }
        });

        $(document).on("input", "#price, #cbm, #weight", function(event) {
            updateTotalRent();
        });

        $(document).on("change", "#measure_type1", function(event) {
            updateTotalRent();
        });

        function updateTotalRent() {
            var type = $("#measure_type1").val();
            var extra_rent = $('#extra_rent').val();
            var price = parseFloat($("#price").val());
            var cbm = parseFloat($("#cbm").val());
            var weight = parseFloat($("#weight").val());
            var net = weight / cbm;

            if (type === 'kgs') {
                var total = (weight / 1000) * price;
                if (!isNaN(total)) {
                    $('#total_rent').val(total.toFixed(2));
                    $('#measure_type').val('kgs');
                }
            } else if (type === 'cbm') {
                var total = (cbm) * price;
                if (!isNaN(total)) {
                    $('#total_rent').val(total.toFixed(2));
                    $('#measure_type').val('cbm');
                }
            } else if (type === 'auto') {
                if (net >= 1000) {
                    var total = (net / 1000) * price;
                    if (!isNaN(total)) {
                        $('#total_rent').val(total.toFixed(2));
                        $('#measure_type').val('cbm');
                    }
                } else {
                    var total_cbm = cbm * price;
                    var total_kgs = weight / 1000 * price;

                    if (total_cbm < total_kgs) {
                        var total = total_kgs;
                        $('#measure_type').val('kgs');
                    } else {
                        var total = total_cbm;
                        $('#measure_type').val('cbm');
                    }

                    if (!isNaN(total)) {
                        $('#total_rent').val(total.toFixed(2));
                    }
                }
            }
        }

        function moveItem() {
            $('#movefrom').modal('show');
        }

        function createItem() {

            $("#alert-div").html("");
            $("#error-div").html("");
            $("#update_id").val("");
            $("#addItem").find('#save_item_btn').prop("disabled", false);
            let customer = "<option value='' selected disabled>{{ __('pages.select_customer') }}</option>" +
                "@foreach ($customers as $item)" +
                "<option value='{{ $item->id }}'>[{{ $item->customer_code }}] - {{ $item->name }}</option>" +
                "@endforeach";
            $("#customer_id").html("");
            $("#customer_id").append(customer).prop("disabled", false);


            $("#description").val("").prop("disabled", false);

            $("#cortons").val("").prop("disabled", false);
            $("#quantity").val("").prop("disabled", false);
            $("#measure_type1").html("").prop("disabled", false);
            let measure_type = "<option value='' selected disabled>{{ __('pages.select_measure_type') }}</option>" +
                "<option value='kgs'>KGs</option><option value='cbm'>CBM</option>";
            $("#measure_type1").append(measure_type).prop("disabled", false);

            $("#price").val("").prop("disabled", false);
            $("#weight").val("").prop("disabled", false);
            $("#cbm").val("").prop("disabled", false);
            $("#total_rent").val("").prop("disabled", false);

            $("#addItem").modal('show');

        }

        function storeItem() {
            $("#save_item_btn").prop('disabled', true);
            let data = {
                container_id: "{{ request()->route('id') }}",
                customer_id: $("#customer_id").val(),
                currency_id: $("#currency_id").val(),
                description: $("#description").val(),
                cortons: $("#cortons").val(),
                quantity: $("#quantity").val(),
                warehouse_id: 1,
                measure_type: $("#measure_type").val(),
                price: $("#price").val(),
                weight: $("#weight").val(),
                cbm: $("#cbm").val(),
                total_rent: $("#total_rent").val(),
                extra_rent: $("#extra_rent").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('container-items.store') }}',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '{{ __('pages.container_item_added') }}',
                        showConfirmButton: false,
                        timer: 1000
                    });

                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                },
                error: function(response) {
                    $("#save_item_btn").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;
                        let customer_idValidation = "";
                        if (typeof errors.customer_id !== 'undefined') {
                            customer_idValidation = '<li>' + errors.customer_id[0] + '</li>';
                        }

                        let currency_idValidation = "";
                        if (typeof errors.currency_id !== 'undefined') {
                            currency_idValidation = '<li>' + errors.currency_id[0] + '</li>';
                        }


                        let measure_typeValidation = "";
                        if (typeof errors.measure_type !== 'undefined') {
                            measure_typeValidation = '<li>' + errors.measure_type[0] + '</li>';
                        }

                        let priceValidation = "";
                        if (typeof errors.price !== 'undefined') {
                            priceValidation = '<li>' + errors.price[0] + '</li>';
                        }
                        let total_rentValidation = "";
                        if (typeof errors.total_rent !== 'undefined') {
                            total_rentValidation = '<li>' + errors.total_rent[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + customer_idValidation + currency_idValidation + measure_typeValidation +
                            priceValidation +
                            total_rentValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }


        function editItem(id) {
            $.ajax({
                url: "{{ url('view-item') }}" + "/" + id,
                type: "GET",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);

                    // Populate form fields
                    $('#addItemForm #update_id').val(response.id);
                    $('#addItemForm #customer_id').val(response.customer_id);
                    $('#addItemForm #description').val(response.description);
                    $('#addItemForm #cortons').val(response.cortons);
                    $('#addItemForm #quantity').val(response.quantity);
                    $('#addItemForm #measure_type').val(response.measure_type);
                    $('#addItemForm #measure_type1').val(response.measure_type);
                    $('#addItemForm #weight').val(response.weight);
                    $('#addItemForm #cbm').val(response.cbm);
                    $('#addItemForm #price').val(response.price);
                    $('#addItemForm #total_rent').val(response.total_rent);

                    // Update customer dropdown
                    $('#addItemForm #customer_id').html(`
                <option value="${response.customer_id}" selected>[${response.customer_code}] ${response.name}</option>
                <option value="" disabled>{{ __('pages.select_customer') }}</option>
                @foreach ($customers as $customer)
                    <option value="${'{{ $customer->id }}'}">[{{ $customer->customer_code }}] {{ $customer->name }}</option>
                @endforeach
            `);

                    // Update measure type dropdown
                    $('#addItemForm #measure_type1').html(`
                <option value="" disabled>{{ __('pages.select_measure_type') }}</option>
                <option value="kgs" ${response.measure_type === 'kgs' ? 'selected' : ''}>KGs</option>
                <option value="cbm" ${response.measure_type === 'cbm' ? 'selected' : ''}>CBM</option>
                <option value="auto">Auto</option>
            `);

                    // Update form action
                    let formAction = "{{ url('container-items') }}" + "/" + response.id;
                    $('#addItemForm').attr('action', formAction);
                    $('#itemTitle').html('{{ __('pages.update_item') }}');
                    $('#save_item_btn').html('{{ __('pages.update') }}');

                    // Focus the first form field
                    $('#addItemForm #description').focus();
                },
                error: function(response) {
                    console.log(response.responseJSON);
                }
            });
        }

        function updateItem() {
            $("#save_item_btn").prop('disabled', true);
            var data = {
                container_id: "{{ request()->route('id') }}",
                update_id: $("#update_id").val(),
                customer_id: $("#customer_id").val(),
                currency_id: $("#currency_id").val(),
                description: $("#description").val(),
                cortons: $("#cortons").val(),
                quantity: $("#quantity").val(),
                warehouse_id: 1,
                measure_type: $("#measure_type").val(),
                price: $("#price").val(),
                weight: $("#weight").val(),
                cbm: $("#cbm").val(),
                total_rent: $("#total_rent").val(),
                extra_rent: $("#extra_rent").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ url('update-container-items') }}',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '{{ __('pages.container_item_updated') }}',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Reload the location after 2 seconds (2000 milliseconds)
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    });

                },
                error: function(response) {
                    $("#save_item_btn").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;
                        let customer_idValidation = "";
                        if (typeof errors.customer_id !== 'undefined') {
                            customer_idValidation = '<li>' + errors.customer_id[0] + '</li>';
                        }
                        let currency_idValidation = "";
                        if (typeof errors.currency_id !== 'undefined') {
                            currency_idValidation = '<li>' + errors.currency_id[0] + '</li>';
                        }

                        let measure_typeValidation = "";
                        if (typeof errors.measure_type !== 'undefined') {
                            measure_typeValidation = '<li>' + errors.measure_type[0] + '</li>';
                        }

                        let priceValidation = "";
                        if (typeof errors.price !== 'undefined') {
                            priceValidation = '<li>' + errors.price[0] + '</li>';
                        }
                        let total_rentValidation = "";
                        if (typeof errors.total_rent !== 'undefined') {
                            total_rentValidation = '<li>' + errors.total_rent[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + customer_idValidation + currency_idValidation + measure_typeValidation +
                            priceValidation +
                            total_rentValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }

        function deleteItem(id) {
            Swal.fire({
                title: '{{ __('pages.are_you_sure') }}',
                text: '{{ __('pages.you_want_to_delete_this_item') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '{{ __('pages.yes') }}',
                cancelButtonText: '{{ __('pages.no') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ url('delete-item') }}" + "/" + id,
                        type: "delete",
                        success: function(response) {
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: '{{ __('pages.container_item_deleted') }}',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            reloadTable();
                        },
                        error: function(response) {
                            console.log(response.responseJSON);
                        }
                    });
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#searchInput').on('input', function() {
                var query = $(this).val();

                if (query.length >= 1) { // Minimum characters to trigger autocomplete
                    $.ajax({
                        url: '/autocomplete-search',
                        method: 'GET',
                        data: {
                            query: query
                        },
                        dataType: 'json',
                        success: function(response) {
                            var options = response.data;
                            showAutocompleteOptions(options);
                        }
                    });
                } else {
                    clearAutocompleteOptions();
                }
            });

            $(document).on('click', '#autocompleteDropdown li', function() {
                var selectedOption = $(this).data('code');
                $('#searchInput').val(selectedOption);
                clearAutocompleteOptions();
            });

            $('#moveButton').on('click', function(e) {
                e.preventDefault();
                var code = $('#searchInput').val();
                var container_id = "{{ request()->route('id') }}";
                var formData = {
                    code: code,
                    container_id: container_id
                };

                console.log(formData);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/move-item',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: '{{ __('pages.container_item_moved') }}',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $('#movefrom').modal('hide');
                        $("#searchInput").val("");
                        $("#moveButton").prop('disabled', false);
                        reloadTable();
                    },
                    error: function(response) {
                        $("#moveButton").prop('disabled', false);
                    }
                });
            });
        });

        function showAutocompleteOptions(options) {
            var dropdown = $('#autocompleteDropdown');
            dropdown.empty();

            if (options.length > 0) {
                $.each(options, function(index, option) {
                    var listItem = $('<li>');
                    var link = $('<a>').text(option.code + ' - Customer: ' + option.name + ' - Item: ' + option
                        .description);
                    listItem.data('code', option.code);
                    listItem.append(link);
                    dropdown.append(listItem);
                });
                dropdown.show();
            } else {
                dropdown.hide();
            }
        }

        function clearAutocompleteOptions() {
            var dropdown = $('#autocompleteDropdown');
            dropdown.empty();
            dropdown.hide();
        }

        function printList(id) {
            var query = $(this).val();
            $.ajax({
                url: '/print-container-items',
                method: 'GET',
                data: {
                    query: query
                },
                dataType: 'json',
                success: function(response) {
                    var options = response.data;
                    showAutocompleteOptions(options);
                }
            });
        }

        function printSummary() {
            var printContents = document.getElementById('summary').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
@endsection
