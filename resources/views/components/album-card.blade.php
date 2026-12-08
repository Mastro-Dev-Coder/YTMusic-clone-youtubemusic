<a href="/album/{{ $album->slug }}" class="group block p-2.5 rounded-xl hover:bg-white/[5%] transition-all duration-200">
    <div class="relative aspect-square rounded-lg overflow-hidden mb-2.5 bg-zinc-800/60 shadow-md group-hover:shadow-xl transition-shadow">
        @php $acUrl = $album->cover ? (str_starts_with($album->cover, 'http') ? $album->cover : asset('storage/' . $album->cover)) : null; @endphp
        @if($acUrl)
        <img src="{{ $acUrl }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
        <div class="w-full h-full flex items-center justify-center">
            <x-icon name="disc" :size="32" class="text-zinc-600" />
        </div>
        @endif
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-2xl shadow-black/50 scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-300 ease-out">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-black ml-0.5">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </div>
        </div>
    </div>
    <h3 class="text-[13px] font-medium text-white truncate">{{ $album->title }}</h3>
    <p class="text-[11px] text-zinc-400 truncate mt-0.5">{{ $album->artist->name }}</p>
</a>