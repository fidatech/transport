<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="payment-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0"><?php echo e(__('pages.payments')); ?></h3>
                        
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
                        <h6 class="mb-0 fw-bold" id="itemTitle"><?php echo app('translator')->get('pages.add_payment'); ?></h6>
                    </div>

                    <div class="card-body">
                        <form method="post" id="addItemForm">
                            <?php echo method_field('POST'); ?>
                            <?php echo csrf_field(); ?>
                            <div class="row">
                                <input type="hidden" name="update_id" id="update_id">

                                <div class="col-2">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="exampleFormControlInput977"
                                        class="form-label"><?php echo app('translator')->get('pages.payment_date'); ?></label>
                                    <input type="date" class="form-control" id="date" name="date"
                                        value="<?php echo e(date('Y-m-d')); ?>" required>
                                </div>
                                <div class="col-3">
                                    <label for="exampleFormControlInput977" class="form-label"><?php echo app('translator')->get('pages.customer'); ?></label>
                                    <select name="customer_id" id="customer_id" class="form-select"
                                        data-placeholder="<?php echo app('translator')->get('pages.please_select'); ?>" required>
                                        <option label="<?php echo app('translator')->get('pages.please_select'); ?>"></option>
                                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>">[<?php echo e($item->customer_code); ?>]
                                                <?php echo e($item->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col-3">
                                    <label for="exampleFormControlInput977"
                                        class="form-label"><?php echo app('translator')->get('pages.description'); ?></label>
                                    <textarea class="form-control" rows="1" id="description" name="description"
                                        placeholder="<?php echo app('translator')->get('pages.type_payment_description'); ?>" required></textarea>
                                </div>

                                <div class="col-2">
                                    <label for="datepickerdedone" class="form-label"><?php echo app('translator')->get('pages.amount'); ?></label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" min="0" id="amount"
                                            name="amount" placeholder="<?php echo app('translator')->get('pages.type_amount'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <label for="datepickerdedone" class="form-label"><?php echo app('translator')->get('pages.currency'); ?></label>
                                    <select name="currency_id" class="form-control form-select" id="currency_id" required>
                                        <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div class="col">
                                    <button type="submit" class="btn btn-success" style="margin-top: 31px;"
                                        id="save_item_btn"><i class="icofont-plus-circle fs-6"></i> <?php echo app('translator')->get('pages.add'); ?></button>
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
                            <h6 class="mb-0 fw-bold" id="itemTitle"><?php echo e(__('pages.payments')); ?></h6>
                        </div>
                        <div class="card-body">
                            <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(__('pages.payment_date')); ?></th>
                                        <th><?php echo e(__('pages.customer_name')); ?></th>
                                        <th><?php echo e(__('pages.description')); ?></th>
                                        <th><?php echo e(__('pages.amount')); ?></th>
                                        <th><?php echo e(__('pages.actions')); ?></th>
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
                <form action="<?php echo e(route('payments.store')); ?>" method="post" id="form1">
                    <?php echo method_field('POST'); ?>
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <input type="hidden" name="update_id" id="update_id">
                            <label for="exampleFormControlInput977" class="form-label">Payment Date</label>
                            <input type="date" class="form-control" id="date" name="date"
                                value="<?php echo e(date('Y-m-d')); ?>" required>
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

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>

    <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>
    <script>
        $(function() {
            var table = $('#myProjectTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "<?php echo e(route('payments.index')); ?>",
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
                url: '<?php echo e(route('payments.store')); ?>',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.payment_added')); ?>',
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
                url: "<?php echo e(url('viewPayment')); ?>" + "/" + id,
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
                        <option value="" disabled><?php echo e(__('pages.select_customer')); ?></option>
                        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="${'<?php echo e($customer->id); ?>'}">[<?php echo e($customer->customer_code); ?>] <?php echo e($customer->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    `);

                    // Update form action
                    let formAction = "<?php echo e(url('payments')); ?>" + "/" + response.id;
                    $('#addItemForm').attr('action', formAction);
                    $('#itemTitle').html('<?php echo e(__('pages.edit_payment')); ?>');
                    $('#save_item_btn').html('<?php echo e(__('pages.update')); ?>');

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
                url: '<?php echo e(route('payments.store')); ?>',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.payment_updated')); ?>',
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
                title: '<?php echo e(__('pages.delete_payment')); ?>',
                text: "<?php echo e(__('pages.you_want_be_able_to_revert_this_payment')); ?>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '<?php echo e(__('pages.delete_it')); ?>'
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
                                title: '<?php echo e(__('pages.payment_deleted')); ?>',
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/payments.blade.php ENDPATH**/ ?>