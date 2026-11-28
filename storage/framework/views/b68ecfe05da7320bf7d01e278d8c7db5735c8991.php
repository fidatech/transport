<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0"><?php echo e(__('pages.agents_list')); ?></h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addAgent"><i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_agent')); ?></button>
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
                                        <th><?php echo e(__('pages.agent_name')); ?></th>
                                        <th><?php echo e(__('pages.company_title')); ?></th>
                                        <th><?php echo e(__('pages.address')); ?></th>
                                        <th><?php echo e(__('pages.whatsapp')); ?></th>
                                        <th><?php echo e(__('pages.agent_type')); ?></th>
                                        <th><?php echo e(__('pages.actions')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="text-left">
                                            <img class="avatar rounded-circle" src="assets/images/xs/avatar1.svg" alt="">
                                            <a href="<?php echo e(url('view-agent', $agent->id)); ?>" class="fw-bold text-primary"><?php echo e($agent->name); ?></a>
                                        </td>
                                        <td><?php echo e($agent->customer_code ?? '--'); ?></td>
                                        <td>
                                        <?php echo e($agent->address); ?>

                                        </td>
                                        <td>
                                            <i class="icofont-brand-whatsapp fs-6"></i> <a href="tel:<?php echo e($agent->whatsapp); ?>"><?php echo e($agent->whatsapp); ?></a>
                                        </td>
                                        <td><span class="badge bg-primary"><?php echo e($agent->agenttype->agent_type ?? '-'); ?></span></td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editAgent<?php echo e($agent->id); ?>"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteAgent<?php echo e($agent->id); ?>"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>

                                        <!-- Edit Agent-->
                                        <div class="modal fade" id="editAgent<?php echo e($agent->id); ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" id="editAgentLabel"> <?php echo e(__('pages.edit_agent')); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="<?php echo e(route('agents.update', $agent->id)); ?>" method="post">
                                                        <?php echo method_field('PUT'); ?>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="name" value="<?php echo e($agent->name); ?>" required>
                                                                        <label><?php echo e(__('pages.agent_name')); ?></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="customer_code" value="<?php echo e($agent->customer_code); ?>" required>
                                                                        <label><?php echo e(__('pages.company_title')); ?></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="address" value="<?php echo e($agent->address); ?>" required>
                                                                        <label><?php echo e(__('pages.location')); ?></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <select name="agent_type" class="form-select" required>
                                                                            <option value="<?php echo e($agent->agent_type); ?>"><?php echo e($agent->agenttype->agent_type ?? '-'); ?></option>
                                                                            <?php $__currentLoopData = $agent_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <option value="<?php echo e($type->id); ?>"><?php echo e($type->agent_type); ?></option>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </select>
                                                                        <label><?php echo e(__('pages.agent_type')); ?></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" step="any" class="form-control" name="whatsapp" value="<?php echo e($agent->whatsapp); ?>" required>
                                                                        <label><?php echo e(__('pages.whatsapp')); ?></label>
                                                                    </div>
                                                                </div>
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

                                        <!-- Delete Agent -->
                                        <div class="modal fade" id="deleteAgent<?php echo e($agent->id); ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <form action="<?php echo e(route('agents.destroy', $agent->id)); ?>" method="post">
                                                        <?php echo method_field('DELETE'); ?>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold" id="deleteAgentLabel"><?php echo e(__('pages.delete_agent')); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body justify-content-center flex-column d-flex">
                                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                            <p class="mt-4 fs-5 text-center"><?php echo e(__('pages.delete_agent_confirm')); ?></p>
                                                        </div>
                                                        <div class="modal-footer d-flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.cancel')); ?></button>
                                                            <button type="submit" class="btn btn-danger color-fff"><?php echo e(__('pages.delete')); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                            </div>
                                        </div>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </div><!-- Row End -->
    </div>
</div>


<!-- Add Agent -->
<div class="modal fade" id="addAgent" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> <?php echo e(__('pages.add_agent')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('agents.store')); ?>" method="post">
                <?php echo method_field('POST'); ?>
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="name" placeholder="<?php echo e(__('pages.agent_name')); ?>" required>
                                <label ><?php echo e(__('pages.agent_name')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="customer_code" placeholder="<?php echo e(__('pages.company_title')); ?>" required>
                                <label><?php echo e(__('pages.company_title')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="address" placeholder="<?php echo e(__('pages.agent_location')); ?>" required>
                                <label ><?php echo e(__('pages.agent_location')); ?></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="agent_type" id="" class="form-select" required>
                                    <?php $__currentLoopData = $agent_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->id); ?>"><?php echo e($type->agent_type); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <label ><?php echo e(__('pages.agent_position')); ?></label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" required placeholder="<?php echo e(__('pages.contact_number')); ?>">
                                <label for="exampleFormControlInput977" class="form-label"><?php echo e(__('pages.contact_number')); ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e(__('pages.cancel')); ?></button>
                    <button type="submit" class="btn btn-primary"><?php echo e(__('pages.create')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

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

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/agents.blade.php ENDPATH**/ ?>