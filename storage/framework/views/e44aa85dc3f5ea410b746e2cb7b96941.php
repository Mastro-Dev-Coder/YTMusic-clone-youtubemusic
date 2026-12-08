<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => __('Admin Panel') . ' - ' . config('app.name'),
    'headerTitle' => __('Admin Panel'),
    'headerSubtitle' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => __('Admin Panel') . ' - ' . config('app.name'),
    'headerTitle' => __('Admin Panel'),
    'headerSubtitle' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?></title>
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">

    <?php if(config('app.favicon')): ?>
    <link rel="icon" type="image/png" sizes="32x32" href="/storage/<?php echo e(config('app.favicon')); ?>">
    <link rel="apple-touch-icon" href="/storage/<?php echo e(config('app.favicon')); ?>">
    <?php else: ?>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ef4444'><path d='M9 18V5l12-2v13'/><circle cx='6' cy='18' r='3'/><circle cx='18' cy='16' r='3'/></svg>">
    <?php endif; ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/admin.js']); ?>
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; z-index: 50;
            width: 240px;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-sidebar.collapsed { width: 72px; }
        .admin-main {
            flex: 1; display: flex; flex-direction: column; min-height: 100vh;
            margin-left: 240px;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-main.sidebar-collapsed { margin-left: 72px; }
        @media (max-width: 767px) {
            .admin-sidebar { transform: translateX(-100%); width: 260px; }
            .admin-sidebar.mobile-open { transform: translateX(0); }
            .admin-main, .admin-main.sidebar-collapsed { margin-left: 0 !important; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-zinc-950 text-white antialiased">
    <div class="admin-layout">

        
        <aside class="admin-sidebar bg-zinc-900 border-r border-zinc-800/50 flex flex-col overflow-hidden">

            
            <div class="h-16 flex items-center border-b border-zinc-800/50 flex-shrink-0 px-5">
                <a href="/admin" class="flex items-center gap-3 min-w-0">
                    <?php if(config('app.logo')): ?>
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <img src="/storage/<?php echo e(config('app.logo')); ?>" class="w-full h-full object-contain" alt="<?php echo e(config('app.name')); ?>">
                    </div>
                    <?php else: ?>
                    <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-red-500/20">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => '18','class' => 'text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => '18','class' => 'text-white']); ?>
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
                    <div class="overflow-hidden whitespace-nowrap transition-all duration-300">
                        <span class="text-lg font-bold bg-gradient-to-r from-white to-zinc-300 bg-clip-text text-transparent"><?php echo e(config('app.name')); ?></span>
                        <span class="block text-[10px] text-red-400 font-semibold uppercase tracking-widest -mt-0.5"><?php echo e(__('Admin Panel')); ?></span>
                    </div>
                </a>
            </div>

            
            <nav class="flex-1 py-4 px-2 overflow-y-auto overflow-x-hidden">

                
                <div class="mb-1 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest"><?php echo e(__('Main')); ?></span>
                </div>
                <a href="/admin" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group mb-1 px-3 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-zinc-800/60 text-white' : ''); ?>">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'dashboard','size' => '22','class' => ''.e(request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'dashboard','size' => '22','class' => ''.e(request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                    <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Dashboard')); ?></span>
                </a>

                
                <div class="mt-6 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest"><?php echo e(__('Content')); ?></span>
                </div>
                <div class="space-y-0.5">
                    <a href="/admin/artists" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.artists.*') ? 'bg-zinc-800/60 text-white' : ''); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'users-group','size' => '22','class' => ''.e(request()->routeIs('admin.artists.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'users-group','size' => '22','class' => ''.e(request()->routeIs('admin.artists.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Artists')); ?></span>
                    </a>
                    <a href="/admin/albums" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.albums.*') ? 'bg-zinc-800/60 text-white' : ''); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'album','size' => '22','class' => ''.e(request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'album','size' => '22','class' => ''.e(request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Albums')); ?></span>
                    </a>
                    <a href="/admin/tracks" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.tracks.*') ? 'bg-zinc-800/60 text-white' : ''); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => '22','class' => ''.e(request()->routeIs('admin.tracks.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => '22','class' => ''.e(request()->routeIs('admin.tracks.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Tracks')); ?></span>
                    </a>
                    <a href="/admin/genres" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.genres.*') ? 'bg-zinc-800/60 text-white' : ''); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'list','size' => '22','class' => ''.e(request()->routeIs('admin.genres.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'list','size' => '22','class' => ''.e(request()->routeIs('admin.genres.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Genres')); ?></span>
                    </a>
                </div>

                
                <div class="mt-6 px-1">
                    <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest"><?php echo e(__('Settings')); ?></span>
                </div>
                <div class="space-y-0.5">
                    <div data-settings-group class="<?php echo e(request()->routeIs('admin.settings.*') ? 'bg-zinc-800/40 rounded-xl' : ''); ?>">
                        <button data-settings-toggle onclick="toggleSettings(this)"
                            class="flex items-center gap-3 h-10 w-full rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.settings.*') ? 'text-white' : ''); ?>">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'settings','size' => '22','class' => ''.e(request()->routeIs('admin.settings.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'settings','size' => '22','class' => ''.e(request()->routeIs('admin.settings.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                            <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300 flex-1 text-left"><?php echo e(__('Settings')); ?></span>
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'round-alt-arrow-down','size' => '16','class' => 'transition-transform duration-200','dataSettingsChevron' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'round-alt-arrow-down','size' => '16','class' => 'transition-transform duration-200','data-settings-chevron' => true]); ?>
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
                        </button>
                        <div data-settings-submenu class="ml-3 space-y-0.5 border-l border-zinc-700/30 pl-3 mt-0.5 <?php echo e(request()->routeIs('admin.settings.*') ? '' : 'hidden'); ?>">
                            <a href="/admin/settings/general" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.general') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                                <?php echo e(__('General')); ?>

                            </a>
                            <a href="/admin/settings/seo" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.seo') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                                <?php echo e(__('SEO')); ?>

                            </a>
                            <a href="/admin/settings/branding" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.branding') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                                <?php echo e(__('Branding')); ?>

                            </a>
                            <a href="/admin/settings/features" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.features') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                                <?php echo e(__('Features')); ?>

                            </a>
                        </div>
                    </div>
                </div>

                
                <div class="mt-6 pt-5 border-t border-zinc-800/50">
                    <a href="/" class="flex items-center gap-3 h-10 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alt-arrow-left','size' => '22','class' => 'group-hover:text-white flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alt-arrow-left','size' => '22','class' => 'group-hover:text-white flex-shrink-0']); ?>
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
                        <span class="text-sm font-medium whitespace-nowrap overflow-hidden transition-all duration-300"><?php echo e(__('Back to Site')); ?></span>
                    </a>
                </div>
            </nav>

            
            <?php if(auth()->guard()->check()): ?>
            <div class="border-t border-zinc-800/50 flex-shrink-0 p-3">
                <div class="flex items-center gap-3 py-2 rounded-xl hover:bg-zinc-800/60 transition-all cursor-pointer px-2">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold flex-shrink-0 ring-2 ring-zinc-700/50 overflow-hidden">
                        <?php if(auth()->user()->avatar): ?>
                        <img src="/storage/<?php echo e(auth()->user()->avatar); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                        <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                        <?php endif; ?>
                    </div>
                    <div class="overflow-hidden transition-all duration-300 min-w-0">
                        <p class="text-sm font-medium text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-[10px] text-zinc-500 truncate"><?php echo e(__('Administrator')); ?></p>
                    </div>
                    <div class="flex-shrink-0">
                        <form method="POST" action="/logout">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-zinc-600 hover:text-red-400 transition-colors p-1 rounded-lg hover:bg-zinc-700/50" title="<?php echo e(__('Sign Out')); ?>">
                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'logout','size' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'logout','size' => '18']); ?>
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
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </aside>

        <div class="admin-mobile-overlay fixed inset-0 bg-black/60 z-40 md:hidden" style="display:none"></div>

        
        <div class="admin-main">

            
            <header class="sticky top-0 z-30 bg-zinc-950/80 backdrop-blur-2xl border-b border-zinc-800/40 h-16 flex items-center px-4 md:px-6 flex-shrink-0">
                <button class="admin-toggle-sidebar w-9 h-9 rounded-xl bg-zinc-800/50 flex items-center justify-center text-zinc-400 hover:text-white hover:bg-zinc-700/60 transition-all duration-200 mr-4 flex-shrink-0">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'menu-2','size' => '20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu-2','size' => '20']); ?>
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
                </button>
                <?php
                $pageIcon = match(true) {
                    request()->routeIs('admin.dashboard') => 'dashboard',
                    request()->routeIs('admin.artists.*') => 'users-group',
                    request()->routeIs('admin.albums.*') => 'album',
                    request()->routeIs('admin.tracks.*') => 'music-note',
                    request()->routeIs('admin.genres.*') => 'list',
                    request()->routeIs('admin.settings.features') => 'compass',
                    request()->routeIs('admin.settings.*') => 'settings',
                    default => 'home',
                };
                ?>
                <div class="w-9 h-9 bg-red-500/10 rounded-xl flex items-center justify-center mr-3 flex-shrink-0 border border-red-500/20">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $pageIcon,'size' => '18','class' => 'text-red-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pageIcon),'size' => '18','class' => 'text-red-400']); ?>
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
                <div class="flex-1 min-w-0">
                    <h1 class="text-sm font-bold text-white truncate"><?php echo e($headerTitle); ?></h1>
                    <?php if($headerSubtitle): ?>
                    <p class="text-xs text-zinc-500 mt-0.5 truncate"><?php echo e($headerSubtitle); ?></p>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    
                    <div class="flex items-center gap-0.5 mr-2">
                        <a href="/language/en" class="flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs transition-colors <?php echo e(app()->getLocale() === 'en' ? 'bg-zinc-800/80 text-white' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40'); ?>"><span>🇬🇧</span></a>
                        <a href="/language/it" class="flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs transition-colors <?php echo e(app()->getLocale() === 'it' ? 'bg-zinc-800/80 text-white' : 'text-zinc-500 hover:text-zinc-300 hover:bg-zinc-800/40'); ?>"><span>🇮🇹</span></a>
                    </div>
                    
                    <?php if(auth()->guard()->check()): ?>
                    <a href="/admin" class="flex items-center gap-2 py-1 pl-1.5 pr-3 rounded-full hover:bg-zinc-800/60 transition-all">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-xs font-bold overflow-hidden">
                            <?php if(auth()->user()->avatar): ?>
                            <img src="/storage/<?php echo e(auth()->user()->avatar); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                            <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                            <?php endif; ?>
                        </div>
                        <span class="text-sm text-zinc-300 font-medium hidden sm:inline"><?php echo e(auth()->user()->name); ?></span>
                    </a>
                    <?php endif; ?>
                    <?php echo e($headerActions ?? ''); ?>

                </div>
            </header>

            
            <main class="flex-1 overflow-y-auto">
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/components/admin-layout.blade.php ENDPATH**/ ?>