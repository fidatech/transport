    
    <?php $__env->startSection('styles'); ?>
        <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('body'); ?>
        <div class="body d-flex py-lg-3 py-md-2">
            <div class="container-xxl">
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div
                            class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h3 class="h4 mb-0"><?php echo e(__('pages.customers_list')); ?></h3>
                            <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                                <button class="btn btn-dark btn-set-task w-sm-100" onclick="createCustomer()">
                                    <i class="icofont-plus-circle me-2 fs-6"></i> <?php echo e(__('pages.add_customer')); ?>

                                </button>
                            </div>
                        </div>
                    </div>
                </div> <!-- Row end  -->
                <div class="row clearfix g-3">
                    <div class="col-sm-12">
                        <div class="card border-dark mb-3">
                            <div class="card-body">
                                <table id="customersTable" class="table table-hover align-middle mb-0" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th><?php echo e(__('pages.customer_code')); ?></th>
                                            <th><?php echo e(__('pages.customer_name')); ?></th>
                                            <th><?php echo e(__('pages.whatsapp')); ?></th>
                                            <th><?php echo e(__('pages.address')); ?></th>
                                            <th style="width: 20%"><?php echo e(__('pages.actions')); ?></th>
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

        <div class="modal fade" id="addCustomer" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-top modal-l modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="customerLabel"> <?php echo e(__('pages.add_customer')); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST">
                        <?php echo method_field('POST'); ?>
                        <?php echo csrf_field(); ?>
                        <div class="modal-body">
                            <div id="error-div"></div>
                            <div class="row g-3 mb-1">
                                <div class="col-md-12">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="name" class="form-label"><?php echo e(__('pages.customer_name')); ?> <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="<?php echo e(__('pages.type_customer_name')); ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="customer_code" class="form-label"><?php echo e(__('pages.customer_code')); ?></label>
                                    <input type="text" class="form-control" id="customer_code" name="customer_code"
                                        placeholder="<?php echo e(__('pages.type_customer_code')); ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="whatsapp" class="form-label"><?php echo e(__('pages.whatsapp')); ?> <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text" id="inputGroupPrepend"><i
                                                class="icofont-whatsapp fs-5"></i></span>
                                        <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                            aria-describedby="inputGroupPrepend" placeholder="93700123456" required>
                                        <div class="invalid-feedback">
                                            <?php echo e(__('pages.error')); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="address" class="form-label"><?php echo e(__('pages.address')); ?></label>
                                    <input type="text" class="form-control" id="address" name="address"
                                        placeholder="<?php echo e(__('pages.type_customer_address')); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                            <button type="submit" class="btn btn-primary" id="save-customer-btn"><?php echo e(__('pages.create')); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php $__env->stopSection(); ?>
    <?php $__env->startSection('script'); ?>
        <script type="text/javascript">
            $(document).ready(function() {
                var table = $('#customersTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "<?php echo e(route('customers.index')); ?>",
                    columns: [{
                            data: null,
                            name: 'row_number',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                // Calculate the auto-increment number based on the page index and row index
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'customer_code',
                            name: 'customer_code'
                        },
                        {
                            data: 'customer_name',
                            name: 'customer_name'
                        },

                        {
                            data: 'whatsapp',
                            name: 'whatsapp'
                        },

                        {
                            data: 'address',
                            name: 'address'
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
            /*
                check if form submitted is for creating or updating
            */
            $("#save-customer-btn").click(function(event) {
                event.preventDefault();
                if ($("#update_id").val() == null || $("#update_id").val() == "") {
                    storeCustomer();
                } else {
                    updateCustomer();
                }
            })
            /*
                show modal for creating a record and
                empty the values of form and remove existing alerts
            */
            function createCustomer() {
                $("#alert-div").html("");
                $("#error-div").html("");
                $("#update_id").val("");
                $("#addCustomer").find('#save-customer-btn').prop("disabled", false);
                $("#name").val("").prop("disabled", false);
                $("#email").val("").prop("disabled", false);
                $("#whatsapp").val("").prop("disabled", false);
                $("#customer_code").val("").prop("disabled", false);

                $("#addCustomer").modal('show');
            }

            function storeCustomer() {
                $("#save-customer-btn").prop('disabled', true);
                let data = {
                    name: $("#name").val(),
                    whatsapp: $("#whatsapp").val(),
                    customer_code: $("#customer_code").val(),
                    address: $("#address").val(),
                };
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '<?php echo e(route('customers.store')); ?>',
                    type: "POST",
                    data: data,
                    success: function(response) {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: '<?php echo e(__('pages.customer_added')); ?>',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $("#name").val("");
                        $("#whatsapp").val("");
                        $("#customer_code").val("");
                        $("#address").val("");
                        reloadTable();
                        $("#addCustomer").modal('hide');
                        $("#save-customer-btn").prop('disabled', false);
                    },
                    error: function(response) {
                        $("#save-customer-btn").prop('disabled', false);
                        if (typeof response.responseJSON.errors !== 'undefined') {
                            let errors = response.responseJSON.errors;
                            let errorMessages = '';

                            if (typeof errors.name !== 'undefined') {
                                errorMessages += '<li>' + errors.name[0] + '</li>';
                            }

                            if (typeof errors.whatsapp !== 'undefined') {
                                errorMessages += '<li>' + errors.whatsapp[0] + '</li>';
                            }

                            if (typeof errors.customer_code !== 'undefined') {
                                errorMessages += '<li>' + errors.customer_code[0] + '</li>';
                            }

                            // Display the confirmation dialog with error messages
                            if (errorMessages !== '') {
                                $("#addCustomer").modal('hide');
                                Swal.fire({
                                    position: 'right',
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: '<ul>' + errorMessages + '</ul>',
                                    showConfirmButton: true,
                                    confirmButtonText: 'OK'
                                });
                            }
                        }
                    }
                });
            }

            /*
                get and display the record info on modal
            */
            function showCustomer(id) {
                $.ajax({
                    url: 'viewcustomer/' + id,
                    type: "GET",
                    success: function(response) {
                        let customer = response.name;
                        let email = response.email;
                        let whatsapp = response.whatsapp;
                        let customer_code = response.customer_code;
                        let address = response.address;

                        let option = "<option value='" + category_id + "' selected>" + category_name + "</option>";
                        $("#addCustomer").find('#customerLabel').html(customer);

                        $("#addCustomer").find('#name').val(customer).prop("disabled", true);
                        $("#addCustomer").find('#whatsapp').val(whatsapp).prop("disabled", true);
                        $("#addCustomer").find('#customer_code').val(customer_code).prop("disabled", true);
                        $("#addCustomer").find('#address').val(address).prop("disabled", true);
                        $("#addCustomer").find('#save-customer-btn').prop("disabled", true);

                        $("#addCustomer").on("shown.bs.modal", function() {}).modal('show');
                    },
                    error: function(response) {
                        console.log(response.responseJSON)
                    }
                });
            }

            /*
                edit record function
                it will get the existing value and show the project form
            */
            function editCustomer(id) {
                $.ajax({
                    url: 'viewcustomer/' + id,
                    type: "GET",
                    success: function(response) {
                        let user_id = response.user_id;
                        let customer = response.name;
                        let whatsapp = response.whatsapp;
                        let customer_code = response.customer_code;
                        let address = response.address;
                        let customer_id = response.id;
                        $("#alert-div").html("");
                        $("#error-div").html("");
                        $("#addCustomer").find("#update_id").val(customer_id);
                        $("#addCustomer").find("#user_id").val(user_id);
                        $("#addCustomer").find('#customerLabel').html(customer);
                        $("#addCustomer").find('#name').val(customer).prop("disabled", false);
                        $("#addCustomer").find('#whatsapp').val(whatsapp).prop("disabled", false);
                        $("#addCustomer").find('#customer_code').val(customer_code).prop("disabled", false);
                        $("#addCustomer").find('#address').val(address).prop("disabled", false);
                        $("#addCustomer").find('#save-customer-btn').html('Update').prop("disabled", false);

                        $("#addCustomer").on("shown.bs.modal", function() {}).modal('show');
                    },
                    error: function(response) {
                        console.log(response.responseJSON)
                    }
                });
            }

            /*
                sumbit the form and will update a record
            */
            function updateCustomer() {
                let id = $("#update_id").val();

                $("#save-customer-btn").prop('disabled', true);
                let data = {
                    user_id: $("#user_id").val(),
                    update_id: $("#update_id").val(),
                    name: $("#name").val(),
                    whatsapp: $("#whatsapp").val(),
                    customer_code: $("#customer_code").val(),
                    address: $("#address").val(),
                };
                console.log(data);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "update-customer",
                    type: "post",
                    data: data,
                    success: function(response) {
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: '<?php echo e(__('pages.customer_updated')); ?>',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        $("#name").val("");
                        $("#user_id").val("");
                        $("#update_id").val("");
                        $("#whatsapp").val("");
                        $("#customer_code").val("");
                        $("#address").val("");
                        reloadTable();
                        $("#addCustomer").modal('hide');
                        $("#save-customer-btn").prop('disabled', false);
                    },
                    error: function(response) {
                        console.log(response.responseJSON);
                        $("#save-customer-btn").prop('disabled', false);
                        if (typeof response.responseJSON.errors !== 'undefined') {
                            let errors = response.responseJSON.errors;

                            let nameValidation = "";
                            if (typeof errors.name !== 'undefined') {
                                nameValidation = '<li>' + errors.name[0] + '</li>';
                            }

                            let whatsappValidation = "";
                            if (typeof errors.whatsapp !== 'undefined') {
                                whatsappValidation = '<li>' + errors.whatsapp[0] + '</li>';
                            }

                        }
                    }
                });
            }



            /*
                delete record function
            */
            function deleteCustomer(id) {
                Swal.fire({
                    title: '<?php echo e(__('pages.are_you_sure')); ?>',
                    text: '<?php echo e(__('pages.delete_customer_message')); ?>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '<?php echo e(__('pages.yes')); ?>',
                    cancelButtonText: '<?php echo e(__('pages.no')); ?>'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: 'deleteCustomer/' + id,
                            type: "get",
                            success: function(response) {
                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: '<?php echo e(__('pages.customer_deleted')); ?>',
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
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            function printCustomerReport(code_number) {
                $.ajax({
                    url: 'printCustomerReport/' + code_number,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        if (res === 'null') {
                            Swal.fire({
                                position: 'center',
                                icon: 'error',
                                title: '<?php echo e(__('pages.no_data_found')); ?>',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        } else {
                            const data = res;
                            const link = document.createElement('a');
                            link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                            link.setAttribute('href', '/' + 'customer/' + data);
                            link.setAttribute('download', data);
                            link.click();
                        }
                    }
                });
            }

            function viewCustomer(customer) {
                $.ajax({
                    url: '/viewcustomer/' + customer,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        createRows(response);
                    }
                });
            }
        </script>

        <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/customers.blade.php ENDPATH**/ ?>