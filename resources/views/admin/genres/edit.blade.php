<x-admin-layout title="Edit {{ $genre->name }} - Admin" header-title="Edit Genre" :header-subtitle="$genre->name">

<x-slot name="headerActions">
<a href="/admin/genres" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <x-icon name="alt-arrow-left" size="16" />
    {{ __('Back') }}
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl" data-component="genre-form" data-image-mode="url"
     data-existing-image="{{ $genre->image ? (str_starts_with($genre->image, 'http') ? $genre->image : '/storage/' . $genre->image) : '' }}">
    <form method="POST" action="/admin/genres/{{ $genre->slug }}" enctype="multipart/form-data" class="space-y-5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Name *') }}</label>
            <input type="text" name="name" value="{{ old('name', $genre->name) }}" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Color *') }}</label>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <input type="color" data-color-picker class="w-12 h-10 rounded-lg border border-zinc-700 bg-transparent cursor-pointer">
                </div>
                <input type="text" data-color-input name="color" value="{{ old('color', $genre->color) }}" required class="flex-1 bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:ring-2 focus:ring-red-500/50">
                <div data-color-swatch class="w-10 h-10 rounded-xl border border-zinc-700 flex-shrink-0 transition-colors duration-200" style="background-color: {{ $genre->color }}"></div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Description') }}</label>
            <textarea name="description" rows="3" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50 resize-none">{{ old('description', $genre->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Image') }}</label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-image-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white">{{ __('Upload File') }}</button>
                <button type="button" data-image-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white">{{ __('URL') }}</button>
            </div>
            <div data-image-section="upload" class="hidden">
                <div class="flex items-center gap-4">
                    <div class="relative w-24 h-24 rounded-xl overflow-hidden bg-zinc-800 border border-zinc-700/50 flex-shrink-0">
                        <img data-image-preview class="w-full h-full object-cover hidden">
                        <img data-image-existing class="w-full h-full object-cover" src="{{ $genre->image ? (str_starts_with($genre->image, 'http') ? $genre->image : '/storage/' . $genre->image) : '' }}">
                        <div data-image-fallback class="w-full h-full flex items-center justify-center hidden">
                            <x-icon name="music-library-2" size="32" class="text-zinc-600" />
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="image_file" accept="image/*" data-image-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                        <p class="text-xs text-zinc-600 mt-1.5">{{ __('JPG, PNG, WebP. Max 5MB.') }}</p>
                    </div>
                </div>
            </div>
            <div data-image-section="url">
                <input type="url" name="image" value="{{ old('image', $genre->image) }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="{{ __('https://...') }}">
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800/50">
            <a href="/admin/genres" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">{{ __('Cancel') }}</a>
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Update Genre') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>
