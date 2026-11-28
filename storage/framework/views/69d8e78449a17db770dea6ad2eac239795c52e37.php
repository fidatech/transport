<?php $__env->startSection('body'); ?>
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                    <h3 class="h4 py-3 mb-0"><?php echo e(__('pages.routes')); ?></h3>
                    <?php if($routes != null): ?>
                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                        <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addroute"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_route')); ?></button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">
                    <div class="tab-pane fade show active" id="All-list">
                        <div class="row g-3 gy-5 py-3 row-deck">

                            <?php $__empty_1 = true; $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-airplane-alt"></i>
                                                </div>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($route->route_from); ?>  <i class="icofont-arrow-right"></i>  <?php echo e($route->route_to); ?></h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editroute<?php echo e($route->id); ?>"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteroute<?php echo e($route->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Route-->
                            <div class="modal fade" id="editroute<?php echo e($route->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="editrouteLabel"> <?php echo e(__('pages.edit_route')); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('routes.update', $route->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label"><?php echo e(__('pages.route_from')); ?></label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="route_from" value="<?php echo e($route->route_from); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label"><?php echo e(__('pages.route_to')); ?></label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="route_to" value="<?php echo e($route->route_to); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                                            <button type="submit" class="btn btn-primary"><?php echo e(__('pages.update')); ?></button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>

                            <!-- Modal  Delete Route-->
                            <div class="modal fade" id="deleteroute<?php echo e($route->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deleterouteLabel"> <?php echo e(__('pages.delete_route')); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.delete_route_confirm')); ?></p>
                                    </div>
                                    <form action="<?php echo e(route('routes.destroy', $route->id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-footer d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                                            <button type="submit" class="btn btn-danger color-fff"><?php echo e(__('pages.delete')); ?></button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="body d-flex py-lg-3 py-md-2">
                                <div class="container-xxl">
                                    <div class="col-12">
                                        <div class="card mb-3">
                                            <div class="card-body text-center p-5">
                                                <img src="<?php echo e(asset('assets/images/no-data.svg')); ?>" class="img-fluid mx-size" alt="No Data">
                                                <div class="mt-4 mb-2">
                                                    <span class="text-muted"><?php echo e(__('pages.no_routes')); ?></span>
                                                </div>
                                                <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addroute"><i class="icofont-plus-circle me-2 fs-6"></i>Add Route</button>
                                                <a href="<?php echo e(url('/')); ?>" class="btn btn-secondary border lift mt-1"><?php echo e(__('pages.go_back')); ?></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Add Route-->
<div class="modal fade" id="addroute" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addroutelLabel"><?php echo e(__('pages.add_new_route')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(url('storeRoute')); ?>" method="post">
                <?php echo method_field('POST'); ?>
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="route_from" class="form-label"><?php echo e(__('pages.route_from')); ?></label>
                        <input type="text" class="form-control" id="route_from" name="route_from" placeholder="<?php echo e(__('pages.enter_route_from')); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="route_to" class="form-label"><?php echo e(__('pages.route_to')); ?></label>
                        <input type="text" class="form-control" id="route_to" name="route_to" placeholder="<?php echo e(__('pages.enter_route_to')); ?>" required>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                    <button type="submit" class="btn btn-primary"><?php echo e(__('pages.create')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/routes.blade.php ENDPATH**/ ?>