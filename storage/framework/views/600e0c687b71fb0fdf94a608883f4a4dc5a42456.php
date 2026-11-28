<?php $__env->startSection('body'); ?>
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                    <h3 class="h4 py-3 mb-0">Customer Categories</h3>
                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                        <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addPackage"><i class="icofont-plus-circle me-2 fs-6"></i>Add Customer Category</button>
                    </div>
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">
                    <div class="tab-pane fade show active" id="All-list">
                        <div class="row g-3 gy-5 py-3 row-deck">

                            <?php $__empty_1 = true; $__currentLoopData = $customer_categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-package"></i>
                                                </div>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2"><?php echo e($category->category_name); ?></h6>
                                            </div>
                                            <div class="btn-group" Package="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-info mx-1" data-bs-toggle="modal" data-bs-target="#editPackage<?php echo e($category->id); ?>"><i class="icofont-edit text-info"></i></button>
                                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deletePackage<?php echo e($category->id); ?>"><i class="icofont-trash text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Package-->
                            <div class="modal fade" id="editPackage<?php echo e($category->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('customer-categories.update', $category->id)); ?>" method="post">
                                        <?php echo method_field('PUT'); ?>
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="editPackageLabel"> Edit Customer Category</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Category Name</label>
                                                <input type="text" class="form-control" value="<?php echo e($category->category_name); ?>" name="category_name">
                                            </div>

                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">Description</label>
                                                <textarea name="description" class="form-control" cols="30" rows="5"><?php echo e($category->description); ?></textarea>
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
                            <div class="modal fade" id="deletePackage<?php echo e($category->id); ?>" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('customer-categories.destroy', $category->id)); ?>" method="post">
                                    <?php echo method_field('DELETE'); ?>
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deletePackageLabel"> Delete Customer Category Permanently?</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">You can only delete this category permanently</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger color-fff">Delete</button>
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
                                                    <span class="text-muted">No data to show</span>
                                                </div>
                                                <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addPackage"><i class="icofont-plus-circle me-2 fs-6"></i>Add Customer Category</button>
                                                <a href="<?php echo e(url('/')); ?>" class="btn btn-secondary border lift mt-1">Back to Home</a>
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


<!-- Add Package-->
<div class="modal fade" id="addPackage" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-md modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title  fw-bold" id="addPackagelLabel"> Add New Customer Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('customer-categories.store')); ?>" method="post">
            <?php echo method_field('POST'); ?>
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Enter Category Name" autofocus>
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlInput77" class="form-label">Description</label>
                    <textarea name="description" class="form-control" cols="30" rows="5"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Done</button>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
<script>
var myModal = document.getElementById('addPackage')
var myInput = document.getElementById('category_name')

myModal.addEventListener('shown.bs.modal', function () {
  myInput.focus()
})
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/ERGPOWER/resources/views/customer-categories.blade.php ENDPATH**/ ?>