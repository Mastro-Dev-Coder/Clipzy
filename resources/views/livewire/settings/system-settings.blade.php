<div class="space-y-6">
    <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-6">
        <h2 class="text-2xl font-bold text-zinc-800 dark:text-zinc-100 mb-6">{{ __('settings.sys_title') }}</h2>

        @if (session('success'))
            <div class="rounded-lg bg-green-500/10 border border-green-500/20 p-3 mb-4 text-sm text-green-600 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6">
            <!-- Sezione Generale -->
            <div class="border-b border-zinc-700/30 pb-6">
                <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-4">Generale</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Nome Sito</label>
                        <input type="text" wire:model="site_name" 
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">URL Sito</label>
                        <input type="url" wire:model="site_url"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Descrizione</label>
                        <textarea wire:model="site_description" rows="3"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Email di Contatto</label>
                        <input type="email" wire:model="contact_email"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    </div>
                </div>
            </div>

            <!-- Sezione SEO -->
            <div class="border-b border-zinc-700/30 pb-6">
                <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-4">SEO</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Meta Title</label>
                        <input type="text" wire:model="seo_title" maxlength="60"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                        <p class="text-xs text-zinc-500 mt-1">{{ strlen($seo_title) }}/60</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Meta Description</label>
                        <textarea wire:model="seo_description" rows="2" maxlength="160"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500"></textarea>
                        <p class="text-xs text-zinc-500 mt-1">{{ strlen($seo_description) }}/160</p>
                    </div>
                </div>
            </div>

            <!-- Sezione Features -->
            <div class="border-b border-zinc-700/30 pb-6">
                <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-4">Features</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3">
                        <input type="checkbox" wire:model="maintenance_mode" class="w-4 h-4 rounded">
                        <span class="text-sm text-zinc-800 dark:text-zinc-100">Modalità Manutenzione</span>
                    </label>
                    <label class="flex items-center gap-3">
                        <input type="checkbox" wire:model="enable_registrations" class="w-4 h-4 rounded">
                        <span class="text-sm text-zinc-800 dark:text-zinc-100">Abilita Registrazioni</span>
                    </label>
                </div>
            </div>

            <!-- Sezione Video -->
            <div class="border-b border-zinc-700/30 pb-6">
                <h3 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100 mb-4">{{ __('settings.sys_video_limit') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Max Dimensione (MB)</label>
                        <input type="number" wire:model="max_video_size" min="1" max="2000"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Max Durata (secondi)</label>
                        <input type="number" wire:model="max_video_duration" min="1" max="3600"
                            class="w-full px-4 py-2 rounded-lg border border-zinc-600/30 bg-zinc-800/40 text-zinc-200 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-cyan-500 text-white font-semibold hover:bg-cyan-600 transition">
                    Salva Impostazioni
                </button>
                <button type="reset" class="flex-1 px-4 py-2 rounded-lg border border-zinc-700/30 text-zinc-800 dark:text-zinc-100 font-semibold hover:bg-zinc-800/40 transition">
                    Annulla
                </button>
            </div>
        </form>
    </div>
</div>
