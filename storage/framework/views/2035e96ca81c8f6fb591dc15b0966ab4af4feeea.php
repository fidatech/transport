<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>

<div class="body d-flex py-lg-3 py-md-2">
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
                        <a href="<?php echo e(url('warehouse')); ?>" class="btn btn-info border lift mt-1"><i class="icofont-arrow-left me-2 fs-6"></i><?php echo e(__('pages.go_back')); ?></a>
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#Export"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_payment')); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Report -->
<div class="modal fade" id="Export" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> <?php echo e(__('pages.export_cortons')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('labourer-rent.store')); ?>" method="post">
                <?php echo method_field('POST'); ?>
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="customer_code" value="<?php echo e($customer->customer_code); ?>" readonly>
                                <label ><?php echo e(__('pages.customer_code')); ?></label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" name="description" placeholder="<?php echo e(__('pages.leave_a_comment_here')); ?>" style="height: 100px"></textarea>
                                <label ><?php echo e(__('pages.description')); ?></label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" class="form-control" name="rent_amount" placeholder="<?php echo e(__('pages.warehouse_and_labourer_rent')); ?>">
                                <label ><?php echo e(__('pages.rent_amount')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" class="form-control" name="paid_amount" placeholder="<?php echo e(__('pages.payment_amount')); ?>">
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


<div class="body d-flex">
    <div class="container-xxl">
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('pages.container_code')); ?></th>
                                    <th><?php echo e(__('pages.description')); ?></th>
                                    <th><?php echo e(__('pages.cortons')); ?></th>
                                    <th><?php echo e(__('pages.cbm')); ?></th>
                                    <th><?php echo e(__('pages.weight')); ?></th>
                                    <th><?php echo e(__('pages.rent')); ?></th>
                                    <th><?php echo e(__('pages.export')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <?php echo e($item->container_number); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->description); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->cortons); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->cubic_meters); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->weight); ?>

                                    </td>
                                    <td>
                                        <?php echo e($item->total_rent); ?>

                                    </td>
                                    <td>
                                        <?php if($item->unloaded == 'NO'): ?>
                                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#approveItem<?php echo e($item->id); ?>"><i class="icofont-tick-mark text-success"></i></button>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <div class="modal fade" id="approveItem<?php echo e($item->id); ?>" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteItemLabel"><?php echo e(__('pages.export_item')); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.export_item_confirm')); ?></p>
                                        </div>
                                        <form action="<?php echo e(route('warehouse.edit', $item->c_id)); ?>" method="post">
                                        <?php echo method_field('HEAD'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-footer d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                                            <button type="submit" class="btn btn-info color-fff"><?php echo e(__('pages.update')); ?></button>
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
        </div><!-- Row End -->
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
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
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/warehouse-payment.blade.php ENDPATH**/ ?>