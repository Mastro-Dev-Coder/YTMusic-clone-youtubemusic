<a href="/artist/{{ $artist->slug }}" class="group block p-2.5 rounded-xl hover:bg-white/[5%] transition-all duration-200 text-center">
    <div class="relative aspect-square rounded-full overflow-hidden mb-2.5 bg-zinc-800/60 mx-auto w-[85%] shadow-md group-hover:shadow-xl transition-shadow">
        @php $aiUrl = $artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : asset('storage/' . $artist->image)) : null; @endphp
        @if($aiUrl)
        <img src="{{ $aiUrl }}" alt="{{ $artist->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
        <div class="w-full h-full flex items-center justify-center">
            <x-icon name="user" :size="32" class="text-zinc-600" />
        </div>
        @endif
        <div class="absolute inset-0 bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-2xl shadow-black/50 scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-300 ease-out">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-black ml-0.5">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </div>
        </div>
        @if($artist->verified)
        <div class="absolute bottom-0.5 right-[15%] w-4 h-4 bg-blue-500 rounded-full flex items-center justify-center shadow border-2 border-zinc-900">
            <x-icon name="check-circle" :size="10" class="text-white" />
        </div>
        @endif
    </div>
    <h3 class="text-[13px] font-medium text-white truncate">{{ $artist->name }}</h3>
    <p class="text-[10px] text-zinc-500 mt-0.5">Artist</p>
</a>