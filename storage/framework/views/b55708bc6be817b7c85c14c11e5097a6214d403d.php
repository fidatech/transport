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
                            <h6 class="mb-0 fw-bold">Total Custom Expense</h6>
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
                        <h3 class="h4 mb-0">Custom Expense</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            <a href="<?php echo e(url('load-container', $container)); ?>" class="btn btn-info border lift mt-1"><i class="icofont-arrow-left me-2 fs-6"></i>Go Back!</a>
                            <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i>Add Custom Expense</button>
                            <!-- Add Expense -->
                            <div class="modal fade" id="addexpense" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Add Custom Expense</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="<?php echo e(route('custom.store')); ?>" method="post" id="expense">
                                            <?php echo method_field('POST'); ?>
                                            <?php echo csrf_field(); ?>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <input type="hidden" name="container_id" class="form-control" value="<?php echo e($container->id); ?>">
                                                            <input type="text" readonly class="form-control" value="<?php echo e($container->container_number); ?>">
                                                            <label >Container Number</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <select name="custom" id="" class="form-select" required>
                                                                <option value="" selected>Select Custom..</option>
                                                                <?php $__currentLoopData = $customs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($custom->id); ?>"><?php echo e($custom->custom_en); ?></option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                            <label >Custom</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <select name="agent" id="" class="form-select" required>
                                                                <option value="" selected>Select Agent..</option>
                                                                <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($agent->id); ?>"><?php echo e($agent->name); ?></option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                            <label >Agent</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <input type="number" step="any" name="frieght" class="form-control" placeholder="Type Frieght Amount" required="">
                                                            <label >Agent Amount</label>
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
                                                            <input type="hidden" step="any" name="exchange_rate" class="form-control" value="1">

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
                                    <th>Custom</th>
                                    <th>Agent Name</th>
                                    <th>Agent Amount</th>
                                    <th>Rate (*)</th>
                                    <th>Exchanged Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($expense->_custom->custom_en); ?></td>
                                        <td><?php echo e($expense->_agent->name); ?></td>
                                        <td><?php echo e(number_format($expense->frieght, 2)); ?></td>
                                        <td><?php echo e($expense->exchange_rate); ?></td>
                                        <td><?php echo e(number_format($expense->amount, 2)); ?> <?php echo e($expense->currency->name); ?></td>
                                        <td><?php echo e($expense->created_at); ?></td>
                                        <td>

                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editExpense<?php echo e($expense->id); ?>"><i class="icofont-ui-edit text-primary"></i></button>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteExpense<?php echo e($expense->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>
                                    </tr>

                                    
                                    <div class="modal fade" id="editExpense<?php echo e($expense->id); ?>" tabindex="-1"  aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title  fw-bold" id="createprojectlLabel"> Edit Custom Expense</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="<?php echo e(route('custom.update',$expense->id)); ?>" method="post" id="expense">
                                                    <?php echo method_field('PUT'); ?>
                                                    <?php echo csrf_field(); ?>
                                                    <div class="modal-body">
                                                        <div class="row g-3">
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="text" readonly name="container_id" class="form-control" value="<?php echo e($container); ?>">
                                                                    <label >Container Code</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="custom" id="" class="form-select" required>
                                                                        <option selected value="<?php echo e($expense->custom); ?>"><?php echo e($expense->_custom->custom_en); ?></option>
                                                                        <?php $__currentLoopData = $customs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $custom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php if($custom->id != $expense->custom): ?>
                                                                                <option value="<?php echo e($custom->id); ?>"><?php echo e($custom->custom_en); ?></option>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </select>
                                                                    <label >Custom</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="agent" id="" class="form-select" required>
                                                                        <option value="<?php echo e($expense->agent); ?>" selected><?php echo e($expense->_agent->name); ?></option>
                                                                        <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <?php if($agent->id != $expense->agent): ?>
                                                                                <option value="<?php echo e($agent->id); ?>"><?php echo e($agent->name); ?></option>
                                                                            <?php endif; ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </select>
                                                                    <label >Agent</label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="number" step="any" id="frieght<?php echo e($expense->id); ?>" name="frieght" value="<?php echo e($expense->frieght); ?>" class="form-control" placeholder="Type Frieght Amount" required="">
                                                                    <label >Agent Amount</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <select name="currency_id" class="form-control form-select" required="">
                                                                        <option value="<?php echo e($expense->currency_id); ?>" selected> <?php echo e($expense->currency->name); ?></option>
                                                                        <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <option value="<?php echo e($currency->id); ?>"><?php echo e($currency->name); ?></option>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    </select>
                                                                    <label >Currency</label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="col-12">
                                                                <div class="form-floating">
                                                                    <input type="hidden" step="any" name="exchange_rate" id="exchange_rate<?php echo e($expense->id); ?>" value="<?php echo e($expense->exchange_rate); ?>" class="form-control" onkeyup="calc_edit(<?php echo e($expense->id); ?>)" placeholder="Type Exchange Rate" required="">

                                                                    <input type="hidden" step="any" name="container_code" class="form-control" value="<?php echo e($container); ?>">
                                                                    <input type="number" step="any" id="amount<?php echo e($expense->id); ?>" name="amount" value="<?php echo e($expense->amount); ?>" class="form-control amount1" readonly>
                                                                    <label >Amount Converted to USD</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" id="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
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
                                                <form action="<?php echo e(route('custom.destroy', $expense->id)); ?>" method="post">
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
            $("#expense").submit(function () {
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

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/container_expense/custom.blade.php ENDPATH**/ ?>