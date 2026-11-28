<!doctype html>
<html class="no-js" lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>::<?php echo e($settings->app_name); ?>:: Signin</title>
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon"> <!-- Favicon-->

    <!-- project css file  -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/timetracker.style.min.css')); ?>">
    <style>
        #appname {
            text-align: center;
            flex-grow: 1;
        }
    </style>
</head>
<body>
    <div id="timetracker-layout" class="theme-mist">

        <!-- main body area -->
        <div class="main p-2 py-3 p-xl-5">

            <!-- Body: Header -->
            <div class="container-xxl">
                <!-- header rightbar icon -->
                <div class="row align-items-center justify-content-center"> <!-- Added justify-content-center -->
                  <div class="col text-center"> <!-- Added text-center class -->
                    <a href="<?php echo e(url('/login')); ?>" class="d-flex align-items-center justify-content-center"> <!-- Added justify-content-center -->
                      <img src="<?php echo e(asset('assets/images/'.$settings->logo)); ?>" style="width: 120px; height: 90px;" class="px-3" alt="">
                      <h3 class="mb-0 mt-1 mx-2 py-1"><?php echo e($settings->app_name); ?></h3>
                    </a>
                  </div>
                </div>
              </div>

            <!-- Body: Body -->
            <div class="body d-flex p-0 p-md-2 p-xl-1">
                <div class="container-xxl">
                    <div class="row g-0 border border-secondary rounded-3 mt-2 mt-md-0">
                        <div class="col-lg-12 d-flex justify-content-center align-items-center auth-h100 bg-secondary py-2 py-md-0">
                            <div class="d-flex flex-column p-2">
                                <h1>Account Login</h1>
                                <span>Welcome back! <br> Log In to the system with your Email Address</span>
                                <div class="tab-content mt-4 mb-3">
                                    <div class="tab-pane fade show active" id="Email">
                                        <div class="card">
                                            <div class="card-body p-4">
                                                <!-- Session Status -->
                                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]]); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                                                <!-- Validation Errors -->
                                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.auth-validation-errors','data' => ['class' => 'mb-4','style' => 'color:red','errors' => $errors]]); ?>
<?php $component->withName('auth-validation-errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['class' => 'mb-4','style' => 'color:red','errors' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                                                <form method="POST" action="<?php echo e(route('login')); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <div class="mb-3">
                                                        <label class="form-label fs-6">Email Address</label>
                                                        <input type="email" id="email" name="email" class="form-control" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fs-6">Password</label>
                                                        <input type="password"
                                                        name="password"
                                                        required autocomplete="current-password" class="form-control">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary text-uppercase py-2 fs-5 w-100 mt-2">Sign in</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a href="auth-password-reset.html" title="#" class="text-primary text-decoration-underline">Forgot Password?</a>
                                
                            </div>
                        </div>

                    </div> <!-- End Row -->

                </div>
            </div>

        </div>

    </div>

    <!-- Jquery Core Js -->
    <script src="<?php echo e(asset('assets/bundles/libscripts.bundle.js')); ?>"></script>

    <!-- Jquery Page Js -->
    <script src="<?php echo e(asset('js/template.js')); ?>"></script>
</body>
</html>
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/auth/login.blade.php ENDPATH**/ ?>