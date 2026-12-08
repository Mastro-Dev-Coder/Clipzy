<x-layout :title="'Vai in Live · ' . \App\Models\AppSetting::get('site_name')">
    <section class="mx-auto max-w-[1360px]">

        <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
            <div class="rounded-2xl border border-zinc-200/40 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-4 backdrop-blur-xl">
                <div id="live-preview" class="relative aspect-video overflow-hidden rounded-xl bg-zinc-100/80 dark:bg-zinc-800">
                    <video id="local-video" autoplay muted playsinline class="h-full w-full object-cover"></video>
                    <div id="preview-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-zinc-500">
                        <x-icon.solar name="live" class="h-12 w-12" />
                        <p class="mt-3 text-sm font-medium">Attiva fotocamera e microfono per iniziare</p>
                    </div>
                    <div id="live-badge" class="absolute left-3 top-3 hidden items-center gap-1.5 rounded-full bg-rose-500 px-2.5 py-1 text-xs font-bold text-white shadow-lg">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>
                        IN DIRETTA
                    </div>
                    <div id="stream-duration" class="absolute right-3 top-3 hidden items-center gap-1 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                        <x-icon.solar name="clock-circle" class="h-3.5 w-3.5" />
                        <span id="duration-display">00:00</span>
                    </div>
                    <div id="viewer-count" class="absolute bottom-3 right-3 hidden items-center gap-1.5 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                        <x-icon.solar name="eye" class="h-3.5 w-3.5" />
                        <span id="viewer-display">0</span> spettatori
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <button id="toggle-camera" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-zinc-200/60 bg-white/80 dark:border-zinc-600/40 dark:bg-zinc-800/40 text-zinc-500 dark:text-zinc-400 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                        <x-icon.solar name="video-frame" class="h-5 w-5" />
                    </button>
                    <button id="toggle-mic" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-zinc-200/60 bg-white/80 dark:border-zinc-600/40 dark:bg-zinc-800/40 text-zinc-500 dark:text-zinc-400 transition-colors hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                        <x-icon.solar name="volume-loud" class="h-5 w-5" />
                    </button>
                    <div class="ml-auto flex items-center gap-2">
                        <select id="camera-select" class="rounded-lg border border-zinc-200/60 bg-zinc-100 dark:border-zinc-600/30 dark:bg-zinc-800/50 px-3 py-1.5 text-xs text-zinc-700 dark:text-zinc-300 focus:outline-none">
                            <option value="">Fotocamera predefinita</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-zinc-200/40 bg-white/80 dark:border-zinc-700/20 dark:bg-zinc-900/15 p-4 backdrop-blur-xl">
                <h2 class="mb-4 text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ __('live.create_settings') }}</h2>

                <form id="stream-form" method="POST" action="{{ route('live.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="title" class="mb-1.5 block text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ __('live.title_label') }}</label>
                        <input type="text" id="title" name="title" required maxlength="255" placeholder="Inserisci un titolo per la tua live..."
                            class="w-full rounded-lg border border-zinc-200/60 bg-white dark:border-zinc-600/30 dark:bg-zinc-800/50 px-4 py-2.5 text-sm text-zinc-800 dark:text-zinc-200 placeholder:text-zinc-500 focus:border-zinc-400 focus:outline-none">
                    </div>
                    <div>
                        <label for="description" class="mb-1.5 block text-xs font-medium text-zinc-500 dark:text-zinc-400">Descrizione <span class="text-zinc-500">(opzionale)</span></label>
                        <textarea id="description" name="description" rows="3" maxlength="1000" placeholder="Descrivi la tua live..."
                            class="w-full resize-none rounded-lg border border-zinc-200/60 bg-white dark:border-zinc-600/30 dark:bg-zinc-800/50 px-4 py-2.5 text-sm text-zinc-800 dark:text-zinc-200 placeholder:text-zinc-500 focus:border-zinc-400 focus:outline-none"></textarea>
                    </div>

                    <div id="stream-setup" class="space-y-3">
                        <button id="start-preview" type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-lg border border-zinc-200/60 bg-white/80 dark:border-zinc-600/30 dark:bg-zinc-800/40 px-4 py-3 text-sm font-semibold text-zinc-700 dark:text-zinc-300 transition-all duration-200 hover:bg-zinc-100 dark:hover:bg-zinc-700/50">
                            <x-icon.solar name="video-frame" class="h-5 w-5" />
                            Attiva fotocamera e microfono
                        </button>

                        <button id="go-live" type="submit" disabled
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-rose-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/20 transition-all duration-200 hover:bg-rose-600 disabled:cursor-not-allowed disabled:opacity-40">
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                            Vai in diretta
                        </button>
                    </div>

                    <div id="stream-live-controls" class="hidden space-y-3">
                        <div class="rounded-lg border border-rose-500/30 bg-rose-500/10 p-3 text-center">
                            <p class="text-sm font-semibold text-rose-400">In diretta!</p>
                            <p class="text-xs text-rose-300/60">{{ __('live.public_hint') }}</p>
                        </div>
                        <button id="end-live" type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-lg border border-zinc-200/60 bg-white/80 dark:border-zinc-600/30 dark:bg-zinc-800/40 px-4 py-3 text-sm font-semibold text-zinc-500 dark:text-zinc-400 transition-all duration-200 hover:bg-red-500/10 hover:text-red-400">
                            <x-icon.solar name="close-circle" class="h-5 w-5" />
                            Termina live
                        </button>
                    </div>
                </form>

                <div class="mt-4 rounded-lg border border-zinc-200/60 bg-white/80 dark:border-zinc-700/30 dark:bg-zinc-800/30 p-3">
                    <div class="flex items-start gap-2">
                        <x-icon.solar name="bell" class="mt-0.5 h-4 w-4 shrink-0 text-zinc-500" />
                        <p class="text-xs leading-5 text-zinc-500">
                            La live viene trasmessa in peer-to-peer tramite WebRTC. Gli spettatori si connettono direttamente al tuo browser.
                            Per una migliore esperienza, assicurati di avere una connessione stabile.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const localVideo = document.getElementById('local-video');
        const previewPlaceholder = document.getElementById('preview-placeholder');
        const liveBadge = document.getElementById('live-badge');
        const streamDuration = document.getElementById('stream-duration');
        const viewerCount = document.getElementById('viewer-count');
        const durationDisplay = document.getElementById('duration-display');
        const viewerDisplay = document.getElementById('viewer-display');
        const startPreviewBtn = document.getElementById('start-preview');
        const goLiveBtn = document.getElementById('go-live');
        const endLiveBtn = document.getElementById('end-live');
        const streamForm = document.getElementById('stream-form');
        const streamSetup = document.getElementById('stream-setup');
        const streamLiveControls = document.getElementById('stream-live-controls');
        const toggleCameraBtn = document.getElementById('toggle-camera');
        const toggleMicBtn = document.getElementById('toggle-mic');
        const cameraSelect = document.getElementById('camera-select');
        const titleInput = document.getElementById('title');

        let localStream = null;
        let peerConnection = null;
        let isLive = false;
        let streamId = null;
        let durationInterval = null;
        let heartbeatInterval = null;
        let startTime = null;

        async function getDevices() {
            try {
                const devices = await navigator.mediaDevices.enumerateDevices();
                const videoDevices = devices.filter(d => d.kind === 'videoinput');
                cameraSelect.innerHTML = '<option value="">Fotocamera predefinita</option>';
                videoDevices.forEach(device => {
                    const opt = document.createElement('option');
                    opt.value = device.deviceId;
                    opt.text = device.label || `Camera ${cameraSelect.options.length}`;
                    cameraSelect.appendChild(opt);
                });
            } catch (e) {}
        }

        async function startPreview() {
            try {
                const constraints = {
                    video: {
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: 'user'
                    },
                    audio: true
                };

                const deviceId = cameraSelect.value;
                if (deviceId) {
                    constraints.video = { ...constraints.video, deviceId: { exact: deviceId } };
                }

                localStream = await navigator.mediaDevices.getUserMedia(constraints);
                localVideo.srcObject = localStream;
                localVideo.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
                startPreviewBtn.innerHTML = `
                    <x-icon.solar name="expand" class="h-5 w-5" />
                    Cambia fotocamera
                `;
                goLiveBtn.disabled = false;
                getDevices();
            } catch (err) {
                alert('Errore: ' + err.message);
            }
        }

        startPreviewBtn.addEventListener('click', startPreview);
        cameraSelect.addEventListener('change', function() {
            if (localStream) {
                localStream.getTracks().forEach(t => t.stop());
                startPreview();
            }
        });

        toggleCameraBtn.addEventListener('click', function() {
            if (!localStream) return;
            const track = localStream.getVideoTracks()[0];
            if (track) {
                track.enabled = !track.enabled;
                toggleCameraBtn.classList.toggle('text-rose-400', !track.enabled);
                toggleCameraBtn.classList.toggle('text-zinc-500 dark:text-zinc-400', track.enabled);
            }
        });

        toggleMicBtn.addEventListener('click', function() {
            if (!localStream) return;
            const track = localStream.getAudioTracks()[0];
            if (track) {
                track.enabled = !track.enabled;
                toggleMicBtn.classList.toggle('text-rose-400', !track.enabled);
                toggleMicBtn.classList.toggle('text-zinc-500 dark:text-zinc-400', track.enabled);
            }
        });

        streamForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (!titleInput.value.trim()) return;

            const formData = new FormData(streamForm);
            try {
                const response = await fetch(streamForm.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });

                if (!response.ok) throw new Error('Failed to create stream');

                const data = await response.json();
                streamId = data.stream_id || data.live?.id;

                if (streamId) {
                    await startStreaming(streamId);
                } else {
                    window.location.href = response.url;
                }
            } catch (err) {
                // Fallback: submit normally
                streamForm.submit();
            }
        });

        async function startStreaming(liveId) {
            isLive = true;
            startTime = Date.now();

            streamSetup.classList.add('hidden');
            streamLiveControls.classList.remove('hidden');
            liveBadge.classList.remove('hidden');
            streamDuration.classList.remove('hidden');
            viewerCount.classList.remove('hidden');

            durationInterval = setInterval(() => {
                const elapsed = Math.floor((Date.now() - startTime) / 1000);
                const mins = String(Math.floor(elapsed / 60)).padStart(2, '0');
                const secs = String(elapsed % 60).padStart(2, '0');
                durationDisplay.textContent = `${mins}:${secs}`;
            }, 1000);

            heartbeatInterval = setInterval(async () => {
                try {
                    const res = await fetch(`/live/${liveId}/heartbeat`);
                    const data = await res.json();
                    viewerDisplay.textContent = data.viewers || 0;
                } catch (e) {}
            }, 5000);

            await setupWebRTC(liveId);
        }

        async function setupWebRTC(liveId) {
            const config = {
                iceServers: [
                    { urls: 'stun:stun.l.google.com:19302' },
                    { urls: 'stun:stun1.l.google.com:19302' }
                ]
            };

            peerConnection = new RTCPeerConnection(config);
            localStream.getTracks().forEach(track => {
                peerConnection.addTrack(track, localStream);
            });

            const offer = await peerConnection.createOffer();
            await peerConnection.setLocalDescription(offer);

            await fetch(`/live/${liveId}/signal`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    type: 'offer',
                    data: JSON.stringify(peerConnection.localDescription)
                })
            });

            peerConnection.onicecandidate = async (event) => {
                if (event.candidate) {
                    await fetch(`/live/${liveId}/signal`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            type: 'ice',
                            data: JSON.stringify(event.candidate)
                        })
                    });
                }
            };

            // Poll for viewer answers
            pollForAnswers(liveId);
        }

        async function pollForAnswers(liveId) {
            while (isLive) {
                try {
                    const res = await fetch(`/live/${liveId}/signal?type=answer&all=1`);
                    const answers = await res.json();
                    if (answers && typeof answers === 'object') {
                        for (const [viewerId, answerData] of Object.entries(answers)) {
                            if (viewerId !== 'broadcaster' && typeof answerData === 'string') {
                                try {
                                    const answer = JSON.parse(answerData);
                                    if (answer && answer.type === 'answer') {
                                        await peerConnection.setRemoteDescription(new RTCSessionDescription(answer));
                                    }
                                } catch (e) {}
                            }
                        }
                    }
                } catch (e) {}
                await new Promise(r => setTimeout(r, 2000));
            }
        }

        endLiveBtn.addEventListener('click', async function() {
            if (!streamId) return;
            isLive = false;
            if (durationInterval) clearInterval(durationInterval);
            if (heartbeatInterval) clearInterval(heartbeatInterval);
            if (peerConnection) peerConnection.close();
            if (localStream) localStream.getTracks().forEach(t => t.stop());

            try {
                await fetch(`/live/${streamId}/end`, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
            } catch (e) {}

            window.location.href = '{{ route('live.index') }}';
        });

        getDevices();
    });
    </script>
    @endpush
</x-layout>
