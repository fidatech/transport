<style>
    #appname {
        text-align: center;
        flex-grow: 1;
    }
</style>
<div class="header shadow-sm">
    <nav class="navbar navbar-light py-2 py-md-3 px-lg-5 px-md-2">
        <div class="container-xxl">

            <!-- Brand -->
            


            <!-- header rightbar icon -->
            <div class="h-right d-flex align-items-center mr-5 mr-lg-0 order-1">
                
                
                <?php echo $__env->make('layouts.language-switcher', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <div class="dropdown user-profile ml-2 ml-sm-3 d-flex align-items-center sm-end">
                    <a class="nav-link dropdown-toggle pulse p-0" href="#" role="button"
                        data-bs-toggle="dropdown" data-bs-display="static">
                        <img class="avatar lg rounded-circle img-thumbnail"
                            src="<?php echo e(asset('assets/images/profile_av.svg')); ?>" alt="profile">
                    </a>
                    <div class="dropdown-menu rounded-lg shadow border-0 dropdown-animation dropdown-menu-end p-0 m-0">
                        <div class="card border-0 w280">
                            <div class="card-body pb-0">
                                <div class="d-flex py-1">
                                    <img class="avatar rounded-circle" src="<?php echo e(asset('assets/images/profile_av.svg')); ?>"
                                        alt="profile">
                                    <div class="flex-fill ms-3">
                                        <p class="mb-0"><span
                                                class="font-weight-bold"><?php echo e(auth()->user()->name); ?></span></p>
                                        <small class=""><?php echo e(auth()->user()->email); ?></small>
                                    </div>
                                </div>

                                <div>
                                    <hr class="dropdown-divider border-dark">
                                </div>
                            </div>
                            <div class="list-group m-2 ">

                                
                                <a href="" class="list-group-item list-group-item-action border-0 " data-bs-toggle="modal"
                                data-bs-target="#exampleModal">
                                    <svg xmlns="http://www.w3.org/2000/svg"  x="0px" y="0px" width="24px" height="24px" viewBox="0 0 32 32" class="me-3">
                                        <path xmlns="http://www.w3.org/2000/svg"  d="M15.5,27.482C5.677,24.8,4.625,10.371,4.513,7.497C11.326,7.402,14.5,5.443,15.5,4.661  c0.999,0.782,4.174,2.742,10.986,2.836C26.375,10.371,25.323,24.8,15.5,27.482z" style="fill:var(--primary-color);" data-st="fill:var(--chart-color4);"></path>
                                        <path xmlns="http://www.w3.org/2000/svg" class="st2" d="M14.13,21.5c-0.801,0-1.553-0.311-2.116-0.873c-0.57-0.57-0.883-1.327-0.881-2.132  c0.001-0.8,0.314-1.55,0.879-2.11c0.555-0.563,1.297-0.876,2.093-0.885c0.131-0.001,0.256-0.054,0.348-0.146l4.63-4.63  c0.388-0.38,0.879-0.583,1.416-0.583s1.028,0.203,1.42,0.587c0.373,0.373,0.58,0.875,0.58,1.413c0,0.531-0.207,1.03-0.584,1.406  l-4.64,4.641c-0.094,0.095-0.146,0.222-0.146,0.354c0,0.782-0.311,1.522-0.873,2.087C15.693,21.189,14.938,21.5,14.13,21.5z" ></path>
                                        <path xmlns="http://www.w3.org/2000/svg" class="st0" d="M15.5,4c0,0-2.875,3-11.5,3c0,0,0,18,11.5,21C27,25,27,7,27,7C18.375,7,15.5,4,15.5,4z M15.5,26.984  C6.567,24.43,5.217,11.608,5.015,7.965C11.052,7.797,14.213,6.15,15.5,5.251c1.287,0.899,4.448,2.545,10.484,2.713  C25.782,11.608,24.434,24.43,15.5,26.984z M22.27,10.37c-0.479-0.47-1.1-0.73-1.77-0.73s-1.29,0.261-1.77,0.73L14.1,15  c-0.92,0.01-1.79,0.37-2.44,1.03c-1.37,1.358-1.37,3.579,0,4.95c0.66,0.66,1.54,1.02,2.47,1.02c0.94,0,1.82-0.359,2.479-1.02  c0.66-0.66,1.021-1.53,1.021-2.44l4.64-4.64C22.74,13.43,23,12.81,23,12.14C23,11.47,22.74,10.84,22.27,10.37z M21.561,13.2  l-4.949,4.95c0.1,0.75-0.13,1.539-0.71,2.119C15.41,20.76,14.77,21,14.13,21c-0.64,0-1.28-0.24-1.76-0.73  c-0.98-0.979-0.98-2.56,0-3.539c0.49-0.489,1.12-0.729,1.76-0.729c0.12,0,0.24,0.01,0.36,0.03l4.949-4.95  c0.291-0.3,0.681-0.44,1.061-0.44s0.77,0.141,1.061,0.44C22.15,11.66,22.15,12.61,21.561,13.2z M19.79,12.14l0.71,0.7l-5.02,5.021  c0.27,0.56,0.18,1.238-0.29,1.699c-0.58,0.59-1.53,0.59-2.12,0c-0.58-0.58-0.58-1.529,0-2.119c0.47-0.461,1.16-0.562,1.71-0.291  L19.79,12.14z M16,11H9v-1h7V11z M14,13H9v-1h5V13z"></path>
                                    </svg>Change Password
                                </a>

                                <a href="<?php echo e(route('logout')); ?>"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    class="list-group-item list-group-item-action border-0 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="24px"
                                        height="24px" viewBox="0 0 24 24" class="me-3">
                                        <rect xmlns="http://www.w3.org/2000/svg" class="st0" width="24"
                                            height="24" style="fill:none;;" fill="none"></rect>
                                        <path xmlns="http://www.w3.org/2000/svg"
                                            d="M20,4c0-1.104-0.896-2-2-2H6C4.896,2,4,2.896,4,4v16c0,1.104,0.896,2,2,2h12  c1.104,0,2-0.896,2-2V4z"
                                            style="fill:var(--primary-color);" data-st="fill:var(--chart-color4);">
                                        </path>
                                        <path xmlns="http://www.w3.org/2000/svg" class="st0"
                                            d="M15,6.81v2.56c0.62,0.7,1,1.62,1,2.63c0,2.21-1.79,4-4,4s-4-1.79-4-4c0-1.01,0.38-1.93,1-2.63V6.81  C7.21,7.84,6,9.78,6,12c0,3.31,2.69,6,6,6c3.31,0,6-2.69,6-6C18,9.78,16.79,7.84,15,6.81z M13,6.09C12.68,6.03,12.34,6,12,6  s-0.68,0.03-1,0.09V12h2V6.09z">
                                        </path>
                                    </svg>Sign Out
                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST"
                                        style="display: none;">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- menu toggler -->
            <button class="navbar-toggler p-0 border-0 menu-toggle order-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainHeader" aria-controls="mainHeader" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fa fa-bars"></span>
            </button>

            <!-- main menu Search-->
            <h3 class="text-center" id="appname"><u><?php echo e($settings->app_name); ?></u></h3>



        </div>
    </nav>

    <div class="sub-header" style="display: none">
        <nav class="navbar navbar-light navbar-expand-lg p-0">
            <div class="container-xxl">

                <!-- main menu -->
                <div class="collapse navbar-collapse order-0 py-1 py-md-2 px-lg-1 px-sm-1 px-md-1" id="mainHeader">
                    <ul class="navbar-nav me-auto">
                        <li><a class="m-link <?php if(request()->is('/')): ?> active <?php endif; ?>"
                                href="<?php echo e(url('/')); ?>"><i class="icofont-home fs-5"></i> <span><?php echo e(__('pages.dashboard')); ?></span></a>
                        </li>
                        
                        <li><a class="m-link <?php if(request()->is('customers')): ?> active <?php endif; ?>"
                                href="<?php echo e(url('customers')); ?>"><i class="icofont-ui-user-group fs-5"></i>
                                <span><?php echo e(__('pages.customers')); ?></span></a></li>
                        <li><a class="m-link <?php if(request()->is('containers')): ?> active <?php endif; ?>"
                                href="<?php echo e(url('containers')); ?>"><i class="icofont-truck-loaded fs-5"></i>
                                <span><?php echo e(__('pages.containers')); ?></span></a></li>
                        <li><a class="m-link <?php if(request()->is('containers-tracking')): ?> active <?php endif; ?>"
                                href="<?php echo e(url('containers-tracking')); ?>"><i class="icofont-truck-loaded fs-5"></i>
                                <span><?php echo e(__('pages.containers_tracking')); ?></span></a></li>
                        <?php if(auth()->user()->role == 'admin'): ?>
                            <li><a class="m-link <?php if(request()->is('payments')): ?> active <?php endif; ?>"
                                    href="<?php echo e(url('payments')); ?>"><i class="icofont-pay fs-5"></i>
                                    <span><?php echo e(__('pages.payments')); ?></span></a></li>
                            <li><a class="m-link <?php if(request()->is('agents')): ?> active <?php endif; ?>"
                                    href="<?php echo e(url('agents')); ?>"><i class="icofont-people fs-5"></i>
                                    <span><?php echo e(__('pages.agents')); ?></span></a></li>
                            <li><a class="m-link <?php if(request()->is('routes')): ?> active <?php endif; ?>"
                                    href="<?php echo e(url('routes')); ?>"><i class="icofont-airplane-alt fs-5"></i>
                                    <span><?php echo e(__('pages.routes')); ?></span></a></li>
                        <?php endif; ?>
                        <li><a class="m-link <?php if(request()->is('warehouse')): ?> active <?php endif; ?>"
                                href="<?php echo e(url('warehouse')); ?>"><i class="icofont-ui-home fs-5"></i>
                                <span><?php echo e(__('pages.warehouse')); ?></span></a></li>
                        <?php if(auth()->user()->role == 'admin'): ?>
                            <li><a class="m-link <?php if(request()->is('expense')): ?> active <?php endif; ?>"
                                    href="<?php echo e(url('expense')); ?>"><i class="icofont-money-bag fs-5"></i>
                                    <span><?php echo e(__('pages.expense')); ?></span></a></li>
                        <?php endif; ?>


                        <?php if(auth()->user()->role == 'admin'): ?>
                            <li><a class="m-link <?php if(request()->is('safe')): ?> active <?php endif; ?>"
                                    href="<?php echo e(url('safe')); ?>"><i class="icofont-bank fs-5"></i> <span><?php echo e(__('pages.balanceSheet')); ?></span></a></li>
                        <?php endif; ?>

                        <?php if(auth()->user()->role == 'admin'): ?>
                            <li class="collapsed">
                                <a class="m-link <?php if(request()->is('users') ||
                                        request()->is('master') ||
                                        request()->is('customs') ||
                                        request()->is('roles') ||
                                        request()->is('settings')): ?> active <?php endif; ?>"
                                    data-bs-toggle="collapse" data-bs-target="#form" href="#">
                                    <i class="icofont-ui-settings fs-5"></i> <span><?php echo e(__('pages.configurations')); ?></span><span
                                        class="arrow icofont-rounded-down ms-auto text-end fs-5"></span>
                                </a>
                                <!-- Menu: Sub menu ul -->
                                <ul class="sub-menu collapse <?php if(request()->is('users') ||
                                        request()->is('master') ||
                                        request()->is('customs') ||
                                        request()->is('roles') ||
                                        request()->is('settings')): ?> show <?php endif; ?>"
                                    id="form">
                                    <li><a class="ms-link <?php if(request()->is('users')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('users')); ?>"><?php echo e(__('pages.administrators')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('master')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('master')); ?>">Master</a></li>
                                    <li><a class="m-link <?php if(request()->is('currencies')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('currencies')); ?>"><?php echo e(__('pages.currencies')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('consignee')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('consignee')); ?>"><?php echo e(__('pages.consignees')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('notify-party')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('notify-party')); ?>"><?php echo e(__('pages.notify_parties')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('customer-categories')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('customer-categories')); ?>"><?php echo e(__('pages.customer_categories')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('expense-categories')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('expense-categories')); ?>"><?php echo e(__('pages.expense_categories')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('customs')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('customs')); ?>"><?php echo e(__('pages.customs')); ?></a></li>
                                    <li><a class="m-link <?php if(request()->is('quotations')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('quotations')); ?>"><?php echo e(__('pages.quotations')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('roles')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('roles')); ?>"><?php echo e(__('pages.roles')); ?></a></li>
                                    <li><a class="ms-link <?php if(request()->is('settings')): ?> active <?php endif; ?>"
                                            href="<?php echo e(url('settings')); ?>"><?php echo e(__('pages.system_settings')); ?></a></li>
                                    
                                </ul>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </nav>
    </div>

</div>


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('change-password')); ?>" id="changePasswordForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('POST'); ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 py-2">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <div class="form-group pass_show">
                                    <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <div class="form-group pass_show">
                                    <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirm Password</label>
                                <div class="form-group pass_show">
                                    <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" placeholder="Confirm new password">
                                </div>
                            </div>

                            <div id="password-change-message" class="text-center"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white btn-elp btn-outline-dark" data-bs-dismiss="modal">Close</button>
                    <button  class="btn btn-white btn-modal btn-outline-dark ms-auto">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/layouts/navbar2.blade.php ENDPATH**/ ?>