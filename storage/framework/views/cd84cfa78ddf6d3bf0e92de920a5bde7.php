<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Radio - '.e(config('app.name')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Radio - '.e(config('app.name')).'']); ?>
<div class="p-4 md:p-6 lg:p-8 space-y-10 animate-fade-in pb-32">

    
    <section class="relative overflow-hidden rounded-3xl p-8 md:p-10 lg:p-12 border border-white/5" style="background: linear-gradient(135deg, #7f1d1d20, #1a1a2e15)">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="relative">
            <span class="text-xs font-semibold text-red-400 uppercase tracking-widest">Radio</span>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mt-2">Radio Stations</h1>
            <p class="text-zinc-400 mt-2 max-w-xl text-sm">Listen to curated radio stations based on your favorite genres and moods.</p>
        </div>
    </section>

    
    <?php $__currentLoopData = $stations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $station): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($station['tracks']->count()): ?>
        <section>
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: <?php echo e($station['genre']->color); ?>20;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="color: <?php echo e($station['genre']->color); ?>;">
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" opacity=".5"/>
                            <path d="M12 9v3l1.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-white tracking-tight"><?php echo e($station['genre']->name); ?></h2>
                </div>
                <a href="/genre/<?php echo e($station['genre']->slug); ?>" class="text-sm text-zinc-400 hover:text-white transition-colors">View all</a>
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
                <?php $__currentLoopData = $station['tracks']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php if($topArtists->count()): ?>
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">Popular Artists</h2>
            <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">Show all</a>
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
            <?php $__currentLoopData = $topArtists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $artist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="width:180px;min-width:180px;max-width:180px;" class="px-2 pb-4">
                <?php if (isset($component)) { $__componentOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf423fa8aa89d0318cd1e1cf0cdf6ec94 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.artist-card','data' => ['artist' => $artist]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('artist-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['artist' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($artist)]); ?>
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

    
    <?php if($trendingTracks->count()): ?>
    <section>
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">Trending Now</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            <?php $__currentLoopData = $trendingTracks->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $td = json_encode([
                        'id' => $track->id, 'title' => $track->title, 'artist' => $track->artist->name,
                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                        'file_path' => $track->file_path, 'duration' => $track->duration,
                        'duration_formatted' => $track->duration_formatted, 'is_explicit' => $track->is_explicit,
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    $tc = $track->cover ?? ($track->album?->cover ?? null);
                ?>
                <div data-track='<?php echo e($td); ?>' onclick="queueTrackFromCard(this)"
                    class="group flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[5%] cursor-pointer transition-all duration-200">
                    <span class="text-sm font-bold text-zinc-600 w-6 text-center <?php echo e($i < 3 ? 'text-red-400' : ''); ?>"><?php echo e($i + 1); ?></span>
                    <div class="w-10 h-10 rounded-lg overflow-hidden bg-zinc-800/60 flex-shrink-0 shadow-md">
                        <?php if($tc): ?>
                            <img src="<?php echo e(str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc)); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate group-hover:text-red-400 transition-colors"><?php echo e($track->title); ?></p>
                        <p class="text-xs text-zinc-400 truncate"><?php echo e($track->artist->name); ?></p>
                    </div>
                    <span class="text-xs text-zinc-500 font-medium tabular-nums"><?php echo e($track->duration_formatted); ?></span>
                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 group-hover:bg-white/20">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="text-white ml-0.5"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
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
<?php endif; ?><?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/radio.blade.php ENDPATH**/ ?>