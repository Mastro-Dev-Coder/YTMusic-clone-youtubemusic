<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-zinc-950 text-white antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md p-8">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-2 mb-4">
                <?php if(config('app.logo')): ?>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center overflow-hidden">
                    <img src="/storage/<?php echo e(config('app.logo')); ?>" class="w-full h-full object-contain" alt="<?php echo e(config('app.name')); ?>">
                </div>
                <?php else: ?>
                <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => '24','class' => 'text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => '24','class' => 'text-white']); ?>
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
                <?php endif; ?>
                <span class="text-xl font-bold"><?php echo e(config('app.name')); ?></span>
            </a>
            <h1 class="text-2xl font-bold">Create account</h1>
            <p class="text-zinc-400 text-sm mt-1">Start your music journey</p>
        </div>

        <?php if($errors->any()): ?>
        <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="text-red-400 text-sm"><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="/register" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">Name</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="Your name">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="you@example.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500/50 focus:border-transparent transition-all"
                       placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-white text-black font-semibold py-3 rounded-full hover:bg-zinc-200 transition-colors">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-zinc-500 mt-6">
            Already have an account?
            <a href="/login" class="text-white hover:underline">Sign in</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\auth\register.blade.php ENDPATH**/ ?>