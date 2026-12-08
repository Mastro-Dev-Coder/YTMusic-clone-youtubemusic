<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => $track->title . ' - ' . config('app.name'),'bodyAttr' => 'data-track-page']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($track->title . ' - ' . config('app.name')),'body-attr' => 'data-track-page']); ?>
<div class="p-4 md:p-6 lg:p-8 space-y-6 animate-fade-in max-w-4xl">
    
    <section class="flex flex-col md:flex-row items-start gap-6 md:gap-10">
        
        <div class="w-full md:w-72 flex-shrink-0">
            <?php $tc = $track->cover ?? ($track->album?->cover ?? null); ?>
            <?php if($tc): ?>
            <img src="<?php echo e(str_starts_with($tc, 'http') ? $tc : '/storage/' . $tc); ?>"
                 alt="<?php echo e($track->title); ?>"
                 class="w-full aspect-square rounded-2xl object-cover shadow-2xl ring-2 ring-white/10 album-art">
            <?php else: ?>
            <div class="w-full aspect-square rounded-2xl bg-zinc-800/60 flex items-center justify-center shadow-2xl ring-2 ring-white/10">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => 80,'class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => 80,'class' => 'text-zinc-600']); ?>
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
        </div>

        
        <div class="flex-1 min-w-0 pt-2">
            <?php if($track->album && $track->album->type): ?>
            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-widest"><?php echo e($track->album->type); ?></span>
            <?php endif; ?>
            <h1 class="text-3xl md:text-5xl font-bold text-white mt-1 leading-tight"><?php echo e($track->title); ?></h1>

            <div class="flex items-center gap-2 mt-3 flex-wrap">
                <a href="/artist/<?php echo e($track->artist->slug); ?>" class="text-lg font-medium text-zinc-300 hover:text-white transition-colors"><?php echo e($track->artist->name); ?></a>
                <?php if($track->album): ?>
                <span class="text-zinc-600">·</span>
                <a href="/album/<?php echo e($track->album->slug); ?>" class="text-lg text-zinc-400 hover:text-white transition-colors"><?php echo e($track->album->title); ?></a>
                <?php endif; ?>
                <?php if($track->is_explicit): ?>
                <span class="bg-zinc-800 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded ml-1">E</span>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-4 mt-4 text-sm text-zinc-500">
                <span>
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','size' => 16,'class' => 'inline mr-1 -mt-0.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','size' => 16,'class' => 'inline mr-1 -mt-0.5']); ?>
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
                    <?php echo e($track->duration_formatted); ?>

                </span>
                <?php if($track->plays_count): ?>
                <span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="inline mr-1 -mt-0.5">
                        <path d="M22 12C22 12 18.3636 19 12 19C5.63636 19 2 12 2 12C2 12 5.63636 5 12 5C18.3636 5 22 12 22 12Z" stroke="currentColor" stroke-width="1.5" opacity="0.5"/>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    <?php echo e(number_format($track->plays_count)); ?> plays
                </span>
                <?php endif; ?>
            </div>

            
            <div class="flex items-center gap-3 mt-6">
                <button onclick="window.App.playTrack(<?php echo e(json_encode([
                    'id' => $track->id,
                    'title' => $track->title,
                    'artist' => $track->artist->name,
                    'cover' => $track->cover ?? ($track->album?->cover ?? null),
                    'file_path' => $track->file_path,
                    'duration' => $track->duration,
                    'duration_formatted' => $track->duration_formatted,
                    'is_explicit' => $track->is_explicit,
                    'slug' => $track->slug,
                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)); ?>, [])"
                    class="flex items-center gap-2.5 bg-white text-black px-7 py-2.5 rounded-full font-semibold transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'play','size' => 20,'class' => 'text-black ml-0.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'play','size' => 20,'class' => 'text-black ml-0.5']); ?>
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
                    Play
                </button>
                <button onclick="window.App.likeTrack(<?php echo e($track->id); ?>)"
                    class="flex items-center gap-2 border border-zinc-700/50 hover:border-zinc-500 text-zinc-300 hover:text-white px-6 py-2.5 rounded-full font-medium transition-all duration-200 hover:bg-zinc-800/40">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'heart','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'heart','size' => 18]); ?>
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
                    Like
                </button>
            </div>
        </div>
    </section>

    
    <?php if($fromAlbum && $fromAlbum->count()): ?>
    <section>
        <?php if($track->album): ?>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-white">From <a href="/album/<?php echo e($track->album->slug); ?>" class="hover:text-red-400 transition-colors"><?php echo e($track->album->title); ?></a></h2>
            <a href="/album/<?php echo e($track->album->slug); ?>" class="text-xs text-zinc-400 hover:text-white transition-colors">View album</a>
        </div>
        <?php endif; ?>
        <div class="space-y-0.5">
            <?php $__currentLoopData = $fromAlbum; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $albumTrack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $at = json_encode([
                'id' => $albumTrack->id,
                'title' => $albumTrack->title,
                'artist' => $albumTrack->artist->name,
                'cover' => $albumTrack->cover ?? ($albumTrack->album?->cover ?? null),
                'file_path' => $albumTrack->file_path,
                'duration' => $albumTrack->duration,
                'duration_formatted' => $albumTrack->duration_formatted,
                'is_explicit' => $albumTrack->is_explicit,
            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            ?>
            <div class="flex items-center gap-3 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='<?php echo e($at); ?>' onclick="queueTrackFromCard(this)">
                <span class="text-sm text-zinc-600 w-6 text-center font-medium"><?php echo e($loop->iteration); ?></span>
                <?php $atc = $albumTrack->cover ?? ($albumTrack->album?->cover ?? null); ?>
                <?php if($atc): ?>
                <img src="<?php echo e(str_starts_with($atc, 'http') ? $atc : '/storage/' . $atc); ?>" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                <?php else: ?>
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => 18,'class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => 18,'class' => 'text-zinc-600']); ?>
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
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate"><?php echo e($albumTrack->title); ?></p>
                    <p class="text-xs text-zinc-400 truncate"><?php echo e($albumTrack->artist->name); ?></p>
                </div>
                <?php if($albumTrack->is_explicit): ?>
                <span class="bg-zinc-800/60 text-zinc-400 text-[10px] font-bold px-1.5 py-0.5 rounded">E</span>
                <?php endif; ?>
                <span class="text-xs text-zinc-500 font-medium tabular-nums"><?php echo e($albumTrack->duration_formatted); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <?php endif; ?>

    
    <?php if($related->count()): ?>
    <section>
        <h2 class="text-lg font-bold text-white mb-4">You Might Also Like</h2>
        <div class="space-y-0.5">
            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedTrack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $rt = json_encode([
                'id' => $relatedTrack->id,
                'title' => $relatedTrack->title,
                'artist' => $relatedTrack->artist->name,
                'cover' => $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null),
                'file_path' => $relatedTrack->file_path,
                'duration' => $relatedTrack->duration,
                'duration_formatted' => $relatedTrack->duration_formatted,
                'is_explicit' => $relatedTrack->is_explicit,
            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            ?>
            <div class="flex items-center gap-3 px-4 py-2.5 hover:bg-zinc-800/40 transition-all group cursor-pointer rounded-xl"
                 data-track='<?php echo e($rt); ?>' onclick="queueTrackFromCard(this)">
                <?php $rtc = $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null); ?>
                <?php if($rtc): ?>
                <img src="<?php echo e(str_starts_with($rtc, 'http') ? $rtc : '/storage/' . $rtc); ?>" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                <?php else: ?>
                <div class="w-10 h-10 rounded-lg bg-zinc-800/60 flex items-center justify-center flex-shrink-0">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => 18,'class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => 18,'class' => 'text-zinc-600']); ?>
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
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate"><?php echo e($relatedTrack->title); ?></p>
                    <p class="text-xs text-zinc-400 truncate"><?php echo e($relatedTrack->artist->name); ?></p>
                </div>
                <span class="text-xs text-zinc-500 font-medium tabular-nums"><?php echo e($relatedTrack->duration_formatted); ?></span>
                <button onclick="event.stopPropagation(); window.App.playTrack(<?php echo e(json_encode([
                    'id' => $relatedTrack->id,
                    'title' => $relatedTrack->title,
                    'artist' => $relatedTrack->artist->name,
                    'cover' => $relatedTrack->cover ?? ($relatedTrack->album?->cover ?? null),
                    'file_path' => $relatedTrack->file_path,
                    'duration' => $relatedTrack->duration,
                    'duration_formatted' => $relatedTrack->duration_formatted,
                    'is_explicit' => $relatedTrack->is_explicit,
                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)); ?>, [])"
                    class="text-zinc-500 hover:text-white p-2 rounded-xl hover:bg-zinc-700/50 transition-all">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'play','size' => 18]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'play','size' => 18]); ?>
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
<?php endif; ?>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\track.blade.php ENDPATH**/ ?>