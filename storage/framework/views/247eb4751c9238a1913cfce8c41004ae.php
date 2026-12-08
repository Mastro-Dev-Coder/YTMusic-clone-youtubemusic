<?php
$trackData = json_encode([
    'id' => $track->id,
    'title' => $track->title,
    'artist' => $track->artist->name,
    'cover' => $track->cover,
    'file_path' => $track->file_path,
    'duration' => $track->duration,
    'duration_formatted' => $track->duration_formatted,
    'is_explicit' => $track->is_explicit,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
?>
<div class="group block p-2.5 rounded-xl hover:bg-white/[5%] transition-all duration-200 cursor-pointer"
     data-track='<?php echo e($trackData); ?>' onclick="queueTrackFromCard(this)">
    <div class="relative aspect-square rounded-lg overflow-hidden mb-2.5 bg-zinc-800/60 shadow-md group-hover:shadow-xl transition-shadow">
        <?php $tc = $track->cover ?: ($track->album?->cover ?? null); ?>
        <?php if($tc): ?>
        <img src="<?php echo e(str_starts_with($tc, 'http') ? $tc : asset('storage/'.$tc)); ?>" alt="<?php echo e($track->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        <?php else: ?>
        <div class="w-full h-full flex items-center justify-center">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => 32,'class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => 32,'class' => 'text-zinc-600']); ?>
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
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-end justify-end p-2.5">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:scale-105 active:scale-95 transition-transform">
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
        <?php if($track->is_explicit): ?>
        <span class="absolute top-1.5 left-1.5 bg-black/60 backdrop-blur-sm text-zinc-300 text-[9px] font-bold px-1 py-0.5 rounded">E</span>
        <?php endif; ?>
    </div>
    <h3 class="text-[13px] font-medium text-white truncate"><?php echo e($track->title); ?></h3>
    <p class="text-[11px] text-zinc-400 truncate mt-0.5"><?php echo e($track->artist->name); ?></p>
</div><?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\components\track-card.blade.php ENDPATH**/ ?>