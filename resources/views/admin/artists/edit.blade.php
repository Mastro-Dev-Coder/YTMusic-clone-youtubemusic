<x-admin-layout title="Edit {{ $artist->name }} - Admin" header-title="Edit Artist" :header-subtitle="$artist->name">

<x-slot name="headerActions">
<a href="/admin/artists" class="flex items-center gap-2 text-sm text-zinc-400 hover:text-white transition-colors">
    <x-icon name="alt-arrow-left" size="16" />
    {{ __('Back') }}
</a>
</x-slot>
<div class="p-4 md:p-6 lg:p-8 max-w-2xl" data-component="artist-form" data-image-mode="url"
     data-existing-image="{{ $artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : '/storage/' . $artist->image) : '' }}">
    @if($errors->any())
    <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 mb-6">
        @foreach($errors->all() as $error)
        <p class="text-red-400 text-sm">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form method="POST" action="/admin/artists/{{ $artist->slug }}" enctype="multipart/form-data" class="space-y-5 bg-zinc-900/50 border border-zinc-800/50 rounded-xl p-6">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Name *') }}</label>
            <input type="text" name="name" value="{{ old('name', $artist->name) }}" required class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50">
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Bio') }}</label>
            <textarea name="bio" rows="4" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50 resize-none">{{ old('bio', $artist->bio) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-400 mb-1.5">{{ __('Image') }}</label>
            <div class="flex gap-1 mb-2">
                <button type="button" data-image-toggle="upload" class="px-3 py-1 rounded-lg text-xs font-medium transition-all text-zinc-500 hover:text-white">{{ __('Upload File') }}</button>
                <button type="button" data-image-toggle="url" class="px-3 py-1 rounded-lg text-xs font-medium transition-all bg-zinc-700 text-white">{{ __('URL') }}</button>
            </div>
            <div data-image-section="upload" class="hidden">
                <div class="flex items-center gap-4">
                    <div class="relative w-24 h-24 rounded-full overflow-hidden bg-zinc-800 border border-zinc-700/50 flex-shrink-0">
                        <img data-image-preview class="w-full h-full object-cover hidden">
                        <img data-image-existing class="w-full h-full object-cover" src="{{ $artist->image ? (str_starts_with($artist->image, 'http') ? $artist->image : '/storage/' . $artist->image) : '' }}">
                        <div data-image-fallback class="w-full h-full flex items-center justify-center hidden">
                            <x-icon name="user" size="32" class="text-zinc-600" />
                        </div>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="image_file" accept="image/*" data-image-file class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-500/20 file:text-red-400 hover:file:bg-red-500/30 file:cursor-pointer">
                        <p class="text-xs text-zinc-600 mt-1.5">{{ __('JPG, PNG, WebP. Max 5MB.') }}</p>
                    </div>
                </div>
            </div>
            <div data-image-section="url">
                <input type="url" name="image" value="{{ old('image', $artist->image) }}" class="w-full bg-zinc-800/80 border border-zinc-700/50 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-red-500/50" placeholder="{{ __('https://...') }}">
            </div>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="verified" value="1" {{ old('verified', $artist->verified) ? 'checked' : '' }} class="w-4 h-4 bg-zinc-800 border-zinc-700 rounded text-red-500 focus:ring-red-500/50">
            <label class="text-sm text-zinc-400">{{ __('Verified Artist') }}</label>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-zinc-800/50">
            <a href="/admin/artists" class="px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">{{ __('Cancel') }}</a>
            <button type="submit" class="bg-white text-black font-semibold px-6 py-2 rounded-full text-sm hover:bg-zinc-200 transition-colors">{{ __('Update Artist') }}</button>
        </div>
    </form>
</div>
</x-admin-layout>
