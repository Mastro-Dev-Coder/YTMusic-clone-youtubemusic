<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Edit '.e($artist->name).' - Admin','headerTitle' => 'Edit Artist','headerSubtitle' => $artist->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Edit '.e($artist->name).' - Admin','header-title' => 'Edit Artist','header-subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($artist->name)]); ?>

 <?php $__env->slot('headerActions', null, []); ?> 
<a href="/admin/artists" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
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
    Back
</a>
 <?php $__env->endSlot(); ?>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl" data-component="artist-form" data-image-mode="url"
     data-existing-image="<?php echo e($artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : '/storage/' . $artist->image) : ''); ?>">
    <?php if($errors->any()): ?>
    <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p class="text-red-400 text-sm"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/admin/artists/<?php echo e($artist->slug); ?>" enctype="multipart/form-data" class="space-y-5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Name *</label>
            <input type="text" name="name" value="<?php echo e(old('name', $artist->name)); ?>" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Bio</label>
            <textarea name="bio" rows="4" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50 resize-none"><?php echo e(old('bio', $artist->bio)); ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">Image</label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-image-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white">Upload File</button>
                <button type="button" data-image-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white">URL</button>
            </div>
            <div data-image-section="upload" class="hidden">
                <div class="flex items-center gap-4">
                    <div class="relative w-24 h-24 rounded-full overflow-hidden bg-zinc-800 border border-zinc-700/50 flex-shrink-0">
                        <img data-image-preview class="w-full h-full object-cover hidden">
                        <img data-image-existing class="w-full h-full object-cover" src="<?php echo e($artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : '/storage/' . $artist->image) : ''); ?>">
                        <div data-image-fallback class="w-full h-full flex items-center justify-center hidden">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'user','size' => '32','class' => 'text-zinc-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user','size' => '32','class' => 'text-zinc-600']); ?>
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
                        <input type="file" name="image_file" accept="image/*" data-image-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                        <p class="text-xs text-zinc-600 mt-1.5">JPG, PNG, WebP. Max 5MB.</p>
                    </div>
                </div>
            </div>
            <div data-image-section="url">
                <input type="url" name="image" value="<?php echo e(old('image', $artist->image)); ?>" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="https://...">
            </div>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="verified" value="1" <?php echo e(old('verified', $artist->verified) ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
            <label class="text-sm text-zinc-400">Verified Artist</label>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800/50">
            <a href="/admin/artists" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">Cancel</a>
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">Update Artist</button>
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
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views\admin\artists\edit.blade.php ENDPATH**/ ?>