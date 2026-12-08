<x-layout :title="'{{ __('videos.edit_title') }} · ' . \App\Models\AppSetting::get('site_name')">
    <div class="mx-auto max-w-3xl rounded-[2rem] border border-zinc-200/60 dark:border-white/10 bg-white/80 dark:bg-white/5 p-8">
        <h1 class="text-3xl font-semibold text-zinc-800 dark:text-white">{{ __('videos.edit_title') }}</h1>
        <form method="POST" action="{{ route('videos.update', $video) }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ old('title', $video->title) }}" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">
            <textarea name="description" rows="4" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">{{ old('description', $video->description) }}</textarea>
            <select name="visibility" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">
                @foreach (['public' => 'Pubblico', 'followers' => 'Solo follower', 'private' => 'Privato'] as $value => $label)
                    <option value="{{ $value }}" @selected($video->visibility === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="sound_id" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">
                <option value="">{{ __('videos.no_sound') }}</option>
                @foreach ($sounds as $sound)
                    <option value="{{ $sound->id }}" @selected($video->sound_id === $sound->id)>{{ $sound->title }}</option>
                @endforeach
            </select>
            <input type="text" name="sound_title" placeholder="Nuovo suono personalizzato" class="w-full rounded-2xl border border-zinc-200/60 dark:border-white/10 bg-zinc-950 px-4 py-3 text-sm">
            <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                <input type="checkbox" name="monetization_enabled" value="1" @checked($video->monetization_enabled) class="rounded border-zinc-200 dark:border-white/20 bg-zinc-900">
                Monetizzazione attiva
            </label>
            <button class="rounded-full bg-white px-5 py-3 text-sm font-medium text-zinc-950">{{ __('common.save_changes') }}</button>
        </form>
        <form method="POST" action="{{ route('videos.destroy', $video) }}" class="mt-4">
            @csrf
            @method('DELETE')
            <button class="text-sm text-rose-300">{{ __('videos.delete_video') }}</button>
        </form>
    </div>
</x-layout>

