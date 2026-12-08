<x-admin-layout :title="__('admin.settings')">
<div class="mb-8">
<p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.system') }}</p>
<p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.settings_subtitle') }}</p>
</div>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6"> @csrf @method('PUT') <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
<svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>
</svg> {{ __('admin.branding') }} </h3>
 <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.site_name') }}</label>
<input type="text" name="site_name" value="{{ old('site_name', $siteName) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.site_logo') }}</label>
<input type="file" name="site_logo" accept="image/*" id="site-logo-input" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500/12 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-amber-600 dark:file:text-amber-400 backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:file:bg-amber-500/15 dark:file:text-amber-300">
<div class="mt-3 flex items-center gap-3">
@if ($siteLogo)
<img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo" class="h-12 w-12 rounded-lg object-cover ring-1 ring-white/10" id="logo-preview">
@else
<div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white/80 dark:bg-zinc-800/60 ring-1 ring-black/5 dark:ring-white/10" id="logo-preview-placeholder">
<x-icon.solar name="image" class="h-5 w-5 text-zinc-500" />
</div>
@endif
<div class="text-xs text-zinc-500">
<p class="font-medium text-zinc-500 dark:text-zinc-400">{{ __('admin.logo_preview') }}</p>
<p>{{ __('admin.formats_png_jpg_webp') }}</p>
</div>
</div>
</div>
</div>
<div class="mt-5">
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.favicon') }}</label>
<input type="file" name="site_favicon" accept="image/png,image/x-icon,image/svg+xml" id="site-favicon-input" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500/12 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-amber-600 dark:file:text-amber-400 backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:file:bg-amber-500/15 dark:file:text-amber-300">
<div class="mt-3 flex items-center gap-3">
@php $siteFavicon = App\Models\AppSetting::get('site_favicon'); @endphp
@if ($siteFavicon)
<img src="{{ asset('storage/' . $siteFavicon) }}" alt="Favicon" class="h-8 w-8 rounded object-cover ring-1 ring-white/10" id="favicon-preview">
@else
<div class="flex h-8 w-8 items-center justify-center rounded bg-white/80 dark:bg-zinc-800/60 ring-1 ring-black/5 dark:ring-white/10" id="favicon-preview-placeholder">
<x-icon.solar name="global" class="h-4 w-4 text-zinc-500" />
</div>
@endif
<div class="text-xs text-zinc-500">
<p class="font-medium text-zinc-500 dark:text-zinc-400">{{ __('admin.favicon_preview') }}</p>
<p>{{ __('admin.formats_favicon') }}</p>
</div>
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
<svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 019 9v.375M10.125 2.25A3.375 3.375 0 0113.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 013.375 3.375M9 15l2.25 2.25L15 12"/>
</svg> SEO </h3>
<div class="space-y-5">
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.seo_title') }}</label>
<input type="text" name="seo_title" value="{{ old('seo_title', $seoTitle) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.seo_description') }}</label>
<textarea name="seo_description" rows="3" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">{{ old('seo_description', $seoDescription) }}</textarea>
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.seo_keywords') }}</label>
<input type="text" name="seo_keywords" value="{{ old('seo_keywords', $seoKeywords) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20" placeholder="tag1, tag2, tag3">
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
<svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
</svg> {{ __('admin.monetization_upload') }} </h3>
<div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.rpm') }}</label>
<input type="number" step="0.01" name="rpm" value="{{ old('rpm', $rpm) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.payout_minimum') }}</label>
<input type="number" step="0.01" name="payout_minimum" value="{{ old('payout_minimum', $payoutMinimum) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
<div>
<label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.upload_max') }}</label>
<input type="number" name="max_upload_size" value="{{ old('max_upload_size', $maxUploadSize) }}" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
</div>
</div>
</div>
<div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
<h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
<svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/>
</svg> {{ __('admin.features') }} </h3>
<div class="flex justify-end">
<button type="submit" class="rounded-xl bg-amber-600 px-8 py-3 text-sm font-semibold text-white transition-colors hover:bg-amber-700"> {{ __('admin.save_settings') }} </button>
</div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoInput = document.getElementById('site-logo-input');
    if (logoInput) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                let preview = document.getElementById('logo-preview');
                if (!preview) {
                    const placeholder = document.getElementById('logo-preview-placeholder');
                    if (placeholder) {
                        const img = document.createElement('img');
                        img.id = 'logo-preview';
                        img.className = 'h-12 w-12 rounded-lg object-cover ring-1 ring-white/10';
                        img.alt = 'Logo';
                        placeholder.parentNode.replaceChild(img, placeholder);
                        preview = img;
                    }
                }
                if (preview) preview.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    const faviconInput = document.getElementById('site-favicon-input');
    if (faviconInput) {
        faviconInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(ev) {
                let preview = document.getElementById('favicon-preview');
                if (!preview) {
                    const placeholder = document.getElementById('favicon-preview-placeholder');
                    if (placeholder) {
                        const img = document.createElement('img');
                        img.id = 'favicon-preview';
                        img.className = 'h-8 w-8 rounded object-cover ring-1 ring-white/10';
                        img.alt = 'Favicon';
                        placeholder.parentNode.replaceChild(img, placeholder);
                        preview = img;
                    }
                }
                if (preview) preview.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
</x-admin-layout>