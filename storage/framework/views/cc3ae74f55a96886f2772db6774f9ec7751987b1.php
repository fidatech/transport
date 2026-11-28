<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>
    <?php if(auth()->user()->role == 'admin'): ?>
        <div class="body d-flex py-lg-3 py-md-2">
            <div class="container-xxl">
                <div class="row g-3 mb-3 row-deck">
                    <div class="col-xl-12">
                        <div class="card border-dark mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold"><?php echo e(__('pages.total_rent')); ?></h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2"> <?php echo e($total_rents->symbol); ?><?php if($total_rents->customer_rent <= 0): ?>
                                        0
                                    <?php else: ?>
                                        <?php echo e(number_format($total_rents->customer_rent, 2)); ?>

                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold"><?php echo e(__('pages.total_payment')); ?></h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2" style="color:blue"><?php echo e($total_payments->symbol); ?> <?php if($total_payments->total_amount <= 0): ?>
                                        0
                                    <?php else: ?>
                                        <?php echo e(number_format($total_payments->total_amount, 2)); ?>

                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold"><?php echo e(__('pages.total_due')); ?></h6>
                            </div>
                            <div class="card-body">
                                <span class="h3 d-block mb-2" style="color:red"><?php echo e($total_rents->symbol); ?>

                                    <?php echo e(number_format($total_rents->customer_rent - $total_payments->total_amount, 2)); ?></span>
                            </div>
                        </div>
                        <div class="card border-danger mx-2">
                            <div
                                class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="mb-0 fw-bold"><?php echo e(__('pages.total_cortons')); ?></h6>
                            </div>
                            <div class="card-body">
                                <span class="h6 d-block mb-2" style="color:blue"><?php echo e(__('pages.total_cortons_out')); ?> : <?php if($total_cortons_out <= 0): ?>
                                        0
                                    <?php else: ?>
                                        <?php echo e($total_cortons_out); ?>

                                    <?php endif; ?>
                                </span>
                                <span class="h6 d-block mb-2" style="color:green"><?php echo e(__('pages.total_cortons_in')); ?> : <?php if($total_cortons_in <= 0): ?>
                                        0
                                    <?php else: ?>
                                        <?php echo e($total_cortons_in); ?>

                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                </div>
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div
                            class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h5 class="h4 mb-0"><?php echo e(__('pages.customer_name')); ?>: <?php echo e($customer->name); ?></h5>
                            <?php if(auth()->user()->role == 'admin'): ?>
                                <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                                    <button type="button" class="btn w-sm-100 mb-2 mb-md-0 mr-1 mx-1"
                                        style="background-color: blue; color:white;"
                                        onclick="printCustomerReport('<?php echo e($customer->id); ?>')"><i
                                            class="icofont-download me-2 fs-6"></i><?php echo e(__('pages.download_cargo_report')); ?></button>
                                    <button type="button" class="btn w-sm-100 mb-2 mb-md-0 mr-1 mx-1"
                                        style="background-color: rgb(255, 132, 0); color:white;"
                                        onclick="printCustomerPaymentReport('<?php echo e($customer->id); ?>')"><i
                                            class="icofont-download me-2 fs-6"></i><?php echo e(__('pages.download_payments_report')); ?></button>
                                    <button type="button"
                                        class="btn btn-success w-sm-100 mb-2 mb-md-0 mr-1 mx-1 text-white"
                                        onclick="history.back()"><i class="icofont-arrow-left me-2 fs-6"></i><?php echo e(__('pages.go_back')); ?>!</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="body d-flex">
        <div class="container-xxl">
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-body">
                            <table id="myProjectTable" class="table table-hover align-middle text-center mb-0"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(__('pages.container')); ?></th>
                                        <th><?php echo e(__('pages.port')); ?></th>
                                        <th><?php echo e(__('pages.loading_date')); ?></th>
                                        <th><?php echo e(__('pages.cortons')); ?></th>
                                        <th><?php echo e(__('pages.cbm')); ?></th>
                                        <th><?php echo e(__('pages.weight')); ?></th>
                                        <?php if(auth()->user()->role == 'admin'): ?>
                                            <th><?php echo e(__('pages.price')); ?></th>
                                            <th><?php echo e(__('pages.rent')); ?></th>
                                            <th><?php echo e(__('pages.arrived')); ?></th>
                                            <th><?php echo e(__('pages.availability')); ?></th>
                                            <th><?php echo e(__('pages.actions')); ?></th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $customer_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($loop->iteration); ?></td>
                                            <td><?php echo e($item->container->container_type); ?></td>
                                            <td><?php echo e($item->port_name); ?></td>
                                            <td><?php echo e($item->container->loading_date); ?>

                                            </td>
                                            <td><?php echo e($item->cortons); ?></td>
                                            <td><?php echo e($item->cbm); ?></td>
                                            <td><?php echo e($item->weight); ?></td>
                                            <td><?php echo e($item->price); ?></td>
                                            <td><?php echo e(number_format($item->total_rent)); ?></td>
                                            <td class="text-center">
                                                <?php if($item->container->status == 'Arrived'): ?>
                                                    <span class="badge bg-success w-50 fs-bold"><?php echo e(__('pages.yes')); ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger w-50 fs-bold"><?php echo e(__('pages.no')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($item->in_out == 'IN'): ?>
                                                    <span class="badge bg-info w-50 text-dark fs-bold"><?php echo e(__('pages.in')); ?></span>
                                                <?php elseif($item->in_out == 'OUT'): ?>
                                                    <span class="badge bg-warning w-50 text-dark fs-bold"><?php echo e(__('pages.out')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>

                                                <?php if($item->in_out == 'IN'): ?>
                                                    <button type="button" class="btn btn-outline-success btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#approveItem<?php echo e($item->item_id); ?>"><i
                                                            class="icofont-ui-check text-success"></i><?php echo e(__('pages.approve')); ?></button>
                                                <?php elseif($item->in_out == 'OUT'): ?>
                                                    <span class="badge bg-success" title="<?php echo e(__('pages.approved')); ?>"><?php echo e(__('pages.item_is_out')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="approveItem<?php echo e($item->item_id); ?>" tabindex="-1"
                                            aria-hidden="true">
                                            <div
                                                class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title  fw-bold" id="deleteItemLabel"> <?php echo e(__('pages.mark_as_out')); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body justify-content-center flex-column d-flex">
                                                        <i
                                                            class="icofont-tick-mark text-success display-2 text-center mt-2"></i>
                                                        <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.you_can_only_mark_as_out')); ?>

                                                        </p>
                                                    </div>
                                                    <form action="<?php echo e(route('customers.edit', $item->id)); ?>" method="post">
                                                        <?php echo method_field('HEAD'); ?>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal"><?php echo e(__('pages.cancel')); ?></button>
                                                            <button type="submit"
                                                                class="btn btn-info color-fff"><?php echo e(__('pages.update')); ?></button>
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

    <script>
        function printCustomerReport(code_number) {
            $.ajax({
                url: '/printCustomerReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'NO DATA FOUND FOR THIS CUSTOMER!',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        const data = res;
                        const link = document.createElement('a');
                        link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                        link.setAttribute('href', '/' + 'customer/' + data);
                        link.setAttribute('download', data);
                        link.click();
                    }
                }
            });
        }
    </script>

    <script>
        function printCustomerPaymentReport(code_number) {
            $.ajax({
                url: '/printCustomerPaymentReport/' + code_number,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: 'NO DATA FOUND FOR THIS CUSTOMER!',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        const data = res;
                        const link = document.createElement('a');
                        link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;';
                        link.setAttribute('href', '/' + 'customer/' + data);
                        link.setAttribute('download', data);
                        link.click();
                    }
                }
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
    <script type="text/javascript">
        var route = "<?php echo e(url('autocompleteSearch')); ?>";
        $('.customer_code').typeahead({
            source: function(query, process) {
                return $.get(route, {
                    query: query
                }, function(data) {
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
                .addClass('nowrap')
                .dataTable({
                    responsive: true,
                    columnDefs: [{
                        targets: [-1, -3],
                        className: 'dt-body-right'
                    }]
                });
            $('.deleterow').on('click', function() {
                var tablename = $(this).closest('table').DataTable();
                tablename
                    .row($(this)
                        .parents('tr'))
                    .remove()
                    .draw();

            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/view-customer.blade.php ENDPATH**/ ?>