<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="مشتری‌یار، سامانه فارسی مدیریت مشتریان، پیگیری‌ها، کارها و ارتباطات کسب‌وکارها">
    <meta name="robots" content="noindex,nofollow">
    <title><?php echo e($pageTitle ?? config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="min-h-screen">
        <?php echo e($slot ?? ''); ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH /home/ayarproi/moshtariyar/resources/views/layouts/app.blade.php ENDPATH**/ ?>