<?php $__env->startSection('body'); ?>
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                    <h3 class="h4 py-3 mb-0">Master Configuration</h3>
                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                        <ul class="nav nav-tabs tab-body-header rounded ms-0 ms-md-3 prtab-set w-sm-100" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#Currency" role="tab">Currency</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#Ports" role="tab">Ports</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#Warehouses" role="tab">Warehouses</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#Expense" role="tab">Expense Categories</a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#Agents" role="tab">Agent Types</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div> <!-- Row end  -->

        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">

                    <div class="tab-pane fade show active" id="Currency">
                        <div class="row g-3 gy-5 py-3 row-deck">
                            <div class="row align-items-center">
                                <div class="border-0 mb-4">
                                    <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                            <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" <?php if($currencies->count() >= 5): ?> disabled

                                            <?php endif; ?> data-bs-target="#addCurrency"><i class="icofont-plus-circle me-2 fs-6"></i>Add Currency</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">


                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-dollar"></i>
                                                </div>
                                                <span class="small text-muted project_name fw-bold"> Currency </span>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($currency->name); ?></h6>
                                            </div>

                                        </div>

                                        <div class="row g-2 pt-4">

                                            <div class="col-6">
                                                <div class="d-flex align-items-center">
                                                    <span class="ms-2 bold">Symbol:</span>
                                                    <span class="ms-2"><?php echo e($currency->symbol); ?></span>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="d-flex align-items-center">
                                                    <span class="ms-2 bold">Rate:</span>
                                                    <span class="ms-2"><?php echo e($currency->rate); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-list pt-4">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editCurrency<?php echo e($currency->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deleteCurrency<?php echo e($currency->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Update Currency -->
                            <div class="modal fade" id="editCurrency<?php echo e($currency->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Currency</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('currencies.update', $currency->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Currency Name</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="name" value="<?php echo e($currency->name); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Currency Code</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="code" value="<?php echo e($currency->code); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Currency Symbol</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="symbol" value="<?php echo e($currency->symbol); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <!-- Modal  Delete Folder/ File-->
                            <div class="modal fade" id="deleteCurrency<?php echo e($currency->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('currencies.destroy', $currency->id)); ?>" method="post">
                                    <?php echo method_field('DELETE'); ?>
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Currency Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this Currency Permanently</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                    </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <!-- Ports -->

                    <div class="tab-pane fade" id="Ports">
                        <div class="row g-3 gy-5 py-3 row-deck">
                            <div class="row align-items-center">
                                <div class="border-0 mb-4">
                                    <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                            <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addPort"><i class="icofont-plus-circle me-2 fs-6"></i>Add Port</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <?php $__currentLoopData = $ports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $port): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-location-arrow"></i>
                                                </div>
                                                <span class="small text-muted project_name fw-bold"> Ports </span>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($port->port_name); ?></h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-list pt-4">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editPort<?php echo e($port->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deletePort<?php echo e($port->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Update Port -->
                            <div class="modal fade" id="editPort<?php echo e($port->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Port</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('ports.update', $port->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Port Name</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="port_name" value="<?php echo e($port->port_name); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <!-- Delete Port-->
                            <div class="modal fade" id="deletePort<?php echo e($port->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('ports.destroy', $port->id)); ?>" method="post">
                                    <?php echo method_field('DELETE'); ?>
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Port Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this Port Permanently</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                    </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <!-- Warehouses -->
                    <div class="tab-pane fade" id="Warehouses">
                        <div class="row g-3 gy-5 py-3 row-deck">
                            <div class="row align-items-center">
                                <div class="border-0 mb-4">
                                    <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                            <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addWarehouse"><i class="icofont-plus-circle me-2 fs-6"></i>Add Warehouse</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warehouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-home"></i>
                                                </div>
                                                <span class="small text-muted project_name fw-bold"> Warehouse </span>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($warehouse->name); ?></h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-list pt-4">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editPort<?php echo e($warehouse->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deletePort<?php echo e($warehouse->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Update Warehouse -->
                            <div class="modal fade" id="editPort<?php echo e($warehouse->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Warehouse</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('warehouses.update', $warehouse->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Warehouse Name</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="name" value="<?php echo e($warehouse->name); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Warehouse Location</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="location" value="<?php echo e($warehouse->location); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <!-- Delete warehouse-->
                            <div class="modal fade" id="deletePort<?php echo e($warehouse->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('warehouses.destroy', $warehouse->id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Warehouse Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this Warehouse Permanently</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>



                    <!-- Expense -->
                    <div class="tab-pane fade" id="Expense">
                        <div class="row g-3 gy-5 py-3 row-deck">
                            <div class="row align-items-center">
                                <div class="border-0 mb-4">
                                    <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                            <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addExpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Expense Category</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <?php $__currentLoopData = $expense_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-long-arrow-down"></i>
                                                </div>
                                                <span class="small text-muted project_name fw-bold"> Expense Categories </span>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($expense->name); ?></h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-list pt-4">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editExpense<?php echo e($expense->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deleteExpense<?php echo e($expense->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Update Expense Category -->
                            <div class="modal fade" id="editExpense<?php echo e($expense->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Expense Category</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('expense-categories.update', $expense->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Expense Category Name</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="name" value="<?php echo e($expense->name); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <!-- Delete Expense-->
                            <div class="modal fade" id="deleteExpense<?php echo e($expense->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('expense-categories.destroy', $expense->id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Expense Category Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this Expense Category Permanently</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>



                    <!-- Agent -->
                    <div class="tab-pane fade" id="Agents">
                        <div class="row g-3 gy-5 py-3 row-deck">
                            <div class="row align-items-center">
                                <div class="border-0 mb-4">
                                    <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                                        <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                                            <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addAgent"><i class="icofont-plus-circle me-2 fs-6"></i>Add Agent Type</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           <?php $__currentLoopData = $agent_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-user"></i>
                                                </div>
                                                <span class="small text-muted project_name fw-bold"> Agent Types </span>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($agent->agent_type); ?></h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">

                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-list pt-4">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editAgent<?php echo e($agent->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#deleteAgent<?php echo e($agent->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Update Expense Category -->
                            <div class="modal fade" id="editAgent<?php echo e($agent->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="addrolelLabel"> Edit Agent Types</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('agent-types.update', $agent->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Agent Type</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="agent_type" value="<?php echo e($agent->agent_type); ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                            <!-- Delete Agent-->
                            <div class="modal fade" id="deleteAgent<?php echo e($agent->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('agent-types.destroy', $agent->id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Agent Type Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this Agent Type Permanently</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<!-- Add Currency -->
<div class="modal fade" id="addCurrency" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Currency</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('currencies.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Currency Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Currency Name" required>
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="symbol" name="symbol" placeholder="Enter Currency Symbol" required>
                </div>

                <div class="mb-3">
                    <label for="rate" class="form-label">Currency Rate <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="rate" name="rate" placeholder="Enter Currency Rate" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
<!-- Add Port -->
<div class="modal fade" id="addPort" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Port</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('ports.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Port Name</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="port_name" placeholder="Enter Port Name">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>

<!-- Add Warehouse -->
<div class="modal fade" id="addWarehouse" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Warehouse</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('warehouses.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Warehouse Name</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="Enter Warehouse Name">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Warehouse Location</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="location" placeholder="Enter Warehouse Location">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>

<!-- Add Expense Category -->
<div class="modal fade" id="addExpense" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Expense Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('expense-categories.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Expense Category Name</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="Enter Expense Category Name">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
<!-- Add Agent Type -->
<div class="modal fade" id="addAgent" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"> Add New Agent Type</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('agent-types.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Agent Type</label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="agent_type" placeholder="Enter Agent Type">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/configuration/master.blade.php ENDPATH**/ ?>