<x-admin-layout :title="__('admin.user_title', ['name' => $user->name])">
<div class="mb-6">
<a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-amber-600 hover:text-amber-700 dark:text-amber-400">
<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
</svg> {{ __('admin.back_to_users') }} </a>
</div>
<div class="mb-8 overflow-hidden rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 backdrop-blur-xl">
<div class="bg-gradient-to-r from-amber-500/10 to-orange-500/10 px-8 py-8 dark:from-amber-500/5 dark:to-orange-500/5">
<div class="flex flex-wrap items-center gap-6">
<div class="relative h-20 w-20 shrink-0">
@if ($user->avatar_url)
<img src="{{ $user->avatar_url }}" alt="Avatar di {{ $user->name }}" class="h-20 w-20 rounded-full object-cover shadow-lg ring-4 ring-white/50 dark:ring-zinc-900/50" loading="lazy">
@else
<span class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-teal-400 to-orange-500 text-2xl font-bold text-white shadow-lg ring-4 ring-white/50 dark:ring-zinc-900/50">{{ $user->initials() }}</span>
@endif
</div>
<div class="min-w-0 flex-1">
<div class="flex flex-wrap items-center gap-3">
<h2 class="text-2xl font-bold tracking-tight text-zinc-800 dark:text-zinc-100">{{ $user->name }}</h2> @php $roleColors = [ 'admin' => 'bg-amber-500/12 text-amber-400', 'creator' => 'bg-teal-500/12 text-teal-400', 'user' => 'bg-zinc-500/12 text-zinc-500 dark:text-zinc-400', ]; @endphp <span class="rounded-lg px-2.5 py-1 text-[11px] font-semibold uppercase {{ $roleColors[$user->role] ?? $roleColors['user'] }}">{{ $user->role }}</span> @if ($user->is_banned) <span class="rounded-lg bg-rose-500/12 px-2.5 py-1 text-[11px] font-semibold text-rose-400">{{ __('admin.banned') }}</span> @endif @if ($user->monetization_enabled) <span class="rounded-lg bg-emerald-500/12 px-2.5 py-1 text-[11px] font-semibold text-emerald-400">{{ __('admin.monetization_active') }}</span> @endif </div>
<p class="mt-1 text-sm text-zinc-500">@ {{ $user->username }} · {{ $user->email }}</p> @if ($user->bio) <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400 dark:text-zinc-500 dark:text-zinc-400">{{ $user->bio }}</p> @endif </div>
</div>
</div>
<div class="grid grid-cols-2 gap-px bg-zinc-700/30 sm:grid-cols-4">
<div class="bg-white/80 dark:bg-zinc-900/40 px-6 py-4 ">
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">Video</p>
<p class="mt-1 text-xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($user->videos->count()) }}</p>
</div>
<div class="bg-white/80 dark:bg-zinc-900/40 px-6 py-4 ">
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.followers') }}</p>
<p class="mt-1 text-xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($user->followers->count()) }}</p>
</div>
<div class="bg-white/80 dark:bg-zinc-900/40 px-6 py-4 ">
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.following') }}</p>
<p class="mt-1 text-xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($user->following->count()) }}</p>
</div>
<div class="bg-white/80 dark:bg-zinc-900/40 px-6 py-4 ">
<p class="text-[11px] font-semibold uppercase tracking-widest text-zinc-500">{{ __('admin.total_earnings') }}</p>
<p class="mt-1 text-xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($user->earnings->sum('amount'), 2) }}€</p>
</div>
</div>
</div>
<div class="mb-8 rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.edit_user') }}</h3>
<form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-5 sm:grid-cols-2"> @csrf @method('PATCH') <div class="sm:col-span-2">
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.avatar') }}</label>
<div class="flex items-center gap-4">
<div class="h-12 w-12 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
@if ($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="" class="h-full w-full object-cover">@else<span class="flex h-full w-full items-center justify-center text-sm font-bold text-zinc-500">{{ $user->initials() }}</span>@endif
</div>
<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-zinc-500 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500/10 file:px-3 file:py-2 file:font-semibold file:text-amber-600 hover:file:bg-amber-500/20 dark:file:text-amber-400">
</div>
</div><div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.name') }}</label>
<input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">Username</label>
<input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">Email</label>
<input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.role') }}</label>
<select name="role" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
<option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>{{ __('admin.user') }}</option>
<option value="creator" {{ $user->role === 'creator' ? 'selected' : '' }}>Creator</option>
<option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
</select>
</div>
<div class="sm:col-span-2">
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">Bio</label>
<textarea name="bio" rows="3" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">{{ old('bio', $user->bio) }}</textarea>
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.website') }}</label>
<input type="url" name="website_url" value="{{ old('website_url', $user->website_url) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div class="flex items-center gap-6">
<label class="flex items-center gap-2.5 cursor-pointer">
<input type="checkbox" name="monetization_enabled" value="1" {{ $user->monetization_enabled ? 'checked' : '' }} class="h-4 w-4 rounded border-zinc-300 text-amber-600 focus:ring-amber-500 dark:border-zinc-600 dark:bg-zinc-800 bg-white">
<span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('admin.monetization_enabled') }}</span>
</label>
<label class="flex items-center gap-2.5 cursor-pointer">
<input type="checkbox" name="is_banned" value="1" {{ $user->is_banned ? 'checked' : '' }} class="h-4 w-4 rounded border-zinc-300 text-rose-600 focus:ring-rose-500 dark:border-zinc-600 dark:bg-zinc-800 bg-white">
<span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('admin.banned') }}</span>
</label>
</div>
<div class="sm:col-span-2 flex justify-end">
<button type="submit" class="rounded-xl bg-amber-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-amber-700">{{ __('common.save_changes') }}</button>
</div>
</form>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 text-sm font-bold text-zinc-800 dark:text-zinc-100">{{ __('admin.recent_videos_title') }}</h3> @if ($user->videos->isNotEmpty()) <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-6"> @foreach ($user->videos->sortByDesc('created_at')->take(6) as $video) <div class="overflow-hidden rounded-xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white dark:bg-zinc-800/40 border-zinc-200/60 dark:border-zinc-700/30 ">
<div class="aspect-[9/16] bg-zinc-800/50"> @if ($video->thumbnail_url) <img src="{{ $video->thumbnail_url }}" alt="" class="h-full w-full object-cover" /> @endif </div>
<div class="p-2.5">
<p class="truncate text-xs font-semibold text-zinc-800 dark:text-zinc-100">{{ $video->title }}</p>
<p class="text-[10px] text-zinc-500 dark:text-zinc-400">{{ number_format($video->views_count) }} {{ __('admin.views_word') }}</p>
</div>
</div> @endforeach </div> @else <p class="py-6 text-center text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.no_videos_uploaded') }}</p> @endif </div>
</x-admin-layout>
