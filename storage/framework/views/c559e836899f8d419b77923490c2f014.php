
<aside class="fixed top-0 left-0 h-full z-50 flex flex-col bg-zinc-900 border-r border-zinc-800/50 transition-all duration-300 ease-in-out overflow-hidden"
       :class="sidebarOpen ? 'w-[240px]' : 'w-[72px]'">

    
    <div class="h-16 flex items-center border-b border-zinc-800/50 flex-shrink-0"
         :class="sidebarOpen ? 'px-5' : 'px-0 justify-center'">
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
            <template x-if="sidebarOpen">
                <div class="whitespace-nowrap">
                    <span class="text-lg font-bold bg-gradient-to-r from-white to-zinc-300 bg-clip-text text-transparent"><?php echo e(config('app.name')); ?></span>
                    <span class="block text-[10px] text-red-400 font-semibold uppercase tracking-widest -mt-0.5">Admin Panel</span>
                </div>
            </template>
        </a>
    </div>

    
    <nav class="flex-1 py-4 overflow-y-auto overflow-x-hidden"
         :class="sidebarOpen ? 'px-3' : 'px-2'">

        
        <template x-if="sidebarOpen">
            <div class="mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">Main</span>
            </div>
        </template>
        <div class="space-y-1">
            <a href="/admin" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-zinc-800/60 text-white' : ''); ?>"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'home','size' => '22','class' => ''.e(request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'home','size' => '22','class' => ''.e(request()->routeIs('admin.dashboard') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Dashboard</span>
                </template>
            </a>
        </div>

        
        <template x-if="sidebarOpen">
            <div class="mt-6 mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">Content</span>
            </div>
        </template>
        <div class="space-y-1" :class="sidebarOpen ? 'mt-2' : 'mt-6'">
            <a href="/admin/artists" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group <?php echo e(request()->routeIs('admin.artists.*') ? 'bg-zinc-800/60 text-white' : ''); ?>"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Artists</span>
                </template>
            </a>
            <a href="/admin/albums" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group <?php echo e(request()->routeIs('admin.albums.*') ? 'bg-zinc-800/60 text-white' : ''); ?>"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'disc','size' => '22','class' => ''.e(request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'disc','size' => '22','class' => ''.e(request()->routeIs('admin.albums.*') ? 'text-red-400' : 'group-hover:text-white').' flex-shrink-0']); ?>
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Albums</span>
                </template>
            </a>
            <a href="/admin/tracks" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group <?php echo e(request()->routeIs('admin.tracks.*') ? 'bg-zinc-800/60 text-white' : ''); ?>"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Tracks</span>
                </template>
            </a>
            <a href="/admin/genres" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group <?php echo e(request()->routeIs('admin.genres.*') ? 'bg-zinc-800/60 text-white' : ''); ?>"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Genres</span>
                </template>
            </a>
        </div>

        
        <template x-if="sidebarOpen">
            <div class="mt-6 mb-2 px-1">
                <span class="text-[10px] font-semibold text-zinc-600 uppercase tracking-widest">Settings</span>
            </div>
        </template>
        <div class="space-y-1" :class="sidebarOpen ? 'mt-2' : 'mt-6'">
            <template x-if="sidebarOpen">
                <div class="<?php echo e(request()->routeIs('admin.settings.*') ? 'bg-zinc-800/40 rounded-xl' : ''); ?>">
                    <a href="/admin/settings/general" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-3 <?php echo e(request()->routeIs('admin.settings.*') ? 'text-white' : ''); ?>">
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
                        <span class="text-sm font-medium whitespace-nowrap">Settings</span>
                    </a>
                    <div class="ml-3 space-y-0.5 border-l border-zinc-700/30 pl-3">
                        <a href="/admin/settings/general" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.general') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                            General
                        </a>
                        <a href="/admin/settings/seo" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.seo') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                            SEO
                        </a>
                        <a href="/admin/settings/branding" class="flex items-center gap-3 h-9 rounded-lg text-zinc-500 hover:text-white hover:bg-zinc-800/40 transition-all duration-200 group px-3 text-sm <?php echo e(request()->routeIs('admin.settings.branding') ? 'text-red-400 bg-zinc-800/30' : ''); ?>">
                            Branding
                        </a>
                    </div>
                </div>
            </template>
            <template x-if="!sidebarOpen">
                <a href="/admin/settings/general" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group px-0 justify-center <?php echo e(request()->routeIs('admin.settings.*') ? 'bg-zinc-800/60 text-white' : ''); ?>">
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
                </a>
            </template>
        </div>

        
        <div class="mt-6 pt-6 border-t border-zinc-800/50 space-y-1">
            <a href="/" class="flex items-center gap-3 py-2.5 rounded-xl text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all duration-200 group"
               :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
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
                <template x-if="sidebarOpen">
                    <span class="text-sm font-medium whitespace-nowrap">Back to Site</span>
                </template>
            </a>
        </div>
    </nav>

    
    <?php if(auth()->guard()->check()): ?>
    <div class="border-t border-zinc-800/50 flex-shrink-0 transition-all duration-300"
         :class="sidebarOpen ? 'p-3' : 'p-2'">
        <div class="flex items-center gap-3 py-2 rounded-xl hover:bg-zinc-800/60 transition-all cursor-pointer group"
             :class="sidebarOpen ? 'px-2' : 'px-0 justify-center'">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold flex-shrink-0 ring-2 ring-zinc-700/50 overflow-hidden">
                <?php if(auth()->user()->avatar): ?>
                <img src="/storage/<?php echo e(auth()->user()->avatar); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                <?php endif; ?>
            </div>
            <template x-if="sidebarOpen">
                <div class="flex items-center gap-2 min-w-0 flex-1">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-[10px] text-zinc-500 truncate">Administrator</p>
                    </div>
                    <form method="POST" action="/logout" class="flex-shrink-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-zinc-600 hover:text-red-400 transition-colors p-1 rounded-lg hover:bg-zinc-700/50" title="Sign Out">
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
            </template>
        </div>
    </div>
    <?php endif; ?>
</aside>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\components\admin-sidebar.blade.php ENDPATH**/ ?>