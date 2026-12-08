@php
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
@endphp
<div class="group block p-2.5 rounded-xl hover:bg-white/[5%] transition-all duration-200 cursor-pointer"
     data-track='{{ $trackData }}' onclick="queueTrackFromCard(this)">
    <div class="relative aspect-square rounded-lg overflow-hidden mb-2.5 bg-zinc-800/60 shadow-md group-hover:shadow-xl transition-shadow">
        @php $tc = $track->cover ?: ($track->album?->cover ?? null); @endphp
        @if($tc)
        <img src="{{ str_starts_with($tc, 'http') ? $tc : asset('storage/'.$tc) }}" alt="{{ $track->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
        <div class="w-full h-full flex items-center justify-center">
            <x-icon name="music-note" :size="32" class="text-zinc-600" />
        </div>
        @endif
        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-2xl shadow-black/50 scale-75 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-300 ease-out">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="text-black ml-0.5">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </div>
        </div>
        @if($track->is_explicit)
        <span class="absolute top-1.5 left-1.5 bg-black/60 backdrop-blur-sm text-zinc-300 text-[9px] font-bold px-1 py-0.5 rounded">E</span>
        @endif
    </div>
    <h3 class="text-[13px] font-medium text-white truncate">{{ $track->title }}</h3>
    <p class="text-[11px] text-zinc-400 truncate mt-0.5">{{ $track->artist->name }}</p>
</div>