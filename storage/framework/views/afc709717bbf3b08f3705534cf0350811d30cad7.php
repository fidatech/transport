<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>

    <div class="body d-flex py-lg-1 py-md-2">
        <div class="container-xxl">
            <div class="row g-3 mb-3 row-deck">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body py-xl-4 py-3">
                            <span class="text-muted"><?php echo e(__('pages.warehouse_labourer_rent')); ?></span>
                            <div><span class="fs-6 fw-bold me-2" style="color:blue"><?php echo e(__('pages.paid')); ?>: <?php echo e($total_paid_amount); ?> ؋</span> <br>
                                <span class="fs-6 fw-bold me-2" style="color: red"><?php echo e(__('pages.due')); ?>: <?php echo e($total_rent_amount - $total_paid_amount); ?> ؋</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body py-xl-4 py-3 position-relative">
                            <span class="text-muted"><?php echo e(__('pages.exported_cortons')); ?></span>
                            <div><span class="fs-6 fw-bold me-2"><?php echo e($exported_cortons); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body py-xl-4 py-3">
                            <span class="text-muted"><?php echo e(__('pages.available_cortons')); ?></span>
                            <div><span class="fs-6 fw-bold me-2"><?php echo e($avalaible_cortons); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body py-xl-4 py-3">
                            <span class="text-muted"><?php echo e(__('pages.imported_cortons')); ?></span>
                            <div><span class="fs-6 fw-bold me-2"><?php echo e($imported_cortons); ?></span></div>
                        </div>
                    </div>
                </div>
            </div> <!--Row: End -->
        </div>
    </div>

    <div class="body d-flex py-lg-3 py-md-2">
        <div class="payment-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h5 class="h4 mb-0"><?php echo e(__('pages.customer_items_list')); ?></h5>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#Export"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.export_cortons')); ?></button>
                            <button type="button" class="btn btn-primary border lift mt-1" onclick="createItem()">
                                <i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_new_item')); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="body d-flex py-lg-1 py-md-2">
        <div class="container-xxl">
            <div class="body d-flex py-lg-1 py-md-2">
                <div class="container-xl">
                    <div class="col-12">
                        <div class="card border-info row">
                            <div class="card-body text-center p-5">
                                <label class="form-label"><?php echo e(__('pages.customer_code')); ?>: </label>
                                <input type="text" name="customer_code" class="form-control customer_code" id="customer_code" autofocus placeholder="<?php echo e(__('pages.type_customer_code_and_hit_enter')); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var input = document.getElementById("customer_code");
        input.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                window.location.replace("warehouse-payment/" + input.value );
            }
        });
    </script>

    <div class="body d-flex">
        <div class="container-xxl">
            <div class="row clearfix g-3">
                <?php if(auth()->user()->role == 'admin'): ?>
                    <div class="col-sm-12">
                        <div class="card border-dark mb-3">
                            <div class="card-body">
                                <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th><?php echo e(__('pages.customer_code')); ?></th>
                                        <th><?php echo e(__('pages.description')); ?></th>
                                        <th><?php echo e(__('pages.rent_amount')); ?></th>
                                        <th><?php echo e(__('pages.paid_amount')); ?></th>
                                        <th><?php echo e(__('pages.due_amount')); ?></th>
                                        <th><?php echo e(__('pages.payment_date')); ?></th>
                                        <th><?php echo e(__('pages.actions')); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $__currentLoopData = $rents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($item->customer_code); ?></td>
                                            <td><?php echo e($item->description); ?></td>
                                            <td><?php echo e($item->rent_amount); ?></td>
                                            <td><span style="color: blue"><?php echo e($item->paid_amount); ?></span></td>
                                            <td><?php echo e($item->rent_amount - $item->paid_amount); ?></td>
                                            <td><?php echo e($item->created_at->diffForHumans()); ?></td>
                                            <td>
                                                <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                    <button type="button" class="btn btn-outline-info mx-2" data-bs-toggle="modal" data-bs-target="#editRent<?php echo e($item->id); ?>"><i class="icofont-edit text-success"></i></button>
                                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteRent<?php echo e($item->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                                </div>
                                            </td>
                                        </tr>


                                        <!-- Edit payment-->
                                        <div class="modal fade" id="editRent<?php echo e($item->id); ?>" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="createprojectlLabel"> <?php echo e(__('pages.edit_rent_payment')); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="<?php echo e(route('labourer-rent.update', $item->id)); ?>" method="post">
                                                        <?php echo method_field('PUT'); ?>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="customer_code" value="<?php echo e($item->code_number); ?>" readonly>
                                                                        <label ><?php echo e(__('pages.customer_code')); ?></label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <textarea class="form-control" name="description" style="height: 100px"><?php echo e($item->description); ?></textarea>
                                                                        <label ><?php echo e(__('pages.description')); ?></label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" class="form-control" name="rent_amount" value="<?php echo e($item->rent_amount); ?>">
                                                                        <label ><?php echo e(__('pages.rent_amount')); ?></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" class="form-control" name="paid_amount" value="<?php echo e($item->paid_amount); ?>">
                                                                        <label ><?php echo e(__('pages.payment_amount')); ?></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                                                            <button type="submit" class="btn btn-primary"><?php echo e(__('pages.update')); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>


                                        <!--Delete Payment -->
                                        <div class="modal fade" id="deleteRent<?php echo e($item->id); ?>" tabindex="-1"  aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <form action="<?php echo e(route('labourer-rent.destroy', $item->id)); ?>" method="post">
                                                        <?php echo method_field('DELETE'); ?>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="modal-header">
                                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> <?php echo e(__('pages.delete_payment_permanently')); ?>?</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body justify-content-center flex-column d-flex">
                                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                            <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.you_can_only_delete_this_rent_payment_permanently')); ?></p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.cancel')); ?></button>
                                                            <button type="submit" class="btn btn-danger color-fff"><?php echo e(__('pages.delete')); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="col-lg-12 py-2">
                    <div class="card border-dark mb-3">
                        <div class="card-header pt-3 d-flex  bg-transparent">
                            <h6 class="mb-0 fw-bold"><?php echo e(__('pages.container_items_list')); ?></h6>
                        </div>
                        <div class="card-body">
                            <table id="LoadContainersTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                <tr>
                                    <th><?php echo e(__('pages.code')); ?></th>
                                    <th width="10%"><?php echo e(__('pages.customer_name')); ?></th>
                                    <th width="20%"><?php echo e(__('pages.description')); ?></th>
                                    <th><?php echo e(__('pages.cortons')); ?></th>
                                    <th><?php echo e(__('pages.quantity')); ?></th>
                                    <th><?php echo e(__('pages.cbm')); ?></th>
                                    <th width="8%"><?php echo e(__('pages.weight')); ?></th>
                                    <th><?php echo e(__('pages.price')); ?></th>
                                    <th><?php echo e(__('pages.total_rent')); ?></th>
                                    <th><?php echo e(__('pages.measure_type')); ?></th>
                                    <th><?php echo e(__('pages.actions')); ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($item->code); ?></td>
                                        <td><?php echo e($item->customer->name); ?></td>
                                        <td><?php echo e($item->description); ?></td>
                                        <td><?php echo e($item->corton); ?></td>
                                        <td><?php echo e($item->quantity); ?></td>
                                        <td><?php echo e($item->cbm); ?></td>
                                        <td><?php echo e($item->weight); ?></td>
                                        <td><?php echo e($item->price); ?></td>
                                        <td><?php echo e($item->total_rent); ?></td>
                                        <td><?php echo e($item->measure_type); ?></td>
                                        <td><div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-info mx-2" onclick="editItem(<?php echo e($item->id); ?>)">
                                                    <i class="icofont-edit text-success"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger" onclick="deleteItem(<?php echo e($item->id); ?>)">
                                                    <i class="icofont-ui-delete text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- Row End -->
        </div>
    </div>

    
    <div class="modal fade" id="addItem" tabindex="-555"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-top modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="containerLabel"> <?php echo e(__('pages.add_new_item')); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form>
                    <div class="modal-body">
                        <div id="error-div"></div>
                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="customer_id" class="form-label"><?php echo e(__('pages.customer_name')); ?> <span class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-control select2 form-select" required>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="customer_id" class="form-label"><?php echo e(__('pages.currency')); ?><span class="text-danger">*</span></label>
                                    <select name="currency_id" width="100%" id="currency_id" class="form-control form-select" required>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="description" class="form-label"><?php echo e(__('pages.description')); ?> <span class="text-danger">*</span></label>
                                    <textarea name="description" id="description" class="form-control" cols="30" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="cortons" class="form-label"><?php echo e(__('pages.cortons')); ?></label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" id="cortons" min="0" aria-describedby="inputGroupPrepend" required name="cortons" placeholder="0">
                                        <div class="invalid-feedback">
                                            <?php echo e(__('pages.error')); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="quantity" class="form-label"><?php echo e(__('pages.quantity')); ?></label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" id="quantity" required aria-describedby="inputGroupPrepend" name="quantity" placeholder="0">
                                        <div class="invalid-feedback">
                                            <?php echo e(__('pages.error')); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <input type="hidden" name="update_id" id="update_id">
                                    <label for="measure_type" class="form-label"><?php echo e(__('pages.measure_type')); ?> <span class="text-danger">*</span></label>
                                    <select name="measure_type" id="measure_type" class="form-control form-select" required>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="weight" class="form-label"><?php echo e(__('pages.weight')); ?> <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="weight" name="weight" placeholder="0" required>
                                </div>
                                <div class="col">
                                    <label for="weight" class="form-label"><?php echo e(__('pages.cbm')); ?> <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cbm" name="cbm" placeholder="0" required>
                                </div>

                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="price" class="form-label"><?php echo e(__('pages.uw_price')); ?> <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="price" name="price" placeholder="0" required>
                                </div>

                                <div class="col">
                                    <label for="total_rent" class="form-label"><?php echo e(__('pages.total_rent')); ?> <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="total_rent" name="total_rent" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                        <button type="submit" class="btn btn-primary" id="save_item_btn_item"><?php echo e(__('pages.create')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Report -->
    <div class="modal fade" id="Export" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> <?php echo e(__('pages.export_cortons')); ?> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?php echo e(route('labourer-rent.store')); ?>" method="post">
                    <?php echo method_field('POST'); ?>
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control customer_code" name="customer_code" required>
                                    <label ><?php echo e(__('pages.customer_code')); ?></label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="description" placeholder="<?php echo e(__('pages.leave_a_comment_here')); ?>" style="height: 100px" required></textarea>
                                    <label ><?php echo e(__('pages.description')); ?></label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="number" class="form-control" name="rent_amount" placeholder="<?php echo e(__('pages.warehouse_and_labourer_rent')); ?>" required>
                                    <label ><?php echo e(__('pages.rent_amount')); ?></label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="number" class="form-control" name="paid_amount" placeholder="<?php echo e(__('pages.payment_amount')); ?>" required>
                                    <label ><?php echo e(__('pages.payment_amount')); ?></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                        <button type="submit" class="btn btn-primary"><?php echo e(__('pages.proceed')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Report -->
    <div class="modal fade" id="Report" tabindex="-1"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> <?php echo e(__('pages.customer_report')); ?> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" placeholder="<?php echo e(__('pages.customer_code')); ?>">
                                <label ><?php echo e(__('pages.enter_customer_code')); ?></label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                    <button type="button" class="btn btn-primary"><?php echo e(__('pages.proceed')); ?></button>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js">
    </script>
    <script type="text/javascript">
        var route = "<?php echo e(url('autocompleteSearch')); ?>";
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
    <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>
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
        $(document).ready(function() {
            $('#LoadContainersTable')
                .addClass( '' )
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

        $("#save_item_btn_item").click(function(event) {
            event.preventDefault();
            if ($("#update_id").val() == null || $("#update_id").val() == "") {
                storeItem();
            } else {
                updateItem();
            }
        })

        function createItem() {
            $("#alert-div").html("");
            $("#error-div").html("");
            $("#update_id").val("");
            $("#addItem").find('#save_item_btn_item').prop("disabled", false);
            let customer = "<option value='' selected disabled><?php echo e(__('pages.select_customer')); ?></option>" +
                "<?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>"+
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>"+
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
            $("#customer_id").html("");
            $("#customer_id").append(customer).prop("disabled", false);

            let currency = "<option value='' selected disabled><?php echo e(__('pages.select_currency')); ?></option>" +
                "<?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>"+
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>"+
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
            $("#currency_id").html("");
            $("#currency_id").append(currency).prop("disabled", false);
            $("#description").val("").prop("disabled", false);

            $("#cortons").val("").prop("disabled", false);
            $("#quantity").val("").prop("disabled", false);
            $("#measure_type").html("").prop("disabled", false);
            let measure_type = "<option value='' selected disabled><?php echo e(__('pages.select_measure_type')); ?></option>" +
                "<option value='kgs'>KGs</option><option value='cbm'>CBM</option>";
            $("#measure_type").append(measure_type).prop("disabled", false);

            $("#price").val("").prop("disabled", false);
            $("#weight").val("").prop("disabled", false);
            $("#cbm").val("").prop("disabled", false);
            $("#total_rent").val("").prop("disabled", false);

            $("#addItem").modal('show');

        }
        function storeItem() {
            $("#save_item_btn_item").prop('disabled', true);
            let data = {
                container_id: "0",
                customer_id: $("#customer_id").val(),
                currency_id: $("#currency_id").val(),
                description: $("#description").val(),
                cortons: $("#cortons").val(),
                quantity: $("#quantity").val(),
                warehouse_id: 1,
                measure_type: $("#measure_type").val(),
                price: $("#price").val(),
                weight: $("#weight").val(),
                status: 'Warehouse',
                cbm: $("#cbm").val(),
                total_rent: $("#total_rent").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '<?php echo e(url('item_store')); ?>',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.container_item_added')); ?>',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    $("#customer_id").val("");
                    $("#description").val("");
                    $("#cortons").val("");
                    $("#quantity").val("");
                    $("#measure_type").html("");
                    $("#price").val("");
                    $("#weight").val("");
                    $("#cbm").val("");
                    $("#total_rent").val("");
//                  reloadTable();
                    $("#addItem").modal('hide');
                    $("#save_item_btn_item").prop('disabled', false);
                    location.reload();
                    },
                error: function(response) {
                    $("#save_item_btn_item").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;
                        let customer_idValidation = "";
                        if (typeof errors.customer_id !== 'undefined') {
                            customer_idValidation = '<li>' + errors.customer_id[0] + '</li>';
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
                            '<ul>' + customer_idValidation + measure_typeValidation + priceValidation + total_rentValidation +  '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }
        function editItem(id) {
            $.ajax({
                url: "<?php echo e(url('view-item')); ?>" + "/" + id,
                type: "GET",
                success: function(response) {
                    console.log(response);
                    let item_id = id;
                    let customer_id = response.customer_id;
                    let customer_name = response.name;
                    let currency_id = response.currency_id;
                    let currency_name = response.currency_name;
                    let description = response.description;
                    let cortons = response.cortons;
                    let quantity = response.quantity;
                    let measure_type = response.measure_type;
                    let weight = response.weight;
                    let cbm = response.cbm;
                    let price = response.price;
                    let total_rent = response.total_rent;

                    let label = "Edit Item";

                    let customer = "<option value='" + customer_id +"' selected>" + customer_name + "</option>" +
                        "<option value='' disabled><?php echo e(__('pages.select_customer')); ?></option>" +
                        "<?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>"+
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>"+
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
                    $("#customer_id").html("");
                    $("#addItem").find('#customer_id').append(customer).prop("disabled", false);

                    let currency = "<option value='" + currency_id +"' selected>" + currency_name + "</option>" +
                        "<option value='' disabled><?php echo e(__('pages.select_currency')); ?></option>" +
                        "<?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>"+
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>"+
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
                    $("#currency_id").html("");
                    $("#addItem").find('#currency_id').append(currency).prop("disabled", false);

                    let measure = "<option value='" + measure_type +"' selected>" + measure_type + "</option>" +
                        "<option value='' disabled><?php echo e(__('pages.select_measure_type')); ?></option>" +
                        "<option value='kgs'>KGs</option><option value='cbm'>CBM</option>";
                    $("#measure_type").html("");
                    $("#addItem").find('#measure_type').append(measure).prop("disabled", false);

                    $("#addItem").find('#containerLabel').html(label);

                    $("#addItem").find('#description').val(description).prop("disabled", false);
                    $("#addItem").find('#cortons').val(cortons).prop("disabled", false);
                    $("#addItem").find('#quantity').val(quantity).prop("disabled", false);
                    if(measure_type == 'kgs')
                    {
                        $("#addItem").find('#weight').val(weight).prop("disabled", false);
                        $("#addItem").find('#cbm').val(cbm).prop("disabled", true);
                    }else if(measure_type == 'cbm')
                    {
                        $("#addItem").find('#weight').val(weight).prop("disabled", true);
                        $("#addItem").find('#cbm').val(cbm).prop("disabled", false);
                    }
                    $("#addItem").find('#price').val(price).prop("disabled", false);
                    $("#addItem").find('#total_rent').val(total_rent).prop("disabled", false);
                    $("#addItem").find('#update_id').val(id);
                    $("#addItem").find('#save_item_btn').html('Update').prop("disabled", false);

                    $("#addItem").on("shown.bs.modal", function () {}).modal('show');
                },
                error: function(response) {
                    console.log(response.responseJSON)
                }
            });
        }

        function updateItem() {
            $("#save_item_btn").prop('disabled', true);
            var data = {
                container_id: "0",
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
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '<?php echo e(url('update-warehouse-items')); ?>',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.container_item_updated')); ?>',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    $("#customer_id").val("");
                    $("#update_id").val("");
                    $("#description").val("");
                    $("#cortons").val("");
                    $("#quantity").val("");
                    $("#measure_type").html("");
                    $("#price").val("");
                    $("#weight").val("");
                    $("#cbm").val("");
                    $("#total_rent").val("");
//                    reloadTable();

                    $("#addItem").modal('hide');
                    $("#save_item_btn").prop('disabled', false);
                    location.reload();
                    },
                error: function(response) {
                    $("#save_item_btn").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;
                        let customer_idValidation = "";
                        if (typeof errors.customer_id !== 'undefined') {
                            customer_idValidation = '<li>' + errors.customer_id[0] + '</li>';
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
                            '<ul>' + customer_idValidation + measure_typeValidation + priceValidation + total_rentValidation +  '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }

        function deleteItem(id) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "<?php echo e(url('delete-item')); ?>" + "/" + id,
                type: "delete",

                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: '<?php echo e(__('pages.container_item_deleted')); ?>',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    reloadTable();
                },
                error: function(response) {
                    console.log(response.responseJSON)
                }
            });
        }

        $("#price").change(function(event) {
            var type = $("#measure_type").val();
            var price = $("#price").val();
            var cbm = $("#cbm").val();
            var weight = $("#weight").val();
            if(type == 'kgs')
            {
                var total = parseFloat(weight) * parseFloat(price);
                if(!isNaN(total)){
                    $('#total_rent').val(total.toFixed(2));
                }
            }else if(type == 'cbm')
            {
                var total = parseFloat(cbm) * parseFloat(price);
                if(!isNaN(total)){
                    $('#total_rent').val(total.toFixed(2));
                }
            }
        })

    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/warehouse.blade.php ENDPATH**/ ?>