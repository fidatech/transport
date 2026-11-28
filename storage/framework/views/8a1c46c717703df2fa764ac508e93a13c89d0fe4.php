<!-- sidebar -->
<div class="sidebar px-4 py-4 py-md-5 me-0">
    <div class="d-flex flex-column h-100">

        <a href="<?php echo e(url('/')); ?>" class="mb-0 brand-icon">
            <span class="logo-icon" style="width: 100%;">
              <img src="<?php echo e(asset('assets/images/'.$settings->logo)); ?>" style="width: 150px; height: 105px; align:center" alt="">
            </span>
          </a>

        <!-- Menu: main ul -->
        <ul class="menu-list flex-grow-1 mt-3">
            <li><a class="m-link <?php if(request()->is('/')): ?> active <?php endif; ?>" href="<?php echo e(url('/')); ?>"><i class="icofont-home fs-5"></i> <span><?php echo e(__('pages.dashboard')); ?></span></a></li>
            
            <li><a class="m-link <?php if(request()->is('customers')): ?> active <?php endif; ?>" href="<?php echo e(url('customers')); ?>"><i class="icofont-ui-user-group fs-5"></i> <span><?php echo e(__('pages.customers')); ?></span></a></li>
            <li><a class="m-link <?php if(request()->is('containers')): ?> active <?php endif; ?>" href="<?php echo e(url('containers')); ?>"><i class="icofont-truck-loaded fs-5"></i> <span><?php echo e(__('pages.containers')); ?></span></a></li>
            <li><a class="m-link <?php if(request()->is('containers-tracking')): ?> active <?php endif; ?>" href="<?php echo e(url('containers-tracking')); ?>"><i class="icofont-truck-loaded fs-5"></i> <span><?php echo e(__('pages.containers_tracking')); ?></span></a></li>
            <?php if(auth()->user()->role == 'admin'): ?>
            <li><a class="m-link <?php if(request()->is('payments')): ?> active <?php endif; ?>" href="<?php echo e(url('payments')); ?>"><i class="icofont-pay fs-5"></i> <span><?php echo e(__('pages.payments')); ?></span></a></li>
            <li><a class="m-link <?php if(request()->is('agents')): ?> active <?php endif; ?>" href="<?php echo e(url('agents')); ?>"><i class="icofont-people fs-5"></i> <span><?php echo e(__('pages.agents')); ?></span></a></li>
            <li><a class="m-link <?php if(request()->is('routes')): ?> active <?php endif; ?>" href="<?php echo e(url('routes')); ?>"><i class="icofont-airplane-alt fs-5"></i> <span><?php echo e(__('pages.routes')); ?></span></a></li>
            <?php endif; ?>
            <li><a class="m-link <?php if(request()->is('warehouse')): ?> active <?php endif; ?>" href="<?php echo e(url('warehouse')); ?>"><i class="icofont-ui-home fs-5"></i> <span><?php echo e(__('pages.warehouse')); ?></span></a></li>
            <?php if(auth()->user()->role == 'admin'): ?>
            <li><a class="m-link <?php if(request()->is('expense')): ?> active <?php endif; ?>" href="<?php echo e(url('expense')); ?>"><i class="icofont-money-bag fs-5"></i> <span><?php echo e(__('pages.expense')); ?></span></a></li>
            <?php endif; ?>

            
            <?php if(auth()->user()->role == 'admin'): ?>
            <li><a class="m-link <?php if(request()->is('debitors')): ?> active <?php endif; ?>" href="<?php echo e(url('debitors')); ?>"><i class="icofont-dollar-minus fs-5"></i> <span><?php echo e(__('pages.debitors')); ?></span></a></li>
            <li><a class="m-link <?php if(request()->is('safe')): ?> active <?php endif; ?>" href="<?php echo e(url('safe')); ?>"><i class="icofont-bank fs-5"></i> <span><?php echo e(__('pages.balanceSheet')); ?></span></a></li>
            <?php endif; ?>

            <?php if(auth()->user()->role == 'admin'): ?>
            <li class="collapsed">
                <a class="m-link <?php if(request()->is('users') || request()->is('master') || request()->is('customs') || request()->is('roles') || request()->is('settings')): ?> active <?php endif; ?>" data-bs-toggle="collapse" data-bs-target="#form" href="#">
                    <i class="icofont-ui-settings fs-5"></i> <span><?php echo e(__('pages.configurations')); ?></span><span class="arrow icofont-rounded-down ms-auto text-end fs-5"></span>
                </a>
                <!-- Menu: Sub menu ul -->
                <ul class="sub-menu collapse <?php if(request()->is('users') || request()->is('master') || request()->is('customs') || request()->is('roles') || request()->is('settings')): ?> show <?php endif; ?>" id="form">
                    <li><a class="ms-link <?php if(request()->is('users')): ?> active <?php endif; ?>" href="<?php echo e(url('users')); ?>"><?php echo e(__('pages.administrators')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('master')): ?> active <?php endif; ?>" href="<?php echo e(url('master')); ?>"><?php echo e(__('pages.master')); ?></a></li>
                    <li><a class="m-link <?php if(request()->is('currencies')): ?> active <?php endif; ?>" href="<?php echo e(url('currencies')); ?>"><?php echo e(__('pages.currencies')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('consignee')): ?> active <?php endif; ?>" href="<?php echo e(url('consignee')); ?>"><?php echo e(__('pages.consignees')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('notify-party')): ?> active <?php endif; ?>" href="<?php echo e(url('notify-party')); ?>"><?php echo e(__('pages.notify_parties')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('customer-categories')): ?> active <?php endif; ?>" href="<?php echo e(url('customer-categories')); ?>"><?php echo e(__('pages.customer_categories')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('expense-categories')): ?> active <?php endif; ?>" href="<?php echo e(url('expense-categories')); ?>"><?php echo e(__('pages.expense_categories')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('customs')): ?> active <?php endif; ?>" href="<?php echo e(url('customs')); ?>"><?php echo e(__('pages.customs')); ?></a></li>
                    <li><a class="m-link <?php if(request()->is('quotations')): ?> active <?php endif; ?>" href="<?php echo e(url('quotations')); ?>"><?php echo e(__('pages.quotations')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('roles')): ?> active <?php endif; ?>" href="<?php echo e(url('roles')); ?>"><?php echo e(__('pages.roles')); ?></a></li>
                    <li><a class="ms-link <?php if(request()->is('settings')): ?> active <?php endif; ?>" href="<?php echo e(url('settings')); ?>"><?php echo e(__('pages.system_settings')); ?></a></li>
                    
                </ul>
            </li>
            <?php endif; ?>
        </ul>

        <!-- Menu: menu collepce btn -->
        <button type="button" class="btn btn-link sidebar-mini-btn text-light">
            <span class="ms-2"><i class="icofont-bubble-right"></i></span>
        </button>

    </div>
</div>
<!-- main body area -->
<div class="main px-lg-4 px-md-4">
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>