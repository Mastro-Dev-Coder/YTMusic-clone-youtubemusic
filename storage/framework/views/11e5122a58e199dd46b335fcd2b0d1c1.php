<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Home - '.e(config('app.name')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Home - '.e(config('app.name')).'']); ?>
    <?php
        $heroTracks = $topTracks->take(5);
        $heroTrack = $heroTracks->first();
        $heroCover = $heroTrack ? $heroTrack->cover ?? ($heroTrack->album?->cover ?? null) : null;
        $heroArtist = $heroTrack?->artist;
    ?>

    <?php if(auth()->guard()->check()): ?>
        <div class="p-6 min-h-screen text-white overflow-y-auto relative pb-28">

            
            <section class="hero-carousel-wrapper relative h-96 mb-8">

                
                <div class="relative h-full rounded-2xl shadow-2xl overflow-hidden" id="hero-carousel-wrapper">

                    <div class="hero-carousel-track flex h-full transition-transform duration-700 ease-in-out"
                        id="hero-track">
                        <?php $__currentLoopData = $heroTracks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $slideCover = $slide->cover ?? ($slide->album?->cover ?? null);
                                $slideArtist = $slide->artist;
                                $slideBg = $slideCover
                                    ? (str_starts_with($slideCover, 'http')
                                        ? $slideCover
                                        : asset('storage/' . $slideCover))
                                    : null;
                            ?>

                            <div class="hero-slide w-full h-full flex-shrink-0 relative overflow-hidden">

                                
                                <div class="absolute inset-0 overflow-hidden rounded-2xl">
                                    <?php if($slideBg): ?>
                                        <div class="absolute inset-0 bg-cover bg-center"
                                            style="background-image: url('<?php echo e($slideBg); ?>');">
                                        </div>
                                    <?php else: ?>
                                        <div
                                            class="absolute inset-0 bg-gradient-to-br from-zinc-800 via-zinc-700 to-zinc-900">
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-[#121212] via-[#121212]/60 to-transparent">
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/40 to-transparent"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <div class="absolute top-6 left-6 z-40 flex items-center gap-2">
                        <button id="hero-prev"
                            class="w-10 h-10 rounded-full bg-black/40 backdrop-blur-md hover:bg-black/60 flex items-center justify-center transition-all text-white border border-white/10">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>
                        <button id="hero-next"
                            class="w-10 h-10 rounded-full bg-black/40 backdrop-blur-md hover:bg-black/60 flex items-center justify-center transition-all text-white border border-white/10">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="absolute top-0 left-0 right-0 h-full">
                    <div class="absolute bottom-0 left-0 right-0 p-6 pb-4 z-[999]">
                        <div class="flex items-end justify-between">

                            
                            <div class="relative pb-1">
                                <h1 class="text-4xl md:text-5xl font-bold text-white drop-shadow-lg tracking-tight">
                                    <?php echo e($slideArtist?->name ?? 'Music'); ?>

                                </h1>

                                
                                <div class="absolute left-full top-[calc(50%+4px)] -translate-y-1/2 ml-5 z-[999] -mb-[70px] pointer-events-none">
                                    <?php if($slideArtist && ($slideArtist->image ?? null)): ?>
                                        <?php $ai = $slideArtist->image; ?>
                                        
                                        
                                        <div class="w-[120px] h-[120px] rounded-full bg-zinc-950 flex items-center justify-center pointer-events-auto"
                                             style="box-shadow: inset 0 2px 4px rgba(255,255,255,0.1), inset 0 -2px 4px rgba(0,0,0,0.6), 0 8px 32px rgba(0,0,0,0.7);">
                                            
                                            
                                            <div class="w-[95px] h-[95px] rounded-full overflow-hidden shadow-xl border-[4px] border-[#121212]">
                                                <img src="<?php echo e(str_starts_with($ai, 'http') ? $ai : asset('storage/' . $ai)); ?>"
                                                    class="w-full h-full object-cover">
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="w-[120px] h-[120px] rounded-full bg-[#27201c] flex items-center justify-center shadow-2xl pointer-events-auto"
                                             style="box-shadow: inset 0 2px 4px rgba(255,255,255,0.1), inset 0 -2px 4px rgba(0,0,0,0.6), 0 8px 32px rgba(0,0,0,0.7);">
                                            <div class="w-[95px] h-[95px] rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-2xl font-bold text-white shadow-xl border-[4px] border-[#121212]">
                                                <?php echo e($slideArtist ? substr($slideArtist->name, 0, 1) : '?'); ?>

                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <div class="flex items-center gap-3 pb-1 relative z-10">
                                <?php
                                    $td = json_encode(
                                        [
                                            'id' => $slide->id,
                                            'title' => $slide->title,
                                            'artist' => $slide->artist->name,
                                            'cover' => $slide->cover ?? ($slide->album?->cover ?? null),
                                            'file_path' => $slide->file_path,
                                            'duration' => $slide->duration,
                                            'duration_formatted' => $slide->duration_formatted,
                                            'is_explicit' => $slide->is_explicit,
                                        ],
                                        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                    );
                                ?>
                                <button data-track='<?php echo e($td); ?>' onclick="queueTrackFromCard(this)"
                                    class="flex items-center gap-2 bg-white hover:bg-zinc-200 text-black text-sm font-medium px-5 py-2 rounded-full transition-all active:scale-95 shadow-lg">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="1.5"></circle>
                                        <path
                                            d="M13.8876 9.9348C14.9625 10.8117 15.5 11.2501 15.5 12C15.5 12.7499 14.9625 13.1883 13.8876 14.0652C13.5909 14.3073 13.2966 14.5352 13.0261 14.7251C12.7888 14.8917 12.5201 15.064 12.2419 15.2332C11.1695 15.8853 10.6333 16.2114 10.1524 15.8504C9.6715 15.4894 9.62779 14.7336 9.54038 13.2222C9.51566 12.7947 9.5 12.3757 9.5 12C9.5 11.6243 9.51566 11.2053 9.54038 10.7778C9.62779 9.26636 9.6715 8.51061 10.1524 8.1496C10.6333 7.78859 11.1695 8.11466 12.2419 8.76679C12.5201 8.93597 12.7888 9.10831 13.0261 9.27492C13.2966 9.46483 13.5909 9.69274 13.8876 9.9348Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                    Play
                                </button>
                                <button
                                    class="flex items-center gap-2 bg-white hover:bg-zinc-200 text-black text-sm font-medium px-5 py-2 rounded-full transition-all active:scale-95 shadow-lg">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path opacity="0.5"
                                            d="M19.1414 5.00003C20.9097 6.80378 22 9.27458 22 12C22 14.7578 20.8836 17.2549 19.0782 19.064M5 19.1415C3.14864 17.3265 2 14.7974 2 12C2 9.235 3.12222 6.73208 4.93603 4.92188"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path opacity="0.5"
                                            d="M16.2849 8.04397C17.3458 9.05877 18 10.4488 18 11.9822C18 13.5338 17.3302 14.9386 16.2469 15.9564M7.8 16C6.68918 14.9789 6 13.556 6 11.9822C6 10.4266 6.67333 9.01843 7.76162 8"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path
                                            d="M13.6563 10.4511C14.5521 11.1088 15 11.4376 15 12C15 12.5624 14.5521 12.8912 13.6563 13.5489C13.4091 13.7304 13.1638 13.9014 12.9384 14.0438C12.7407 14.1688 12.5168 14.298 12.2849 14.4249C11.3913 14.914 10.9444 15.1586 10.5437 14.8878C10.1429 14.617 10.1065 14.0502 10.0337 12.9166C10.0131 12.596 10 12.2817 10 12C10 11.7183 10.0131 11.404 10.0337 11.0834C10.1065 9.94977 10.1429 9.38296 10.5437 9.1122C10.9444 8.84144 11.3913 9.08599 12.2849 9.57509C12.5168 9.70198 12.7407 9.83123 12.9384 9.95619C13.1638 10.0986 13.4091 10.2696 13.6563 10.4511Z"
                                            stroke="currentColor" stroke-width="1.5"></path>
                                    </svg>
                                    Radio
                                </button>
                                <button
                                    class="flex items-center gap-2 bg-[#cda187]/20 hover:bg-[#cda187]/30 text-[#d8b4a2] text-sm font-medium px-5 py-2 rounded-full border border-[#cda187]/30 transition-all shadow-sm">
                                    Subscribe
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-8 mt-12">
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-white tracking-tight">Musics</h2>
                        <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">Show all</a>
                    </div>
                    <div class="space-y-1">
                        <?php $__currentLoopData = $topTracks->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $td = json_encode(
                                    [
                                        'id' => $track->id,
                                        'title' => $track->title,
                                        'artist' => $track->artist->name,
                                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                        'file_path' => $track->file_path,
                                        'duration' => $track->duration,
                                        'duration_formatted' => $track->duration_formatted,
                                        'is_explicit' => $track->is_explicit,
                                    ],
                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                );
                                $tc = $track->cover ?? ($track->album?->cover ?? null);
                            ?>
                            <div data-track='<?php echo e($td); ?>' onclick="queueTrackFromCard(this)"
                                class="group flex items-center gap-4 px-3 py-3 hover:bg-white/[5%] cursor-pointer transition-all rounded-lg">
                                
                                <div class="w-12 h-12 rounded-md overflow-hidden bg-zinc-800/60 flex-shrink-0 shadow-md">
                                    <?php if($tc): ?>
                                        <img src="<?php echo e(str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc)); ?>"
                                            class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                class="text-zinc-600">
                                                <circle cx="11" cy="15" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                                <path d="M14.5 5.5l-6 1v8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <path d="M8.5 14.5V4l11-1.5v10" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <circle cx="19" cy="12.5" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <p class="text-[15px] font-medium text-white truncate tracking-wide">
                                        <?php echo e($track->title); ?></p>
                                </div>
                                
                                <div class="hidden sm:block w-[140px] min-w-0">
                                    <p class="text-[14px] text-zinc-400 truncate"><?php echo e($track->artist->name); ?></p>
                                </div>
                                
                                <div class="hidden sm:block w-[50px] text-right">
                                    <span
                                        class="text-[14px] text-zinc-500 tabular-nums font-light"><?php echo e($track->duration_formatted); ?></span>
                                </div>
                                
                                <button onclick="event.stopPropagation();"
                                    class="text-zinc-500 hover:text-red-400 transition-colors p-1.5 rounded-lg"
                                    title="Like">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                    </svg>
                                </button>
                                
                                <button onclick="event.stopPropagation();"
                                    class="text-zinc-500 hover:text-zinc-300 transition-colors p-1.5 rounded-lg"
                                    title="More">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5.5" r="1.5" />
                                        <circle cx="12" cy="12" r="1.5" />
                                        <circle cx="12" cy="18.5" r="1.5" />
                                    </svg>
                                </button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <div class="w-full flex-shrink-0">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xl font-bold text-white tracking-tight">Videos</h2>
                        <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">Show all</a>
                    </div>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $trendingTracks->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $td = json_encode(
                                    [
                                        'id' => $track->id,
                                        'title' => $track->title,
                                        'artist' => $track->artist->name,
                                        'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                        'file_path' => $track->file_path,
                                        'duration' => $track->duration,
                                        'duration_formatted' => $track->duration_formatted,
                                        'is_explicit' => $track->is_explicit,
                                    ],
                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP,
                                );
                                $tc = $track->cover ?? ($track->album?->cover ?? null);
                            ?>
                            <div data-track='<?php echo e($td); ?>' onclick="queueTrackFromCard(this)"
                                class="group flex items-center gap-3 p-3 rounded-xl bg-[#1a1a1f] hover:bg-[#252528] cursor-pointer transition-all">
                                
                                <div
                                    class="w-[130px] h-[74px] rounded-lg overflow-hidden bg-zinc-800/60 flex-shrink-0 relative shadow-lg">
                                    <?php if($tc): ?>
                                        <img src="<?php echo e(str_starts_with($tc, 'http') ? $tc : asset('storage/' . $tc)); ?>"
                                            class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                class="text-zinc-600">
                                                <circle cx="11" cy="15" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                                <path d="M14.5 5.5l-6 1v8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <path d="M8.5 14.5V4l11-1.5v10" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                                <circle cx="19" cy="12.5" r="3.5" stroke="currentColor"
                                                    stroke-width="1.5" />
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                    <div
                                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/60 transition-opacity rounded-lg">
                                        <div
                                            class="w-10 h-10 bg-white/90 rounded-full flex items-center justify-center shadow-lg">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="black"
                                                class="ml-0.5">
                                                <path
                                                    d="M8.932 5.342A.75.75 0 007.75 5.96v12.08a.75.75 0 001.182.618l9.545-6.04a.75.75 0 000-1.236l-9.545-6.04z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <span
                                        class="absolute bottom-1.5 left-1.5 text-[8px] font-bold text-white bg-black/80 px-1 py-[1px] rounded leading-none border border-white/10">vevo</span>
                                </div>
                                
                                <div class="min-w-0 flex-1 pr-2">
                                    <p class="text-[14px] font-semibold text-white truncate leading-tight tracking-wide">
                                        <?php echo e($track->title); ?>

                                    </p>
                                    <p class="text-[12px] text-zinc-400 truncate mt-1 font-light">
                                        <?php echo e($track->artist->name); ?></p>
                                </div>
                                <button onclick="event.stopPropagation();"
                                    class="text-zinc-500 hover:text-zinc-300 transition-colors p-1 rounded-lg flex-shrink-0"
                                    title="More">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="12" cy="5.5" r="1.5" />
                                        <circle cx="12" cy="12" r="1.5" />
                                        <circle cx="12" cy="18.5" r="1.5" />
                                    </svg>
                                </button>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            
            <div class="mt-10">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-white">Albums</h2>
                    <a href="/browse" class="text-sm text-zinc-400 hover:text-white transition-colors">Show all</a>
                </div>
                <div class="w-full overflow-hidden relative">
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
                        <?php $__currentLoopData = $newAlbums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $ac = $album->cover ?? null; ?>
                            <div style="width:160px;min-width:160px;" class="px-1.5 pb-2">
                                <a href="/album/<?php echo e($album->slug); ?>" class="group block text-left">
                                    <div
                                        class="relative w-full aspect-square rounded-lg overflow-hidden bg-zinc-800/60 shadow-md group-hover:shadow-xl transition-shadow">
                                        <?php if($ac): ?>
                                            <img src="<?php echo e(str_starts_with($ac, 'http') ? $ac : asset('storage/' . $ac)); ?>"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center">
                                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'disc','size' => 32,'class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'disc','size' => 32,'class' => 'text-zinc-600']); ?>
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
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent">
                                        </div>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <div
                                                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:scale-105 active:scale-95 transition-transform">
                                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'play','size' => 18,'class' => 'text-black ml-0.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'play','size' => 18,'class' => 'text-black ml-0.5']); ?>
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
                                        </div>
                                    </div>
                                    <h3 class="text-[13px] font-medium text-white truncate mt-2"><?php echo e($album->title); ?></h3>
                                    <p class="text-[11px] text-zinc-400 truncate"><?php echo e($album->artist->name); ?></p>
                                </a>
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
                </div>
            </div>

            
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const track = document.getElementById('hero-track');
                    const slides = track.querySelectorAll('.hero-slide');
                    const prevBtn = document.getElementById('hero-prev');
                    const nextBtn = document.getElementById('hero-next');
                    const wrapper = document.getElementById('hero-carousel-wrapper');

                    let currentIndex = 0;
                    const totalSlides = slides.length;
                    let autoplayTimer;

                    // Funzione per muovere il carosello
                    function goToSlide(index) {
                        if (index < 0) index = totalSlides - 1;
                        if (index >= totalSlides) index = 0;
                        currentIndex = index;
                        // Calcola lo scostamento in percentuale
                        track.style.transform = `translateX(-${currentIndex * 100}%)`;
                    }

                    function nextSlide() {
                        goToSlide(currentIndex + 1);
                    }

                    function prevSlide() {
                        goToSlide(currentIndex - 1);
                    }

                    // Autoplay
                    function startAutoplay() {
                        stopAutoplay();
                        autoplayTimer = setInterval(nextSlide, 5000);
                    }

                    function stopAutoplay() {
                        if (autoplayTimer) clearInterval(autoplayTimer);
                    }

                    // Eventi sui pulsanti (ferma e riavvia autoplay)
                    prevBtn.addEventListener('click', function() {
                        prevSlide();
                        startAutoplay();
                    });
                    nextBtn.addEventListener('click', function() {
                        nextSlide();
                        startAutoplay();
                    });

                    // Pausa su hover e riparti al mouseout
                    wrapper.addEventListener('mouseenter', stopAutoplay);
                    wrapper.addEventListener('mouseleave', startAutoplay);

                    // Avvia il carosello
                    startAutoplay();
                });
            </script>
        </div>
    <?php else: ?>
        
        <section class="relative mb-6 mx-5 md:mx-8 rounded-2xl overflow-hidden" style="height: 280px;">
            <div class="absolute inset-0 bg-gradient-to-br from-red-900/40 via-zinc-800 to-zinc-900"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            <div class="relative z-10 h-full flex flex-col justify-end p-6 md:p-8">
                <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">Discover Your Sound</h1>
                <p class="text-sm text-zinc-300 mt-2 max-w-md">Sign in to listen to music, create playlists, and discover
                    new artists.</p>
                <div class="flex items-center gap-3 mt-5">
                    <a href="/login"
                        class="bg-white text-black text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-zinc-200 transition-all">Sign
                        In</a>
                    <a href="/register"
                        class="text-sm font-medium text-zinc-400 hover:text-white transition-colors px-4 py-2.5">Register</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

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
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\home.blade.php ENDPATH**/ ?>