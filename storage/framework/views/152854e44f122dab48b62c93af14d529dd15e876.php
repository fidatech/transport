<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>
    <?php if(auth()->user()->role == 'admin'): ?>
        <div class="body d-flex py-lg-3 py-md-2">
            <div class="container-xxl">
                <h1 class="text-center"><?php echo e(__('pages.debits')); ?></h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        <?php $__currentLoopData = $currencyTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currencyTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    <span class="h3 d-block mb-2"><?php echo e($currencyTotal->currency_symbol); ?> <?php echo e(number_format($currencyTotal->total_debit,2)); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <h1 class="text-center"><?php echo e(__('pages.credits')); ?></h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        <?php $__currentLoopData = $currencyTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currencyTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    <span class="h3 d-block mb-2"><?php echo e($currencyTotal->currency_symbol); ?> <?php echo e(number_format($currencyTotal->total_credit,2)); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <h1 class="text-center"><?php echo e(__('pages.balance')); ?></h1>
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        <?php $__currentLoopData = $currencyTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currencyTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="card border-dark mx-2">
                                <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                </div>
                                <div class="card-body">
                                    <?php if($currencyTotal->balance > 0): ?>
                                        <span class="h3 d-block mb-2 text-success"><?php echo e($currencyTotal->currency_symbol); ?>

                                            <?php echo e(number_format($currencyTotal->balance, 2)); ?>

                                        </span>
                                    <?php elseif($currencyTotal->balance < 0): ?>
                                        <span class="h3 d-block mb-2 text-danger"><?php echo e($currencyTotal->currency_symbol); ?>

                                        <?php echo e(number_format($currencyTotal->balance, 2)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="h3 d-block mb-2"><?php echo e($currencyTotal->currency_symbol); ?>  <?php echo e(number_format($currencyTotal->balance, 2)); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                
                
                
                
                
                
                
                
                
                
                
                
                
            </div>
        </div>
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0 expense" style="width:100%">
                            <thead>
                            <tr>
                                <th><?php echo e(__('pages.date')); ?></th>
                                <th><?php echo e(__('pages.currency')); ?></th>
                                <th><?php echo e(__('pages.description')); ?></th>
                                <th><?php echo e(__('pages.amount')); ?></th>
                                <th><?php echo e(__('pages.type')); ?></th>
                                <th><?php echo e(__('pages.actions')); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($item->date); ?></td>
                                    <td><?php echo e($item->_currency->name); ?></td>
                                    <td><?php echo e($item->description); ?></td>
                                    <?php if($item->status == 'debit'): ?>
                                        <td><?php echo e(number_format($item->debit, 2)); ?></td>
                                    <?php elseif($item->status == 'credit'): ?>
                                        <td><?php echo e(number_format($item->credit, 2)); ?></td>
                                    <?php endif; ?>
                                    <?php if($item->status == 'debit'): ?>
                                        <td class="text-success"><?php echo e($item->status); ?></td>

                                    <?php elseif($item->status == 'credit'): ?>
                                        <td class="text-danger"><?php echo e($item->status); ?></td>

                                    <?php endif; ?>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteItem<?php echo e($item->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteItem<?php echo e($item->id); ?>" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title  fw-bold" id="deleteItemLabel"> Delete Credit/Debit Permanently?</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body justify-content-center flex-column d-flex">
                                                <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                <p class="mt-4 fs-5 text-center">You can only delete this Expense Permanently</p>
                                            </div>
                                            <form action="<?php echo e(route('transaction.destroy', $item->id)); ?>" method="post">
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
    <?php endif; ?>

    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    

    
    
    
    
    
    
    
    

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>

    <script>
        function printCustomerReport(code_number){
            $.ajax({
                url : '/printCustomerReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res){
                    const data = res;

                    const link = document.createElement('a');
                    link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                    link.setAttribute('href','/' + 'customer/' + data);
                    link.setAttribute('download', data);
                    link.click();
                }
            });
        }
    </script>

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
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/safe.blade.php ENDPATH**/ ?>