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
                        <h6 class="mb-0 fw-bold"><?php echo e(__('pages.total_expenses')); ?></h6>
                    </div>
                    <div class="card-body">
                        <span class="h3 d-block mb-2"> <?php echo e(number_format($total_expense->total, 2)); ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0"><?php echo e(__('pages.expenses_list')); ?></h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-warning border lift mt-1 mx-1" data-bs-toggle="modal" data-bs-target="#addExpenseCat"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_expense_category')); ?></button>
                        <button type="button" class="btn btn-secondary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addexpense"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_expense')); ?></button>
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
                        <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('pages.expense_category')); ?></th>
                                    <th><?php echo e(__('pages.amount_in_afn')); ?></th>
                                    <th><?php echo e(__('pages.converted_to_usd')); ?></th>
                                    <th><?php echo e(__('pages.date')); ?></th>
                                    <th><?php echo e(__('pages.actions')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><span class="fw-bold text-secondary"><?php echo e($expense->name); ?></span></td>
                                    <td><?php echo e(number_format($expense->total_afn)); ?></td>
                                    <td><?php echo e(number_format($expense->total_amount,2)); ?></td>
                                    <td><?php echo e($expense->created_at); ?></td>
                                    <td>

                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <a href="view-expense/<?php echo e($expense->expense_category); ?>" class="btn btn-outline-secondary"><i class="icofont-eye text-success"></i></a>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteExpense<?php echo e($expense->id); ?>" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteExpenseLabel"><?php echo e(__('pages.delete_expense_permanently')); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.delete_expense_confirm')); ?></p>
                                        </div>
                                        <form action="<?php echo e(route('expense.destroy', $expense->expense_id)); ?>" method="post">
                                        <?php echo method_field('DELETE'); ?>
                                        <?php echo csrf_field(); ?>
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
        </div><!-- Row End -->
    </div>
</div>

<!-- Add Expense -->
<div class="modal fade" id="addexpense" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createprojectlLabel"><?php echo e(__('pages.add_expense')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo e(__('pages.close')); ?>"></button>
            </div>
            <form action="<?php echo e(route('expense.store')); ?>" method="post" id="expense">
                <?php echo method_field('POST'); ?>
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="expense_category" id="" class="form-select" required>
                                    <?php $__currentLoopData = $expense_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <label><?php echo e(__('pages.expense_category')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="<?php echo e(__('pages.type_description')); ?>" name="description" style="height: 100px" required></textarea>
                                <label><?php echo e(__('pages.description')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" name="amount_afn" placeholder="<?php echo e(__('pages.expense_amount')); ?>" required>
                                <label><?php echo e(__('pages.expense_amount')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="currency_id" class="form-control form-select" required>
                                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($currency->id); ?>"><?php echo e($currency->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <label><?php echo e(__('pages.currency')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" name="exchange_rate" onkeyup="calc()" placeholder="<?php echo e(__('pages.exchange_rate')); ?>" required>
                                <label><?php echo e(__('pages.exchange_rate')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control amount_usd" name="amount_usd" readonly>
                                <label><?php echo e(__('pages.amount_converted_to_usd')); ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.close')); ?></button>
                    <button type="submit" class="btn btn-primary"><?php echo e(__('pages.create')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Add Expense Category -->
<div class="modal fade" id="addExpenseCat" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addrolelLabel"><?php echo app('translator')->get('pages.add_new_expense_category'); ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo app('translator')->get('pages.close'); ?>"></button>
        </div>
        <form action="<?php echo e(route('expense-categories.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label"><?php echo app('translator')->get('pages.expense_category_name'); ?></label>
                    <input type="text" class="form-control" id="exampleFormControlInput77" name="name" placeholder="<?php echo app('translator')->get('pages.enter_expense_category_name'); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label"><?php echo app('translator')->get('pages.description'); ?></label>
                    <textarea name="description" class="form-control" cols="30" rows="5"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo app('translator')->get('pages.close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo app('translator')->get('pages.create'); ?></button>
            </div>
        </form>
    </div>
    </div>
</div>
<script>
function calc(){

    var amount_afn = jQuery("#expense input[name=amount_afn]").val();
    var exchange = jQuery("#expense input[name=exchange_rate]").val();
    var converted = parseFloat(amount_afn) / parseFloat(exchange);
    $('.amount_usd').val(converted).toFixed(2);
}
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/expense/index.blade.php ENDPATH**/ ?>