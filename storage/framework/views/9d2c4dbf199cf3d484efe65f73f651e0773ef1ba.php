<div class="btn-group">
    <button type="button" class="btn <?php echo e($container->status == 'Arrived' ? 'btn-primary' : ($container->status == 'Sealed' ? 'btn-secondary' : 'btn-warning')); ?> dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <?php echo e($container->status); ?>

    </button>
    <ul class="dropdown-menu">
        <li>
            <form action="<?php echo e(route('containers.update-status', ['container' => $container->id, 'status' => 'Sealed'])); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-item <?php echo e($container->status == 'Sealed' ? 'disabled' : ''); ?>">Sealed</button>
            </form>
        </li>
        <li>
            <form action="<?php echo e(route('containers.update-status', ['container' => $container->id, 'status' => 'Arrived'])); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-item <?php echo e($container->status == 'Arrived' ? 'disabled' : ''); ?>">Arrived</button>
            </form>
        </li>
        <li>
            <form action="<?php echo e(route('containers.update-status', ['container' => $container->id, 'status' => 'Loading'])); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="dropdown-item <?php echo e($container->status == 'Loading' ? 'disabled' : ''); ?>">Loading</button>
            </form>
        </li>
    </ul>
</div>
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/containers/update-status-form.blade.php ENDPATH**/ ?>