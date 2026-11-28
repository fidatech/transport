<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('body'); ?>
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row mb-3">
                <div class="col-lg-4 col-md-6">
                    <div class="card text-white bg-danger">
                        <div class="card-body">
                            <h6 class="card-title">Total Debit</h6>
                            <h4 class="mb-0"><?php echo e(number_format($totalDebit, 2)); ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h6 class="card-title">Total Credit</h6>
                            <h4 class="mb-0"><?php echo e(number_format($totalCredit, 2)); ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="card text-white bg-dark">
                        <div class="card-body">
                            <h6 class="card-title">Total Due</h6>
                            <h4 class="mb-0"><?php echo e(number_format($totalBalance, 2)); ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0"><?php echo e(__('pages.debitors_list')); ?></h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                            
                            <button class="btn btn-dark btn-set-task w-sm-100" onclick="printDebitorsReportExcel()">
                                <i class="fa fa-download me-2 fs-6"></i> <?php echo e(__('pages.download_excel')); ?>

                            </button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-body">
                            <table id="customersTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(__('pages.customer_code')); ?></th>
                                        <th><?php echo e(__('pages.customer_name')); ?></th>
                                        <th><?php echo e(__('pages.total_rent')); ?></th>
                                        <th><?php echo e(__('pages.total_payment')); ?></th>
                                        <th><?php echo e(__('pages.due_amount')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>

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
    <script type="text/javascript">
        $(document).ready(function() {
            var table = $('#customersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "<?php echo e(route('customers.debitors')); ?>",
                columns: [{
                        data: null,
                        name: 'row_number',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            // Calculate the auto-increment number based on the page index and row index
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'customer_code',
                        name: 'customer_code'
                    },
                    {
                        data: 'customer_name',
                        name: 'customer_name'
                    },
                    {
                        data: 'total_debit',
                        name: 'total_debit'
                    },
                    {
                        data: 'total_credit',
                        name: 'total_credit'
                    },
                    {
                        data: 'amount',
                        name: 'amount',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });

        function reloadTable() {
            /*
                reload the data on the datatable
            */
            $('#customersTable').DataTable().ajax.reload();
        }
    </script>

    <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>

    <script>
        function printDebitorsReportExcel() {
            $.ajax({
                url: '/printDebitorsReportExcel',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: '<?php echo e(__('pages.no_data_found')); ?>',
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/debitors.blade.php ENDPATH**/ ?>