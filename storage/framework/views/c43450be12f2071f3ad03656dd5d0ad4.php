<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Features Settings - Admin','headerTitle' => ''.e(__('Features')).'','headerSubtitle' => ''.e(__('Enable or disable site features, security, and display options')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Features Settings - Admin','header-title' => ''.e(__('Features')).'','header-subtitle' => ''.e(__('Enable or disable site features, security, and display options')).'']); ?>

 <?php $__env->slot('headerActions', null, []); ?> 
<a href="/admin/settings/general" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <?php echo e(__('General Settings')); ?>

    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alt-arrow-right','size' => '14']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alt-arrow-right','size' => '14']); ?>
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
 <?php $__env->endSlot(); ?>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl">
    <?php if(session('success')): ?>
    <div class="mb-6 bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-green-400 text-sm flex items-center gap-2">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','size' => '18']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','size' => '18']); ?>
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
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <form method="POST" action="/admin/settings" class="space-y-8">
        <?php echo csrf_field(); ?>

        
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider"><?php echo e(__('Feature Toggles')); ?></h3>
            <div class="space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_podcast" value="false">
                    <input type="checkbox" name="enable_podcast" value="true" <?php echo e($enable_podcast === 'true' ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300"><?php echo e(__('Podcast')); ?></span>
                        <p class="text-xs text-zinc-500"><?php echo e(__('Show or hide the Podcast section in the sidebar')); ?></p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_radio" value="false">
                    <input type="checkbox" name="enable_radio" value="true" <?php echo e($enable_radio === 'true' ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300"><?php echo e(__('Radio')); ?></span>
                        <p class="text-xs text-zinc-500"><?php echo e(__('Show or hide the Radio section in the sidebar')); ?></p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_friends_room" value="false">
                    <input type="checkbox" name="enable_friends_room" value="true" <?php echo e($enable_friends_room === 'true' ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300"><?php echo e(__("Friend's Room")); ?></span>
                        <p class="text-xs text-zinc-500"><?php echo e(__('Show or hide the Friend\'s Room section in the sidebar')); ?></p>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="enable_likes" value="false">
                    <input type="checkbox" name="enable_likes" value="true" <?php echo e($enable_likes === 'true' ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300"><?php echo e(__('Likes')); ?></span>
                        <p class="text-xs text-zinc-500"><?php echo e(__('Enable or disable the likes / heart feature')); ?></p>
                    </div>
                </label>
            </div>
        </div>

        
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider"><?php echo e(__('Display')); ?></h3>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Items Per Page')); ?></label>
                <select name="items_per_page" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value="12" <?php echo e($items_per_page === '12' ? 'selected' : ''); ?>>12</option>
                    <option value="24" <?php echo e($items_per_page === '24' ? 'selected' : ''); ?>>24</option>
                    <option value="48" <?php echo e($items_per_page === '48' ? 'selected' : ''); ?>>48</option>
                    <option value="96" <?php echo e($items_per_page === '96' ? 'selected' : ''); ?>>96</option>
                </select>
                <p class="text-xs text-zinc-500 mt-1"><?php echo e(__('Number of items to display per page in listings')); ?></p>
            </div>
        </div>

        
        <div class="bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6 space-y-5">
            <h3 class="text-sm font-semibold text-white uppercase tracking-wider"><?php echo e(__('Security')); ?></h3>
            <div class="space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="hidden" name="maintenance_mode" value="false">
                    <input type="checkbox" name="maintenance_mode" value="true" <?php echo e($maintenance_mode === 'true' ? 'checked' : ''); ?> class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <div>
                        <span class="text-sm font-medium text-zinc-300"><?php echo e(__('Maintenance Mode')); ?></span>
                        <p class="text-xs text-zinc-500"><?php echo e(__('Put the site in maintenance mode (visible only to admins)')); ?></p>
                    </div>
                </label>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-1.5"><?php echo e(__('Session Lifetime')); ?></label>
                    <select name="session_lifetime" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                        <option value="60" <?php echo e($session_lifetime === '60' ? 'selected' : ''); ?>><?php echo e(__('60 minutes')); ?></option>
                        <option value="120" <?php echo e($session_lifetime === '120' ? 'selected' : ''); ?>><?php echo e(__('120 minutes')); ?></option>
                        <option value="180" <?php echo e($session_lifetime === '180' ? 'selected' : ''); ?>><?php echo e(__('180 minutes')); ?></option>
                        <option value="240" <?php echo e($session_lifetime === '240' ? 'selected' : ''); ?>><?php echo e(__('240 minutes')); ?></option>
                        <option value="480" <?php echo e($session_lifetime === '480' ? 'selected' : ''); ?>><?php echo e(__('480 minutes')); ?></option>
                        <option value="1440" <?php echo e($session_lifetime === '1440' ? 'selected' : ''); ?>><?php echo e(__('1440 minutes (24 hours)')); ?></option>
                    </select>
                    <p class="text-xs text-zinc-500 mt-1"><?php echo e(__('How long before a user session expires')); ?></p>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors"><?php echo e(__('Save Settings')); ?></button>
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
<?php endif; ?><?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/admin/settings/features.blade.php ENDPATH**/ ?>