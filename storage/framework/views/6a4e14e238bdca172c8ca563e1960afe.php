<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
</head>

<body class="bg-zinc-950 text-white antialiased min-h-screen flex flex-col">
    
    <div class="flex-1 flex items-center justify-center p-8">
        <div class="text-center max-w-2xl">
            <div
                class="w-20 h-20 bg-red-500 rounded-3xl flex items-center justify-center mx-auto mb-8 animate-pulse-glow">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => '40','class' => 'text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => '40','class' => 'text-white']); ?>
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
            <h1 class="text-5xl md:text-7xl font-bold mb-4">
                <span class="gradient-text"><?php echo e(config('app.name')); ?></span>
            </h1>
            <p class="text-zinc-400 text-lg mb-8"><?php echo e(config('app.tagline', 'Your music, your way')); ?></p>
            <div class="flex items-center justify-center gap-4">
                <?php if(auth()->guard()->check()): ?>
                    <a href="/"
                        class="bg-white text-black font-semibold px-8 py-3 rounded-full hover:bg-zinc-200 transition-colors">
                        Open Player
                    </a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="/admin"
                            class="border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-medium px-8 py-3 rounded-full transition-colors">
                            Admin Panel
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/login"
                        class="bg-white text-black font-semibold px-8 py-3 rounded-full hover:bg-zinc-200 transition-colors">
                        Get Started
                    </a>
                    <a href="/browse"
                        class="border border-zinc-700 hover:border-zinc-500 text-zinc-300 font-medium px-8 py-3 rounded-full transition-colors">
                        Browse Music
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <footer class="border-t border-zinc-800/50 p-6 text-center">
        <p class="text-xs text-zinc-600"><?php echo e(config('app.name')); ?> &copy; <?php echo e(date('Y')); ?> &middot; Built with Laravel
        </p>
    </footer>
</body>

</html>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\welcome.blade.php ENDPATH**/ ?>