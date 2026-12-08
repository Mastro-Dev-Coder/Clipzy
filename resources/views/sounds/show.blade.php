<x-layout :title="$sound->title . ' · ' . \App\Models\AppSetting::get('site_name')">
    @php
        $creatorInitials = '';
        if ($creatorUser) {
            $creatorInitials = \Illuminate\Support\Str::of($creatorUser->name)->explode(' ')->take(2)->map(fn ($w) => \Illuminate\Support\Str::substr($w, 0, 1))->implode('');
        } else {
            $name = $sound->creator_name ?: 'S';
            $creatorInitials = mb_substr($name, 0, 1) . (mb_strlen($name) > 1 ? mb_substr($name, mb_strpos($name, ' ') + 1, 1) : '');
        }
    @endphp

    <style>
        #tt-wrap{position:relative;width:300px;height:200px;user-select:none;-webkit-user-select:none}
        #tt-case{position:absolute;inset:0;border-radius:12px;background:linear-gradient(145deg,#1c1c1e,#111113);box-shadow:0 12px 40px rgba(0,0,0,.6),inset 0 1px 0 rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06)}
        #tt-record{position:absolute;width:175px;height:175px;border-radius:50%;background:#181312;top:13px;left:15px;display:flex;align-items:center;justify-content:center}
        #tt-record::before,#tt-record::after{content:'';position:absolute;border-radius:50%;border:5px solid transparent}
        #tt-record::before{width:145px;height:145px;border-top-color:rgba(255,255,255,.025);border-bottom-color:rgba(255,255,255,.025)}
        #tt-record::after{width:105px;height:105px;border-top-color:rgba(255,255,255,.02);border-bottom-color:rgba(255,255,255,.02)}
        #tt-record .vinyl-sheen{position:absolute;inset:0;border-radius:50%;background:conic-gradient(from 200deg,transparent 0deg,rgba(255,255,255,.03) 15deg,transparent 40deg,transparent 360deg);pointer-events:none}
        #tt-label{width:66px;height:66px;border-radius:50%;position:relative;z-index:2;box-shadow:0 0 0 4px #1a1a1c,inset 0 0 6px rgba(0,0,0,.4);overflow:hidden}
        #tt-label img{width:100%;height:100%;object-fit:cover;border-radius:50%;display:block}
        #tt-label .initials{width:100%;height:100%;border-radius:50%;background:linear-gradient(135deg,var(--accent),#d946ef);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700}
        #tt-arm{position:absolute;top:18px;right:55px;width:6px;height:95px;background:linear-gradient(to right,#a1a1aa,#d4d4d8,#a1a1aa);transform-origin:3px 0;transition:transform .8s cubic-bezier(.4,0,.2,1);cursor:grab;touch-action:none;z-index:30;border-radius:2px;transform:rotate(0deg)}
        #tt-arm.playing{transform:rotate(30deg)}
        #tt-arm:active{cursor:grabbing}
        #tt-arm .arm-control{position:absolute;top:-13px;left:50%;transform:translateX(-50%);width:22px;height:22px;border-radius:50%;background:radial-gradient(circle at 40% 40%,#a1a1aa,#52525b);border:2px solid rgba(255,255,255,.1);box-shadow:0 2px 8px rgba(0,0,0,.4)}
        #tt-arm .arm-control::after{content:'';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:8px;height:8px;border-radius:50%;background:#27272a;border:1px solid rgba(255,255,255,.08)}
        #tt-arm::before{content:'';position:absolute;height:45px;width:6px;background:linear-gradient(to right,#a1a1aa,#d4d4d8,#a1a1aa);transform:rotate(30deg);bottom:-38px;right:10px;border-radius:2px}
        #tt-arm::after{content:'';position:absolute;height:0;width:10px;border-top:16px solid #a1a1aa;border-left:3px solid transparent;border-right:3px solid transparent;top:108px;right:12px;transform:rotate(30deg)}
        #seek-slider{-webkit-appearance:none;appearance:none !important;width:100%;height:6px;border-radius:3px;background:linear-gradient(to right,var(--accent) 0%,var(--accent) var(--val,0%),rgba(255,255,255,0.12) var(--val,0%),rgba(255,255,255,0.12) 100%) !important;outline:none;cursor:pointer}
        #seek-slider::-webkit-slider-runnable-track{height:6px;border-radius:3px;background:transparent}
        #seek-slider::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:16px;height:16px;border-radius:50%;background:#fff;box-shadow:0 0 6px rgba(0,0,0,.4);cursor:pointer;border:none;margin-top:-5px}
        #seek-slider::-moz-range{height:6px;border-radius:3px;background:transparent;border:none}
        #seek-slider::-moz-range-progress{height:6px;border-radius:3px;background:var(--accent)}
        #seek-slider::-moz-range-track{height:6px;border-radius:3px;background:rgba(255,255,255,0.12)}
        #seek-slider::-moz-range-thumb{width:16px;height:16px;border-radius:50%;background:#fff;box-shadow:0 0 6px rgba(0,0,0,.4);cursor:pointer;border:none}
    </style>

    <section class="mx-auto max-w-[1260px] space-y-6">
        <div class="overflow-hidden rounded-[28px] border border-white/[0.08] shadow-[0_28px_70px_rgba(0,0,0,0.38)]" id="sound-hero">
            <div class="relative p-6 lg:p-10" id="hero-bg" style="background: linear-gradient(135deg, #0c0c0e 0%, #110e14 50%, #0e0c10 100%);">
                <div class="absolute inset-0 opacity-0 transition-opacity duration-1000" id="ambient-glow"
                    style="background: radial-gradient(500px circle at 50% 45%, rgba(37,244,238,0.18), transparent 70%);"></div>

                <div class="relative z-10 flex flex-col items-center gap-8 lg:flex-row lg:items-start">
                    <div class="flex-shrink-0">
                        <div id="tt-wrap">
                            <div id="tt-case"></div>
                            <div id="tt-record">
                                <div class="vinyl-sheen"></div>
                                <div id="tt-label">
                                    @if ($creatorUser?->avatar_url)
                                        <img src="{{ $creatorUser->avatar_url }}" alt="{{ $sound->creator_name }}">
                                    @else
                                        <div class="initials">{{ $creatorInitials }}</div>
                                    @endif
                                </div>
                            </div>
                            <div id="tt-arm">
                                <div class="arm-control"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 text-center lg:text-left">
                        <p class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">
                            <x-icon.solar name="music-note-2" class="h-4 w-4" />
                            Sound
                        </p>
                        <h1 class="mt-2 text-3xl font-bold text-white lg:text-4xl">{{ $sound->title }}</h1>
                        <p class="mt-1 text-base text-zinc-500 dark:text-zinc-400">
                            {{ $sound->creator_name ?: __('sounds.original_creator') }}</p>

                        <div class="mt-4 flex flex-wrap justify-center gap-2 lg:justify-start">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <x-icon.solar name="play-circle" class="h-4 w-4 text-(--accent)" />
                                {{ number_format($sound->uses_count) }} utilizzi
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                <x-icon.solar name="video-frame" class="h-4 w-4 text-(--accent)" />
                                {{ __('sounds.count_videos', ['count' => $videos->total()]) }}
                            </span>
                            @if ($sound->duration)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 px-3.5 py-1.5 text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                    <x-icon.solar name="clock-circle" class="h-4 w-4 text-(--accent)" />
                                    {{ gmdate('i:s', $sound->duration) }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            @if ($sound->audio_url)
                                <button id="hero-play-btn" type="button"
                                    class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-(--accent)/30 transition-all hover:opacity-90 active:scale-95" style="background: var(--accent-grad)">
                                    <x-icon.solar name="play" id="hero-play-icon" class="h-4 w-4" />
                                    <x-icon.solar name="pause" id="hero-pause-icon" class="hidden h-4 w-4" />
                                    <span id="hero-play-label">Ascolta</span>
                                </button>
                            @endif

                            <a href="{{ route('videos.upload', ['sound' => $sound->slug, 'is_reel' => 1]) }}"
                                class="inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-(--accent)/40 transition-all hover:opacity-90 hover:shadow-(--accent)/60 active:scale-95" style="background: var(--accent-grad)">
                                <x-icon.solar name="camera" class="h-4 w-4" />
                                Usa in Reels
                            </a>

                            @auth
                                <button id="save-sound-btn" data-sound-id="{{ $sound->id }}"
                                    class="inline-flex items-center gap-2 rounded-full border px-6 py-2.5 text-sm font-semibold transition-all {{ $isSaved ? 'border-(--accent)/40 bg-(--accent)/10 text-(--accent) hover:bg-(--accent)/20' : 'border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 text-zinc-800 dark:text-zinc-200 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-white/10 dark:hover:text-white' }}">
                                    <x-icon.solar name="heart" id="save-icon"
                                        class="h-4 w-4 {{ $isSaved ? 'fill-current' : '' }}" />
                                    <span id="save-label">{{ $isSaved ? __('sounds.saved_label') : __('common.save') }}</span>
                                </button>
                            @endauth

                            <button id="share-sound-btn"
                                class="inline-flex items-center gap-2 rounded-full border border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 px-5 py-2.5 text-sm font-semibold text-zinc-800 dark:text-zinc-200 transition-all hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-white/10 dark:hover:text-white"
                                data-url="{{ route('sounds.show', $sound) }}">
                                <x-icon.solar name="share" class="h-4 w-4" />
                                {{ __("sounds.share") }}
                            </button>
                        </div>

                        @if ($sound->audio_url)
                            <div class="mt-6 hidden">
                                <audio id="sound-audio" preload="auto" loop>
                                    <source src="{{ $sound->audio_url }}" type="audio/mpeg">
                                </audio>
                            </div>
                            <div class="mt-4 flex items-center gap-4">
                                <button id="play-btn" type="button" aria-label="Play / Pause"
                                    class="flex h-12 w-12 items-center justify-center rounded-full text-white shadow-lg shadow-(--accent)/30 transition-all hover:opacity-90 hover:scale-105 active:scale-95" style="background: var(--accent-grad)">
                                    <x-icon.solar name="play" id="play-icon" class="h-5 w-5" />
                                    <x-icon.solar name="pause" id="pause-icon" class="hidden h-5 w-5" />
                                </button>
                                <div class="flex-1 max-w-xs">
                                    <input type="range" id="seek-slider" min="0" max="100" value="0"
                                        style="--val: 0%"
                                        class="w-full h-1.5 rounded-full cursor-pointer">
                                </div>
                                <span id="time-display"
                                    class="text-xs tabular-nums text-zinc-500 dark:text-zinc-400">0:00</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-white/[0.08] bg-[#121212] p-5 lg:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="inline-flex items-center gap-2 text-lg font-semibold text-white">
                        <x-icon.solar name="clapperboard-play" class="h-5 w-5 text-(--accent)" />
                        {{ __("sounds.videos_using") }}
                    </h2>
                    <a href="{{ route('reels.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200/60 dark:border-white/15 bg-white/80 dark:bg-white/5 px-4 py-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 transition-all hover:bg-white/10 hover:text-white">
                        <x-icon.solar name="arrow-right" class="h-3.5 w-3.5" />
                        Vai ai reels
                    </a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($videos as $video)
                        @include('videos.partials.reel-card', ['video' => $video])
                    @empty
                        <div class="col-span-full rounded-2xl border border-white/[0.08] bg-white/[0.03] p-8 text-center text-zinc-400">
                            {{ __("sounds.none_linked") }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div>{{ $videos->links() }}</div>
    </section>

    @if ($sound->audio_url)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var audio = document.getElementById('sound-audio');
                var playBtn = document.getElementById('play-btn');
                var playIcon = document.getElementById('play-icon');
                var pauseIcon = document.getElementById('pause-icon');
                var heroPlayBtn = document.getElementById('hero-play-btn');
                var heroPlayIcon = document.getElementById('hero-play-icon');
                var heroPauseIcon = document.getElementById('hero-pause-icon');
                var heroPlayLabel = document.getElementById('hero-play-label');
                var seekSlider = document.getElementById('seek-slider');
                var timeDisplay = document.getElementById('time-display');
                var record = document.getElementById('tt-record');
                var label = document.getElementById('tt-label');
                var arm = document.getElementById('tt-arm');
                var ambientGlow = document.getElementById('ambient-glow');

                var isPlaying = false;
                var rotation = 0;
                var animFrame = null;
                var lastTime = 0;
                var speed = 0;
                var ambientInterval = null;
                var ambientIndex = 0;
                var decay = 0.985;
                var seekRaf = null;

                function updateSeek() {
                    if (audio.duration && isFinite(audio.duration)) {
                        var pct = (audio.currentTime / audio.duration) * 100;
                        seekSlider.value = pct;
                        seekSlider.style.setProperty('--val', pct + '%');
                        timeDisplay.textContent = formatTime(audio.currentTime);
                    }
                    if (isPlaying) {
                        seekRaf = requestAnimationFrame(updateSeek);
                    }
                }

                var colors = [
                    'radial-gradient(500px circle at 30% 40%, rgba(37,244,238,0.18), transparent 70%)',
                    'radial-gradient(500px circle at 30% 40%, rgba(254,44,85,0.18), transparent 70%)',
                    'radial-gradient(500px circle at 30% 40%, rgba(168,85,247,0.15), transparent 70%)',
                    'radial-gradient(500px circle at 30% 40%, rgba(37,244,238,0.15), transparent 70%)',
                    'radial-gradient(500px circle at 30% 40%, rgba(254,44,85,0.13), transparent 70%)'
                ];

                function animate(ts) {
                    if (!lastTime) lastTime = ts;
                    var dt = Math.min(ts - lastTime, 50);
                    lastTime = ts;

                    if (isPlaying) {
                        speed = Math.min(speed + 0.003 * dt, 4.5);
                    } else {
                        speed *= Math.pow(decay, dt);
                        if (speed < 0.01) speed = 0;
                    }

                    rotation = (rotation + speed * dt) % 360;
                    record.style.transform = 'rotate(' + rotation + 'deg)';
                    label.style.transform = 'rotate(' + (-rotation) + 'deg)';

                    if (speed > 0 || isPlaying) {
                        animFrame = requestAnimationFrame(animate);
                    } else {
                        animFrame = null;
                    }
                }

                function startSpin() {
                    if (!animFrame) {
                        lastTime = 0;
                        animFrame = requestAnimationFrame(animate);
                    }
                }

                function formatTime(s) {
                    var m = Math.floor(s / 60);
                    var sec = Math.floor(s % 60);
                    return m + ':' + (sec < 10 ? '0' : '') + sec;
                }

                function startAmbient() {
                    ambientGlow.style.background = colors[0];
                    ambientGlow.style.opacity = '0.2';
                    ambientInterval = setInterval(function() {
                        ambientIndex = (ambientIndex + 1) % colors.length;
                        ambientGlow.style.opacity = '0';
                        setTimeout(function() {
                            ambientGlow.style.background = colors[ambientIndex];
                            ambientGlow.style.opacity = '0.2';
                        }, 400);
                    }, 3000);
                }

                function stopAmbient() {
                    if (ambientInterval) {
                        clearInterval(ambientInterval);
                        ambientInterval = null;
                    }
                    ambientGlow.style.opacity = '0';
                }

                function setPlayUI(playing) {
                    playIcon.classList.toggle('hidden', playing);
                    pauseIcon.classList.toggle('hidden', !playing);
                    if (heroPlayBtn) {
                        heroPlayIcon.classList.toggle('hidden', playing);
                        heroPauseIcon.classList.toggle('hidden', !playing);
                        heroPlayLabel.textContent = playing ? 'Stop' : 'Ascolta';
                    }
                }

                function doPlay() {
                    audio.play();
                    isPlaying = true;
                    arm.classList.add('playing');
                    startSpin();
                    startAmbient();
                    setPlayUI(true);
                    seekRaf = requestAnimationFrame(updateSeek);
                }

                function doStop() {
                    audio.pause();
                    isPlaying = false;
                    arm.classList.remove('playing');
                    stopAmbient();
                    setPlayUI(false);
                    if (seekRaf) { cancelAnimationFrame(seekRaf); seekRaf = null; }
                }

                function togglePlay() {
                    if (isPlaying) { doStop(); } else { doPlay(); }
                }

                playBtn.addEventListener('click', togglePlay);
                if (heroPlayBtn) heroPlayBtn.addEventListener('click', togglePlay);

                var dragging = false;
                var dragStartY = 0;
                var dragStartAngle = 0;

                arm.addEventListener('pointerdown', function(e) {
                    dragging = true;
                    dragStartY = e.clientY;
                    dragStartAngle = isPlaying ? 30 : 0;
                    arm.style.transition = 'none';
                    arm.setPointerCapture(e.pointerId);
                    e.preventDefault();
                });

                arm.addEventListener('pointermove', function(e) {
                    if (!dragging) return;
                    var dy = (e.clientY - dragStartY) * 0.5;
                    var angle = Math.max(0, Math.min(30, dragStartAngle + dy));
                    arm.style.transform = 'rotate(' + angle + 'deg)';
                    arm._dragAngle = angle;
                });

                arm.addEventListener('pointerup', function() {
                    if (!dragging) return;
                    dragging = false;
                    arm.style.transition = 'transform .8s cubic-bezier(.4,0,.2,1)';
                    var angle = arm._dragAngle || 0;
                    if (angle > 15) {
                        arm.classList.add('playing');
                        arm.style.transform = '';
                        if (!isPlaying) doPlay();
                    } else {
                        arm.classList.remove('playing');
                        arm.style.transform = '';
                        if (isPlaying) doStop();
                    }
                });

                audio.addEventListener('loadedmetadata', function() {
                    timeDisplay.textContent = formatTime(0);
                    seekSlider.style.setProperty('--val', '0%');
                });

                audio.addEventListener('ended', function() {
                    doStop();
                    seekSlider.value = 0;
                    seekSlider.style.setProperty('--val', '0%');
                    timeDisplay.textContent = formatTime(0);
                });

                seekSlider.addEventListener('input', function() {
                    if (audio.duration) {
                        audio.currentTime = (this.value / 100) * audio.duration;
                        seekSlider.style.setProperty('--val', this.value + '%');
                    }
                });
            });
        </script>
    @endif

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var saveBtn = document.getElementById('save-sound-btn');
                if (saveBtn) {
                    saveBtn.addEventListener('click', function() {
                        var soundId = this.dataset.soundId;
                        var icon = document.getElementById('save-icon');
                        var label = document.getElementById('save-label');

                        fetch('/sounds/' + soundId + '/toggle-save', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                            })
                            .then(function(r) { return r.json(); })
                            .then(function(data) {
                                if (data.saved) {
                                    saveBtn.classList.remove('border-zinc-200/60', 'dark:border-white/15',
                                        'bg-white/80', 'dark:bg-white/5', 'text-zinc-800',
                                        'dark:text-zinc-200', 'hover:bg-zinc-100',
                                        'hover:text-zinc-700', 'dark:hover:bg-white/10',
                                        'dark:hover:text-white');
                                    saveBtn.classList.add('border-(--accent)/40', 'bg-(--accent)/10',
                                        'text-(--accent)', 'hover:bg-(--accent)/20');
                                    icon.classList.add('fill-current');
                                    label.textContent = {{ Js(__('sounds.saved_label')) }};
                                } else {
                                    saveBtn.classList.remove('border-(--accent)/40', 'bg-(--accent)/10',
                                        'text-(--accent)', 'hover:bg-(--accent)/20');
                                    saveBtn.classList.add('border-zinc-200/60', 'dark:border-white/15',
                                        'bg-white/80', 'dark:bg-white/5', 'text-zinc-800',
                                        'dark:text-zinc-200', 'hover:bg-zinc-100',
                                        'hover:text-zinc-700', 'dark:hover:bg-white/10',
                                        'dark:hover:text-white');
                                    icon.classList.remove('fill-current');
                                    label.textContent = {{ Js(__('common.save')) }};
                                }
                            });
                    });
                }
            });
        </script>
    @endauth

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var shareBtn = document.getElementById('share-sound-btn');
            if (shareBtn) {
                shareBtn.addEventListener('click', function() {
                    var url = this.dataset.url;
                    if (navigator.share) {
                        navigator.share({ url: url });
                    } else {
                        navigator.clipboard.writeText(url).then(function() {
                            var orig = shareBtn.innerHTML;
                            shareBtn.innerHTML = '<x-icon.solar name="check-circle" class="h-4 w-4" /> Link copiato';
                            setTimeout(function() { shareBtn.innerHTML = orig; }, 2000);
                        });
                    }
                });
            }
        });
    </script>
</x-layout>
