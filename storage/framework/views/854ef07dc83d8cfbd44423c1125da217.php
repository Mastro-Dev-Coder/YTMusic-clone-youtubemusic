<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Complete</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8 text-center">
        <div class="w-20 h-20 bg-green-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','size' => '40','class' => 'text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','size' => '40','class' => 'text-white']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
        </div>
        <h1 class="text-3xl font-bold mb-2">Installation Complete!</h1>
        <p class="text-zinc-400 mb-8"><?php echo e(config('app.name')); ?> has been installed successfully. You can now start using your music platform.</p>

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 mb-6 text-left">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider mb-3">Admin Credentials</h2>
                <div class="space-y-2">
                    <p class="text-sm"><span class="text-zinc-500">Email:</span> <span class="font-mono"><?php echo e($admin_email); ?></span></p>
                    <p class="text-sm"><span class="text-zinc-500">Password:</span> <span class="font-mono"><?php echo e($admin_password); ?></span></p>
                </div>
            </div>

        <div class="flex flex-col gap-3">
            <a href="/" class="bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                Go to <?php echo e(config('app.name')); ?>

            </a>
            <a href="/admin" class="bg-zinc-800 text-white font-medium py-3 rounded-full hover:bg-zinc-700 transition-colors">
                Admin Dashboard
            </a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\installer\complete.blade.php ENDPATH**/ ?>