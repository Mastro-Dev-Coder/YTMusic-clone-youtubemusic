<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Add Track - Admin','headerTitle' => 'Add Track','headerSubtitle' => ''.e(__('Create a new track')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Add Track - Admin','header-title' => 'Add Track','header-subtitle' => ''.e(__('Create a new track')).'']); ?>

 <?php $__env->slot('headerActions', null, []); ?> 
<a href="/admin/tracks" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alt-arrow-left','size' => '16']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alt-arrow-left','size' => '16']); ?>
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
    <?php echo e(__('Back')); ?>

</a>
 <?php $__env->endSlot(); ?>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl" data-component="track-form" data-audio-mode="upload" data-cover-mode="upload">
    <?php if($errors->any()): ?>
    <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p class="text-red-400 text-sm"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/admin/tracks" enctype="multipart/form-data" class="space-y-5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Title *')); ?></label>
            <input type="text" name="title" value="<?php echo e(old('title')); ?>" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Artist *')); ?></label>
                <select name="artist_id" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value=""><?php echo e(__('Select Artist')); ?></option>
                    <?php $__currentLoopData = $artists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $artist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($artist->id); ?>" <?php echo e(old('artist_id') == $artist->id ? 'selected' : ''); ?>><?php echo e($artist->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Album')); ?></label>
                <select name="album_id" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value=""><?php echo e(__('Select Album')); ?></option>
                    <?php $__currentLoopData = $albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($album->id); ?>" <?php echo e(old('album_id') == $album->id ? 'selected' : ''); ?>><?php echo e($album->title); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Genre')); ?></label>
                <select name="genre_id" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value=""><?php echo e(__('Select Genre')); ?></option>
                    <?php $__currentLoopData = $genres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $genre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($genre->id); ?>" <?php echo e(old('genre_id') == $genre->id ? 'selected' : ''); ?>><?php echo e($genre->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Duration (seconds) *')); ?></label>
                <input type="number" name="duration" value="<?php echo e(old('duration')); ?>" required min="1" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Track Number')); ?></label>
                <input type="number" name="track_number" value="<?php echo e(old('track_number', 0)); ?>" min="0" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
            <div class="flex items-end pb-1">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_explicit" value="1" <?php echo e(old('is_explicit') ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <span class="text-sm text-zinc-400"><?php echo e(__('Explicit Content')); ?></span>
                </label>
            </div>
        </div>

        
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Audio File')); ?></label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-audio-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white"><?php echo e(__('Upload File')); ?></button>
                <button type="button" data-audio-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white"><?php echo e(__('URL / Path')); ?></button>
            </div>
            <div data-audio-section="upload">
                <div class="relative">
                    <input type="file" name="audio_file" accept="audio/*" data-audio-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                </div>
                <p data-audio-name class="text-xs text-zinc-500 mt-1.5 hidden"></p>
            </div>
            <div data-audio-section="url" class="hidden">
                <input type="text" name="file_path" value="<?php echo e(old('file_path')); ?>" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="<?php echo e(__('tracks/song.mp3 or https://...')); ?>">
            </div>
        </div>

        
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Cover Image')); ?></label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-cover-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white"><?php echo e(__('Upload File')); ?></button>
                <button type="button" data-cover-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white"><?php echo e(__('URL')); ?></button>
            </div>
            <div data-cover-section="upload">
                <div class="flex items-center gap-4">
                    <div class="relative w-24 h-24 rounded-xl overflow-hidden bg-zinc-800 border border-zinc-700/50 flex-shrink-0">
                        <img data-cover-preview class="w-full h-full object-cover hidden">
                        <div data-cover-fallback class="w-full h-full flex items-center justify-center">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'music-note','size' => '32','class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'music-note','size' => '32','class' => 'text-zinc-600']); ?>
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
                    <div class="flex-1">
                        <input type="file" name="cover_file" accept="image/*" data-cover-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                        <p class="text-xs text-zinc-600 mt-1.5"><?php echo e(__('JPG, PNG, WebP. Max 5MB.')); ?></p>
                    </div>
                </div>
            </div>
            <div data-cover-section="url" class="hidden">
                <input type="url" name="cover" value="<?php echo e(old('cover')); ?>" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="<?php echo e(__('https://...')); ?>">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800/50">
            <a href="/admin/tracks" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors"><?php echo e(__('Cancel')); ?></a>
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors"><?php echo e(__('Create Track')); ?></button>
        </div>
    </form>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/admin/tracks/create.blade.php ENDPATH**/ ?>