<header id="main-header" class="absolute top-0 left-0 right-0 z-30 h-14 flex items-center px-5 md:px-8 gap-3">
    <button id="header-sidebar-toggle" class="w-8 h-8 rounded-full flex items-center justify-center text-zinc-400 hover:text-white bg-white/[5%] hover:bg-white/[10%] transition-all duration-300 opacity-0 pointer-events-none" title="<?php echo e(__('Toggle sidebar')); ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M3 12h18M3 6h18M3 18h18"/>
        </svg>
    </button>
    <div class="flex-1"></div>
    <?php if(auth()->guard()->check()): ?>
    <div class="flex items-center gap-2">
        <a href="/profile" class="flex items-center gap-2 p-1 pr-2 rounded-full hover:bg-white/[5%] transition-all">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-purple-600 flex items-center justify-center text-sm font-bold overflow-hidden">
                <?php if(auth()->user()->avatar): ?>
                <img src="/storage/<?php echo e(auth()->user()->avatar); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                <?php endif; ?>
            </div>
        </a>
    </div>
    <?php endif; ?>
</header>
<?php /**PATH C:\Users\B3ST1A\Desktop\ytmusic\ytmusic\resources\views/components/header.blade.php ENDPATH**/ ?>