<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configure - Installer</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-lg p-8">
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'settings','size' => '28','class' => 'text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'settings','size' => '28','class' => 'text-white']); ?>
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
            <h1 class="text-2xl font-bold">Configuration</h1>
            <p class="text-zinc-400 text-sm mt-1">Set up your application</p>
        </div>

        <form method="POST" action="/installer/install" class="space-y-6">
            <?php echo csrf_field(); ?>

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">Application</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">App Name</label>
                    <input type="text" name="app_name" value="<?php echo e(config('app.name', 'YT Music')); ?>" required
                           class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
            </div>

            <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">Admin Account</h2>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">Name</label>
                    <input type="text" name="admin_name" value="Admin" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">Email</label>
                    <input type="email" name="admin_email" value="admin@ytmusic.app" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">Password</label>
                    <input type="password" name="admin_password" required minlength="8" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5">Confirm Password</label>
                    <input type="password" name="admin_password_confirmation" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                </div>
            </div>

            <button type="submit" class="w-full bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                Install YT Music
            </button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/installer/configure.blade.php ENDPATH**/ ?>