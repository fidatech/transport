<?php $__env->startSection('body'); ?>

<!-- Body: Body -->
<div class="body d-flex p-0 p-md-2 p-xl-5">
    <div class="container-xxl">
        <div class="row g-0 align-items-center border border-secondary rounded-3 mt-2 mt-md-0">
            <div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center auth-h100 bg-secondary py-2 py-md-0">
                <img src="<?php echo e(asset('assets/images/not_found.svg')); ?>" class="img-fluid" alt="#"/>
            </div>
            <div class="col-lg-6 d-flex justify-content-center align-items-center auth-h100 flex-column">
                <div class="card" style="max-width: 30rem;">
                    <div class="card-body p-4">
                        <h1 class="display-1"><?php echo e(__('pages.oh_no')); ?></h1>
                        <span class="text-muted"><?php echo e(__('pages.customer_code_not_found')); ?></span>
                        <a href="<?php echo e(url('warehouse')); ?>" title="#" class="btn btn-primary text-uppercase py-2 fs-5 mt-3 d-block"><?php echo e(__('pages.try_again')); ?></a>
                    </div>
                </div>
            </div>
        </div> <!-- End Row -->
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/warehouse-error.blade.php ENDPATH**/ ?>