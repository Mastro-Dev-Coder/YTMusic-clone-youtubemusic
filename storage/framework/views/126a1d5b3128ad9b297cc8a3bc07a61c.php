<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Profilo - '.e(config('app.name')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profilo - '.e(config('app.name')).'']); ?>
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

                function u() {
                    h.classList.toggle('header-solid', window.scrollY > 80);
                }
                window.addEventListener('scroll', u, {
                    passive: true
                });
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
                    <div
                        class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden ring-4 ring-white/[10%] shadow-2xl flex-shrink-0 -mb-12 md:-mb-14">
                        <?php if($avatarUrl): ?>
                            <img src="<?php echo e($avatarUrl); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div
                                class="w-full h-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-2xl md:text-4xl font-bold text-white">
                                <?php echo e($initial); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0 pb-1">
                        <h1 class="text-2xl md:text-4xl font-bold text-white truncate drop-shadow-lg">
                            <?php echo e($user->name); ?></h1>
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
                    Modifica profilo
                </a>
            </div>
        </div>
    </div>

    
    <div class="px-4 md:px-6 lg:px-8 mt-14 md:mt-16 mb-8">
        <div class="flex items-center gap-6 md:gap-8 overflow-x-auto pb-1">
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($likedCount); ?></span>
                <span>preferiti</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($totalMinutesFormatted); ?></span>
                <span>minuti</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span class="text-lg font-bold text-white"><?php echo e($playlistCount); ?></span>
                <span>playlist</span>
            </div>
            <div class="w-px h-5 bg-zinc-800/60 flex-shrink-0"></div>
            <div class="flex items-center gap-2 text-sm text-zinc-400">
                <span
                    class="text-lg font-bold text-white"><?php echo e($topArtists->count() >= 10 ? '10' : $topArtists->count()); ?></span>
                <span>artisti</span>
            </div>
        </div>
    </div>

    
    <div class="px-4 md:px-6 lg:px-8 space-y-12 pb-10">

        
        <?php if($topPlayedTracks->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg md:text-xl font-semibold text-white tracking-tight">Mix personale</h2>
                    <a href="/browse" class="text-xs font-medium text-zinc-500 hover:text-white transition-colors">Mostra tutto</a>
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
                        <?php
                            $ptd = json_encode([
                                'id' => $track->id, 'title' => $track->title, 'artist' => $track->artist->name,
                                'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                'file_path' => $track->file_path, 'duration' => $track->duration,
                                'duration_formatted' => $track->duration_formatted, 'is_explicit' => $track->is_explicit,
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                            $ptc = $track->cover ?? ($track->album?->cover ?? null);
                        ?>
                        <div class="w-[280px] sm:w-[320px]">
                            <button data-track='<?php echo e($ptd); ?>' onclick="queueTrackFromCard(this)" class="group relative w-full text-left">
                                <div class="relative aspect-video rounded-xl overflow-hidden bg-zinc-800/50 shadow-lg shadow-black/20 ring-1 ring-white/[3%] group-hover:ring-white/10 transition-all duration-300">
                                    <?php if($ptc): ?>
                                        <img src="<?php echo e(str_starts_with($ptc, 'http') ? $ptc : asset('storage/' . $ptc)); ?>" alt=""
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><path d="M9 18V5l12-2v13" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="18" r="3" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><circle cx="18" cy="16" r="3" stroke="currentColor" stroke-width="1.5" opacity="0.5"/></svg>
                                        </div>
                                    <?php endif; ?>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-80"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-3.5">
                                        <h3 class="text-sm font-semibold text-white truncate leading-snug drop-shadow-sm"><?php echo e($track->title); ?></h3>
                                        <p class="text-xs text-zinc-400 truncate mt-0.5 drop-shadow-sm"><?php echo e($track->artist->name); ?></p>
                                    </div>
                                    <div class="absolute top-3 right-3">
                                        <span class="text-[11px] font-medium text-white/80 bg-black/50 backdrop-blur-sm px-2 py-0.5 rounded-md"><?php echo e($track->duration_formatted); ?></span>
                                    </div>
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="w-12 h-12 bg-white/90 backdrop-blur-md rounded-full flex items-center justify-center shadow-2xl shadow-black/40 hover:scale-105 active:scale-95 transition-all duration-200">
                                            <svg class="w-5 h-5 text-black ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </button>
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
                    <h2 class="text-lg md:text-xl font-semibold text-white tracking-tight">Brani recenti</h2>
                    <a href="/browse" class="text-xs font-medium text-zinc-500 hover:text-white transition-colors">Mostra tutto</a>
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
                        <?php
                            $rtd = json_encode([
                                'id' => $track->id, 'title' => $track->title, 'artist' => $track->artist->name,
                                'cover' => $track->cover ?? ($track->album?->cover ?? null),
                                'file_path' => $track->file_path, 'duration' => $track->duration,
                                'duration_formatted' => $track->duration_formatted, 'is_explicit' => $track->is_explicit,
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                            $rtc = $track->cover ?? ($track->album?->cover ?? null);
                        ?>
                        <div class="w-[280px] sm:w-[320px]">
                            <button data-track='<?php echo e($rtd); ?>' onclick="queueTrackFromCard(this)" class="group relative w-full text-left">
                                <div class="relative aspect-video rounded-xl overflow-hidden bg-zinc-800/50 shadow-lg shadow-black/20 ring-1 ring-white/[3%] group-hover:ring-white/10 transition-all duration-300">
                                    <?php if($rtc): ?>
                                        <img src="<?php echo e(str_starts_with($rtc, 'http') ? $rtc : asset('storage/' . $rtc)); ?>" alt=""
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><path d="M9 18V5l12-2v13" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="18" r="3" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><circle cx="18" cy="16" r="3" stroke="currentColor" stroke-width="1.5" opacity="0.5"/></svg>
                                        </div>
                                    <?php endif; ?>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent opacity-80"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-3.5">
                                        <h3 class="text-sm font-semibold text-white truncate leading-snug drop-shadow-sm"><?php echo e($track->title); ?></h3>
                                        <p class="text-xs text-zinc-400 truncate mt-0.5 drop-shadow-sm"><?php echo e($track->artist->name); ?></p>
                                    </div>
                                    <div class="absolute top-3 right-3">
                                        <span class="text-[11px] font-medium text-white/80 bg-black/50 backdrop-blur-sm px-2 py-0.5 rounded-md"><?php echo e($track->duration_formatted); ?></span>
                                    </div>
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <div class="w-12 h-12 bg-white/90 backdrop-blur-md rounded-full flex items-center justify-center shadow-2xl shadow-black/40 hover:scale-105 active:scale-95 transition-all duration-200">
                                            <svg class="w-5 h-5 text-black ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </button>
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
                    <h2 class="text-lg md:text-xl font-semibold text-white tracking-tight">Artisti più ascoltati</h2>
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
                        <?php $ai = $item['artist']->image ?? null; ?>
                        <div class="w-[180px] sm:w-[200px]">
                            <a href="/artist/<?php echo e($item['artist']->slug); ?>" class="group block text-center">
                                <div class="relative w-full aspect-square rounded-full overflow-hidden bg-zinc-800/40 mb-3 ring-2 ring-white/[3%] group-hover:ring-white/15 transition-all duration-300">
                                    <?php if($ai): ?>
                                        <img src="<?php echo e(str_starts_with($ai, 'http') ? $ai : asset('storage/' . $ai)); ?>" alt=""
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-zinc-600"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M5 21v-1a7 7 0 0 1 7-7v0a7 7 0 0 1 7 7v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-sm font-medium text-white truncate leading-snug"><?php echo e($item['artist']->name); ?></h3>
                                <p class="text-xs text-zinc-500 mt-0.5"><?php echo e($item['minutes']); ?> minuti</p>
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
            </section>
        <?php endif; ?>

        
        <?php if($topGenres->isNotEmpty()): ?>
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg md:text-xl font-semibold text-white tracking-tight">Generi preferiti</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = $topGenres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="/genre/<?php echo e($item['genre']->slug); ?>"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white transition-colors border border-white/[4%] hover:border-white/10"
                            style="background: linear-gradient(135deg, <?php echo e($item['genre']->color); ?>12, transparent);">
                            <span class="w-1.5 h-1.5 rounded-full"
                                style="background: <?php echo e($item['genre']->color); ?>"></span>
                            <?php echo e($item['genre']->name); ?>

                            <span class="text-xs text-zinc-600"><?php echo e($item['count']); ?> brani</span>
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
<?php endif; ?>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\profile.blade.php ENDPATH**/ ?>