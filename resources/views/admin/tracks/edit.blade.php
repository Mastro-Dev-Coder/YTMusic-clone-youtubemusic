<x-admin-layout title="Edit {{ $track->title }} - Admin" header-title="Edit Track" :header-subtitle="$track->title">

<x-slot name="headerActions">
<a href="/admin/tracks" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <x-icon name="alt-arrow-left" size="16" />
    {{ __('Back') }}
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl" data-component="track-form" data-audio-mode="url" data-cover-mode="url"
     data-existing-cover="{{ $track->cover ? (str_starts_with($track->cover, 'http') ? $track->cover : '/storage/' . $track->cover) : '' }}">
    <form method="POST" action="/admin/tracks/{{ $track->slug }}" enctype="multipart/form-data" class="space-y-5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Title *') }}</label>
            <input type="text" name="title" value="{{ old('title', $track->title) }}" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Artist *') }}</label>
                <select name="artist_id" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    @foreach($artists as $artist)
                    <option value="{{ $artist->id }}" {{ old('artist_id', $track->artist_id) == $artist->id ? 'selected' : '' }}>{{ $artist->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Album') }}</label>
                <select name="album_id" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value="">{{ __('Select Album') }}</option>
                    @foreach($albums as $album)
                    <option value="{{ $album->id }}" {{ old('album_id', $track->album_id) == $album->id ? 'selected' : '' }}>{{ $album->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Genre') }}</label>
                <select name="genre_id" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
                    <option value="">{{ __('Select Genre') }}</option>
                    @foreach($genres as $genre)
                    <option value="{{ $genre->id }}" {{ old('genre_id', $track->genre_id) == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Duration (seconds) *') }}</label>
                <input type="number" name="duration" value="{{ old('duration', $track->duration) }}" required min="1" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Track Number') }}</label>
                <input type="number" name="track_number" value="{{ old('track_number', $track->track_number) }}" min="0" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
            </div>
            <div class="flex items-end pb-1">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_explicit" value="1" {{ old('is_explicit', $track->is_explicit) ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
                    <span class="text-sm text-zinc-400">{{ __('Explicit Content') }}</span>
                </label>
            </div>
        </div>

        {{-- Audio File --}}
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Audio File') }}</label>
            @if($track->file_path)
            <div class="flex items-center gap-2 mb-2 p-2 bg-zinc-800/50 rounded-lg border border-zinc-700/30">
                <x-icon name="headphones" size="16" class="text-zinc-400 flex-shrink-0" />
                <span class="text-xs text-zinc-400 truncate">{{ $track->file_path }}</span>
            </div>
            @endif
            <div class="flex gap-1 mb-2">
                <button type="button" data-audio-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white">{{ __('Upload File') }}</button>
                <button type="button" data-audio-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white">{{ __('URL / Path') }}</button>
            </div>
            <div data-audio-section="upload" class="hidden">
                <input type="file" name="audio_file" accept="audio/*" data-audio-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                <p data-audio-name class="text-xs text-zinc-500 mt-1.5 hidden"></p>
            </div>
            <div data-audio-section="url">
                <input type="text" name="file_path" value="{{ old('file_path', $track->file_path) }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="{{ __('tracks/song.mp3 or https://...') }}">
            </div>
        </div>

        {{-- Cover Image --}}
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Cover Image') }}</label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-cover-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white">{{ __('Upload File') }}</button>
                <button type="button" data-cover-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white">{{ __('URL') }}</button>
            </div>
            <div data-cover-section="upload" class="hidden">
                <div class="flex items-center gap-4">
                    <div class="relative w-24 h-24 rounded-xl overflow-hidden bg-zinc-800 border border-zinc-700/50 flex-shrink-0">
                        <img data-cover-preview class="w-full h-full object-cover hidden">
                        <img data-cover-existing class="w-full h-full object-cover" src="{{ $track->cover ? (str_starts_with($track->cover, 'http') ? $track->cover : '/storage/' . $track->cover) : '' }}">
                        <div data-cover-fallback class="w-full h-full flex items-center justify-center hidden">
                            <x-icon name="music-note" size="32" class="text-zinc-600" />
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="cover_file" accept="image/*" data-cover-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                        <p class="text-xs text-zinc-600 mt-1.5">{{ __('JPG, PNG, WebP. Max 5MB.') }}</p>
                    </div>
                </div>
            </div>
            <div data-cover-section="url">
                <input type="url" name="cover" value="{{ old('cover', $track->cover) }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="{{ __('https://...') }}">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800/50">
            <a href="/admin/tracks" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">{{ __('Cancel') }}</a>
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Update Track') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>
