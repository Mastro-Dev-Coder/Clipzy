<div>
    @auth
        @if (auth()->user()->id !== $user->id)
            <button wire:click="toggleFollow" type="button" 
                class="px-6 py-2 rounded-full font-semibold transition {{ $isFollowing ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-zinc-100 text-zinc-900 hover:bg-zinc-200' }}">
                {{ $isFollowing ? __('profile.unfollow') : __('profile.follow') }}
            </button>
        @endif
    @endauth
    @guest
        <a href="{{ route('login') }}" type="button" 
            class="px-6 py-2 rounded-full font-semibold bg-zinc-100 text-zinc-900 hover:bg-zinc-200 transition">
            {{ __("profile.follow") }}
        </a>
    @endguest
</div>
