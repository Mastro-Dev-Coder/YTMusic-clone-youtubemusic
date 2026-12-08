<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e(__('Profile')).' - '.e(config('app.name')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('Profile')).' - '.e(config('app.name')).'']); ?>
    <?php
        $heroColor = $featuredGenre['color'] ?? '#ef4444';
        $avatarUrl = $user->avatar ? asset('storage/' . $user->avatar) : null;
        $coverUrl = $coverUrl ?? null;
        $initial = strtoupper(substr($user->name, 0, 1));
    ?>

    <?php $__env->startPush('styles'); ?>
        <style>
            #main-header {
                background: transparent !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                transition: background 0.3s ease, backdrop-filter 0.3s ease !important;
            }
            #main-header.header-solid {
                background: rgba(9, 9, 11, 0.85) !important;
                backdrop-filter: blur(24px) !important;
                -webkit-backdrop-filter: blur(24px) !important;
            }
        </style>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var h = document.getElementById('main-header');
                if (!h) return;
                function u() { h.classList.toggle('header-solid', window.scrollY > 80); }
                window.addEventListener('scroll', u, { passive: true });
                u();
            });
        </script>
    <?php $__env->stopPush(); ?>

    
    <div class="relative -mt-16 mb-6 pt-52 md:pt-56">
        <?php if($coverUrl): ?>
            <div class="absolute inset-0">
                <img src="<?php echo e($coverUrl); ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/70 to-zinc-950/30"></div>
            </div>
        <?php else: ?>
            <div class="absolute inset-0 opacity-[0.12]"
                style="background: linear-gradient(135deg, <?php echo e($heroColor); ?> 0%, <?php echo e($heroColor); ?>88 40%, transparent 70%)">
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-zinc-950/30 to-zinc-950"></div>
        <?php endif; ?>

        <div class="relative px-4 md:px-6 lg:px-8 pb-6">
            <div class="flex items-end justify-between pt-8">
                <div class="flex items-end gap-5">
                    <div class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden ring-4 ring-white/[10%] shadow-2xl flex-shrink-0 -mb-12 md:-mb-14">
                        <?php if($avatarUrl): ?>
                            <img src="<?php echo e($avatarUrl); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-2xl md:text-4xl font-bold text-white"><?php echo e($initial); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0 pb-1">
                        <h1 class="text-2xl md:text-4xl font-bold text-white truncate drop-shadow-lg"><?php echo e($user->name); ?></h1>
                        <?php if($user->username): ?>
                            <p class="text-sm text-zinc-400 mt-0.5"><?php echo e('@'); ?><?php echo e($user->username); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="<?php echo e(route('profile.edit')); ?>"
                    class="flex-shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold bg-white text-black rounded-full px-4 py-2 hover:bg-zinc-200 shadow-lg transition-all mb-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 3a2.85 2.85 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <?php echo e(__('Profile Settings')); ?>

                </a>
            </div>
        </div>
    </div>

    
    <div class="px-4 md:px-6 lg:px-8 mt-14 md:mt-16 mb-10">
        <div class="flex items-center gap-6 md:gap-8 overflow-x-auto pb-1">
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($likedCount); ?></span>
                <span><?php echo e(__('Likes')); ?></span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($totalMinutesFormatted); ?></span>
                <span><?php echo e(__('minutes')); ?></span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($playlistCount); ?></span>
                <span><?php echo e(__('playlists')); ?></span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($topArtists->count() >= 10 ? '10' : $topArtists->count()); ?></span>
                <span><?php echo e(__('Artists')); ?></span>
            </div>
        </div>
    </div>

    
    <div class="px-4 md:px-6 lg:px-8 space-y-12 pb-10">

        
        <?php if($topPlayedTracks->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight"><?php echo e(__('Personal Mix')); ?></h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors"><?php echo e(__('Show all')); ?></a>
                </div>
                <?php if (isset($component)) { $__componentOriginalb2688852c5489493d0123e506be9de3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2688852c5489493d0123e506be9de3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.carousel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('carousel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php $__currentLoopData = $topPlayedTracks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <?php if (isset($component)) { $__componentOriginal9cb85898feef823771c26259f2c2d33b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9cb85898feef823771c26259f2c2d33b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.track-card','data' => ['track' => $track]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('track-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['track' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($track)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9cb85898feef823771c26259f2c2d33b)): ?>
<?php $attributes = $__attributesOriginal9cb85898feef823771c26259f2c2d33b; ?>
<?php unset($__attributesOriginal9cb85898feef823771c26259f2c2d33b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9cb85898feef823771c26259f2c2d33b)): ?>
<?php $component = $__componentOriginal9cb85898feef823771c26259f2c2d33b; ?>
<?php unset($__componentOriginal9cb85898feef823771c26259f2c2d33b); ?>
<?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $attributes = $__attributesOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__attributesOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $component = $__componentOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__componentOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
            </section>
        <?php endif; ?>

        
        <?php if($recentTracks->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight"><?php echo e(__('Recently Added')); ?></h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors"><?php echo e(__('Show all')); ?></a>
                </div>
                <?php if (isset($component)) { $__componentOriginalb2688852c5489493d0123e506be9de3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2688852c5489493d0123e506be9de3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.carousel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('carousel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php $__currentLoopData = $recentTracks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <?php if (isset($component)) { $__componentOriginal9cb85898feef823771c26259f2c2d33b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9cb85898feef823771c26259f2c2d33b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.track-card','data' => ['track' => $track]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('track-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['track' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($track)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9cb85898feef823771c26259f2c2d33b)): ?>
<?php $attributes = $__attributesOriginal9cb85898feef823771c26259f2c2d33b; ?>
<?php unset($__attributesOriginal9cb85898feef823771c26259f2c2d33b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9cb85898feef823771c26259f2c2d33b)): ?>
<?php $component = $__componentOriginal9cb85898feef823771c26259f2c2d33b; ?>
<?php unset($__componentOriginal9cb85898feef823771c26259f2c2d33b); ?>
<?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $attributes = $__attributesOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__attributesOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $component = $__componentOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__componentOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
            </section>
        <?php endif; ?>

        
        <?php if($topArtists->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight"><?php echo e(__('Top Artists')); ?></h2>
                </div>
                <?php if (isset($component)) { $__componentOriginalb2688852c5489493d0123e506be9de3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2688852c5489493d0123e506be9de3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.carousel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('carousel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                    <?php $__currentLoopData = $topArtists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                            <?php if (isset($component)) { $__componentOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.artist-card','data' => ['artist' => $item['artist']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('artist-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['artist' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['artist'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94)): ?>
<?php $attributes = $__attributesOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94; ?>
<?php unset($__attributesOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94)): ?>
<?php $component = $__componentOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94; ?>
<?php unset($__componentOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94); ?>
<?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $attributes = $__attributesOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__attributesOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2688852c5489493d0123e506be9de3b)): ?>
<?php $component = $__componentOriginalb2688852c5489493d0123e506be9de3b; ?>
<?php unset($__componentOriginalb2688852c5489493d0123e506be9de3b); ?>
<?php endif; ?>
            </section>
        <?php endif; ?>

        
        <?php if($topGenres->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-bold text-white tracking-tight"><?php echo e(__('Favorite Genres')); ?></h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = $topGenres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="/genre/<?php echo e($item['genre']->slug); ?>"
                            class="group inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full text-sm font-medium text-zinc-300 hover:text-white transition-all border border-white/[4%] hover:border-white/15"
                            style="background: linear-gradient(135deg, <?php echo e($item['genre']->color); ?>15, transparent);">
                            <span class="w-2 h-2 rounded-full group-hover:scale-125 transition-transform" style="background: <?php echo e($item['genre']->color); ?>"></span>
                            <?php echo e($item['genre']->name); ?>

                            <span class="text-xs text-zinc-600"><?php echo e($item['count']); ?> <?php echo e(__('tracks')); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?><?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/profile.blade.php ENDPATH**/ ?>