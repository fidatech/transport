<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="mb-0 fw-bold">Total Transport Expense</h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2">
                            <?php if($total_expense != null): ?>
                            <?php echo e(number_format($total_expense->total, 2)); ?>

                            <?php else: ?>
                            0.00
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">Transport Expense</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <a href="<?php echo e(url('load-container', $container)); ?>" class="btn btn-info border lift mt-1"><i class="icofont-arrow-left me-2 fs-6"></i>Go Back!</a>
                        <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Transport Expense</button>
                        <!-- Add Expense -->
                        <div class="modal fade" id="addexpense" tabindex="-1"  aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add Transport Expense</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('transport.store')); ?>" method="post" id="expense" class="formsubmit">
                                        <?php echo method_field('POST'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <input type="hidden" name="container_id" class="form-control" value="<?php echo e($container->id); ?>">
                                                        <input type="hidden" step="any" name="exchange_rate" class="form-control" onkeyup="calc()" value="1" required="">

                                                        <input type="text" readonly class="form-control" value="<?php echo e($container->container_number); ?>">
                                                        <label >Container Number</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <select name="agent" id="" class="form-select" required>
                                                            <option value="" selected>Select an Agent..</option>
                                                            <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($agent->id); ?>"><?php echo e($agent->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <label >Agent</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <select name="route" id="" class="form-select" required>
                                                            <option value="" selected>Select a Route</option>
                                                            <?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($route->route_from); ?> -> <?php echo e($route->route_to); ?>"><?php echo e($route->route_from); ?> -> <?php echo e($route->route_to); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <label >Route</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <input type="number" step="any" name="frieght" class="form-control" placeholder="Type Frieght Amount" required="">
                                                        <label >Frieght Amount</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <select name="currency_id" class="form-control form-select" required="">
                                                            <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($currency->id); ?>"><?php echo e($currency->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <label >Currency</label>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-12">
                                                    <div class="form-floating">
                                                        <input type="hidden" step="any" name="container_code" class="form-control" value="<?php echo e($container); ?>">
                                                        <input type="number" step="any" name="amount" class="form-control amount" readonly>
                                                        <label >Amount Converted to USD</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" id="submit" class="btn btn-primary">Create</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex">
    <div class="container-xxl">
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0 expense" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Agent Name</th>
                                    <th>Route</th>
                                    <th>Frieght</th>
                                    <th>Rate (*)</th>
                                    <th>Frieght in USD</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($expense->_agent->name); ?></td>
                                    <td><?php echo e($expense->route); ?></td>
                                    <td><?php echo e(number_format($expense->frieght, 2)); ?></td>
                                    <td><?php echo e($expense->exchange_rate); ?></td>
                                    <td><?php echo e(number_format($expense->amount, 2)); ?></td>
                                    <td><?php echo e($expense->created_at); ?></td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteExpense<?php echo e($expense->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteExpense<?php echo e($expense->id); ?>" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteExpenseLabel"> Delete Expense Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this Expense Permanently</p>
                                        </div>
                                        <form action="<?php echo e(route('transport.destroy', $expense->id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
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
<script>
$(document).ready(function () {
    $(".formsubmit").submit(function () {
        $("#submit").attr("disabled", true);
        return true;
    });
});
</script>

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
<script>
    $(document).ready(function() {
      $('input[name="frieght"]').on('input', function() {
        var frieghtAmount = parseFloat($(this).val());
        $('input[name="amount"]').val(frieghtAmount.toFixed(2));
      });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/container_expense/transport.blade.php ENDPATH**/ ?>