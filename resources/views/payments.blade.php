@extends('layouts.base')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
@stop
@section('body')
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="payment-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0">{{ __('pages.payments') }}</h3>
                        {{-- <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <button type="button" class="btn btn-primary border lift mt-1" onclick="createPayment()"><i
                                    class="icofont-plus-circle me-2 fs-6"></i>Add Payment</button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="body d-flex">
        <div class="row">
            <div class="col-xl-12 col-md-12 col-sm-12 pb-3">
                <div class="card border-primary" id="summary">
                    <div class="card-header pt-2 d-flex">
                        <h6 class="mb-0 fw-bold" id="itemTitle">@lang('pages.add_payment')</h6>
                    </div>

                    <div class="card-body">
                        <form method="post" id="addItemForm">
                            @method('POST')
                            @csrf
                            <div class="row">
                                <input type="hidden" name="update_id" id="update_id">

                                <div class="col-2">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="exampleFormControlInput977"
                                        class="form-label">@lang('pages.payment_date')</label>
                                    <input type="date" class="form-control" id="date" name="date"
                                        value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-3">
                                    <label for="exampleFormControlInput977" class="form-label">@lang('pages.customer')</label>
                                    <select name="customer_id" id="customer_id" class="form-select"
                                        data-placeholder="@lang('pages.please_select')" required>
                                        <option label="@lang('pages.please_select')"></option>
                                        @foreach ($customers as $item)
                                            <option value="{{ $item->id }}">[{{ $item->customer_code }}]
                                                {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-3">
                                    <label for="exampleFormControlInput977"
                                        class="form-label">@lang('pages.description')</label>
                                    <textarea class="form-control" rows="1" id="description" name="description"
                                        placeholder="@lang('pages.type_payment_description')" required></textarea>
                                </div>

                                <div class="col-2">
                                    <label for="datepickerdedone" class="form-label">@lang('pages.amount')</label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" min="0" id="amount"
                                            name="amount" placeholder="@lang('pages.type_amount')" required>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <label for="datepickerdedone" class="form-label">@lang('pages.currency')</label>
                                    <select name="currency_id" class="form-control form-select" id="currency_id" required>
                                        @foreach ($currencies as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <button type="submit" class="btn btn-success" style="margin-top: 31px;"
                                        id="save_item_btn"><i class="icofont-plus-circle fs-6"></i> @lang('pages.add')</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="payment-xxl">
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-header pt-2 d-flex">
                            <h6 class="mb-0 fw-bold" id="itemTitle">{{ __('pages.payments') }}</h6>
                        </div>
                        <div class="card-body">
                            <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('pages.payment_date') }}</th>
                                        <th>{{ __('pages.customer_name') }}</th>
                                        <th>{{ __('pages.description') }}</th>
                                        <th>{{ __('pages.amount') }}</th>
                                        <th>{{ __('pages.actions') }}</th>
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


    <!-- Add Payment -->
    <div class="modal fade" id="addPayment" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add New Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('payments.store') }}" method="post" id="form1">
                    @method('POST')
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <input type="hidden" name="update_id" id="update_id">
                            <label for="exampleFormControlInput977" class="form-label">Payment Date</label>
                            <input type="date" class="form-control" id="date" name="date"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput977" class="form-label">Customer</label>
                            <select name="customer_id" class="form-control select2 form-select" id="customer_id"
                                required>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="exampleFormControlInput977" class="form-label">Description</label>
                            <textarea class="form-control" rows="3" id="description" name="description"
                                placeholder="Type payment description here" required></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="datepickerdedone" class="form-label">Amount</label>
                                <div class="input-group has-validation">
                                    <input type="number" class="form-control" min="0" id="amount"
                                        name="amount" placeholder="Type Amount" required>
                                </div>
                            </div>
                            <div class="col">
                                <label for="datepickerdedone" class="form-label">Currency</label>
                                <select name="currency_id" class="form-control form-select" id="currency_id" required>

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="save-payment-btn">Save Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('script')

    <script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
    <script>
        $(function() {
            var table = $('#myProjectTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('payments.index') }}",
                columns: [{
                        data: 'number',
                        name: 'number'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'customer_name',
                        name: 'customer_name'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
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
            $('#myProjectTable').DataTable().ajax.reload();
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


        function storeItem() {
            $("#save_item_btn").prop('disabled', true);
            let data = {
                customer_id: $("#customer_id").val(),
                currency_id: $("#currency_id").val(),
                description: $("#description").val(),
                date: $("#date").val(),
                amount: $("#amount").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('payments.store') }}',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '{{ __('pages.payment_added') }}',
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


                        let dateValidation = "";
                        if (typeof errors.date !== 'undefined') {
                            dateValidation = '<li>' + errors.date[0] + '</li>';
                        }

                        let amountValidation = "";
                        if (typeof errors.amount !== 'undefined') {
                            amountValidation = '<li>' + errors.amount[0] + '</li>';
                        }
                        let descriptionValidation = "";
                        if (typeof errors.description !== 'undefined') {
                            descriptionValidation = '<li>' + errors.description[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + customer_idValidation + currency_idValidation + dateValidation +
                            amountValidation +
                            descriptionValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }


        function editPayment(id) {
            $.ajax({
                url: "{{ url('viewPayment') }}" + "/" + id,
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
                    $('#addItemForm #amount').val(response.amount);
                    $('#addItemForm #date').val(response.date);

                    // Update customer dropdown
                    $('#addItemForm #customer_id').html(`
                        <option value="${response.customer_id}" selected>[${response.customer.customer_code}] ${response.customer.customer_name}</option>
                        <option value="" disabled>{{ __('pages.select_customer') }}</option>
                        @foreach ($customers as $customer)
                            <option value="${'{{ $customer->id }}'}">[{{ $customer->customer_code }}] {{ $customer->name }}</option>
                        @endforeach
                    `);

                    // Update form action
                    let formAction = "{{ url('payments') }}" + "/" + response.id;
                    $('#addItemForm').attr('action', formAction);
                    $('#itemTitle').html('{{ __('pages.edit_payment') }}');
                    $('#save_item_btn').html('{{ __('pages.update') }}');

                    // Focus the first form field
                    $('#addItemForm #amount').focus();
                },
                error: function(response) {
                    console.log(response.responseJSON);
                }
            });
        }

        function updateItem() {
            $("#save_item_btn").prop('disabled', true);
            var data = {
                update_id: $("#update_id").val(),
                customer_id: $("#customer_id").val(),
                currency_id: $("#currency_id").val(),
                description: $("#description").val(),
                date: $("#date").val(),
                amount: $("#amount").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ route('payments.store') }}',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '{{ __('pages.payment_updated') }}',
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

                        let dateValidation = "";
                        if (typeof errors.date !== 'undefined') {
                            dateValidation = '<li>' + errors.date[0] + '</li>';
                        }

                        let amountValidation = "";
                        if (typeof errors.amount !== 'undefined') {
                            amountValidation = '<li>' + errors.amount[0] + '</li>';
                        }
                        let descriptionValidation = "";
                        if (typeof errors.description !== 'undefined') {
                            descriptionValidation = '<li>' + errors.description[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + customer_idValidation + currency_idValidation + dateValidation +
                            amountValidation +
                            descriptionValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }

        $(document).ready(function() {
            // Attach the click event listener to the delete payment buttons
            $('.delete-payment').click(function(event) {
                const paymentId = $(this).data('paymentId');
                deletePayment(paymentId);
            });
        });

        function deletePayment(paymentId) {
            Swal.fire({
                title: '{{ __('pages.delete_payment') }}',
                text: "{{ __('pages.you_want_be_able_to_revert_this_payment') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('pages.delete_it') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Make the AJAX request to delete the payment
                    $.ajax({
                        url: '/deletePayment/' + paymentId,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: '{{ __('pages.payment_deleted') }}',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            reloadTable();
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                        }
                    });
                }
            });
        }
    </script>
@endsection
