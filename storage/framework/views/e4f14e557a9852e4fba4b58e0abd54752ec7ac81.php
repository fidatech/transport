<div class="btn-group">
    <button type="button" class="btn <?php echo e($container->payment_status == 'paid' ? 'btn-primary' : ($container->payment_status == 'unpaid' ? 'btn-danger text-white' : '')); ?> dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <?php echo e(strtoupper($container->payment_status)); ?>

    </button>
    <ul class="dropdown-menu">
        <li>
            <form action="<?php echo e(route('containers.update-payment-status', ['container' => $container->id, 'payment_status' => 'paid'])); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-item <?php echo e($container->payment_status == 'paid' ? 'disabled' : ''); ?>">PAID</button>
            </form>
        </li>
        <li>
            <form action="<?php echo e(route('containers.update-payment-status', ['container' => $container->id, 'payment_status' => 'unpaid'])); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-item <?php echo e($container->payment_status == 'unpaid' ? 'disabled' : ''); ?>">UNPAID</button>
            </form>
        </li>
    </ul>
</div>
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/containers/update-payment-status.blade.php ENDPATH**/ ?>