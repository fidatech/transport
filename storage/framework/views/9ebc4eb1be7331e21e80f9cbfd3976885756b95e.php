<!doctype html>
<html class="no-js" lang="<?php echo e(App::getLocale()); ?>" dir="<?php echo e(App::getLocale() == 'en' ? 'ltr' : 'rtl'); ?>">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> :: Transport Management System :: </title>
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon"> <!-- Favicon-->
    <!-- project css file  -->
    <link rel="stylesheet" href="<?php echo e(App::getLocale() == 'en' ? asset('assets/css/timetracker.style.min.css') : asset('assets/css/timetracker.style.rtl.min.css')); ?>">
    <link href="<?php echo e(asset('assets/bundles/select2/select2.min.css')); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?php echo $__env->yieldContent('styles'); ?>
    <link href="https://fonts.googleapis.com/css2?family=Lalezar&family=Noto+Kufi+Arabic:wght@100..900&family=Noto+Sans+Arabic:wght@100..900&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: "Noto Kufi Arabic", sans-serif;
                font-optical-sizing: auto;
                font-weight: normal;
                font-style: normal;
            }
        </style>
</head>
<body>

    <div id="timetracker-layout" class="theme-dark">
<?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/layouts/header.blade.php ENDPATH**/ ?>