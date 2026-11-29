@props([
    'title' => 'Light Music'
])

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel="icon" href="/images/logoblack.png">
        <title>{{ $title }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-background text-foreground">
        <x-layout.nav />
        <main class="max-w-7xl mx-auto px-6 @auth pb-50 @endauth">
            {{ $slot }}
        </main>

        @auth
            @persist('music-player')
                <div
                    class="fixed bottom-0 inset-x-0 z-50 m-5 mb-0 p-5 bg-background/80"
                    x-data="{
                        volume: 0.7,
                        currentTime: 0,
                        duration: 0,
                        progress: 0,
                        isPlaying: false,
                        isMuted: false,
                        currentTrack: {
                            id: '',
                            title: '',
                            src: ''
                        },
                        queue: [],
                        queueIndex: -1,
                        playSong(detail) {
                            const current = this.queue[this.queueIndex];
                            if (current && current.src === detail.src) {
                                this.loadAndPlay(current);
                                return;
                            }
                            let matchIndex = this.queue.findIndex(
                                (item, i) => i > this.queueIndex && item.src === detail.src
                            );
                            if (matchIndex === -1) {
                                matchIndex = this.queue.findIndex(item => item.src === detail.src);
                            }
                            if (matchIndex !== -1) {
                                this.queueIndex = matchIndex;
                            } else {
                                this.queue.push({
                                    id: detail.id,
                                    title: detail.title,
                                    src: detail.src
                                });
                                this.queueIndex = this.queue.length - 1;
                            }
                            this.loadAndPlay(this.queue[this.queueIndex]);
                        },

                        addToQueue(detail) {
                            this.queue.push({
                                id: detail.id,
                                title: detail.title,
                                src: detail.src
                            });
                            if (this.queueIndex === -1) {
                                this.queueIndex = 0;
                                this.loadAndPlay(this.queue[0]);
                            }
                        },

                        nextSong() {
                            if (this.queue.length === 0) return;
                            this.queueIndex = (this.queueIndex + 1) % this.queue.length;
                            this.loadAndPlay(this.queue[this.queueIndex]);
                        },

                        prevSong() {
                            if (this.queue.length === 0) return;
                            this.queueIndex = (this.queueIndex - 1 + this.queue.length) % this.queue.length;
                            this.loadAndPlay(this.queue[this.queueIndex]);
                        },

                        loadAndPlay(track) {
                            this.currentTrack = { ...track };
                            this.$refs.audio.src = track.src;
                            this.$refs.audio.load();
                            this.isPlaying = true;
                            this.history(track);
                            this.$refs.audio.play().catch(err => console.error('Audio play failed:', err));
                        },

                        togglePlay() {
                            if (this.$refs.audio.paused) {
                                this.$refs.audio.play();
                                this.isPlaying = true;
                            } else {
                                this.$refs.audio.pause();
                                this.isPlaying = false;
                            }
                        },

                        updateProgress() {
                            this.currentTime = this.$refs.audio.currentTime;
                            this.duration = this.$refs.audio.duration || 0;
                            this.progress = this.duration > 0 ? (this.currentTime / this.duration) * 100 : 0;
                        },

                        seek(event) {
                            const rect = this.$refs.progressBar.getBoundingClientRect();
                            const percent = (event.clientX - rect.left) / rect.width;
                            this.$refs.audio.currentTime = percent * this.duration;
                        },

                        toggleMute() {
                            this.isMuted = !this.isMuted;
                            this.$refs.audio.muted = this.isMuted;
                            if (this.isMuted) {
                                this.$refs.audio.volume = 0;
                            } else {
                                this.$refs.audio.volume = this.volume;
                            }
                        },

                        updateVolume() {
                            this.$refs.audio.volume = this.volume;
                            this.isMuted = this.volume === 0;
                            this.$refs.audio.muted = this.isMuted;
                        },

                        formatTime(seconds) {
                            if (isNaN(seconds)) return '0:00';
                            const mins = Math.floor(seconds / 60);
                            const secs = Math.floor(seconds % 60);
                            return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
                        },

                        playPlaylist(detail) {
                            const tracks = Array.isArray(detail?.tracks) ? detail.tracks : [];
                            if (tracks.length === 0) return;

                            const startIndex = Math.max(0, Math.min(detail.startIndex ?? 0, tracks.length - 1));

                            this.queue = tracks.map(track => ({
                                id: track.id,
                                title: track.title,
                                src: track.src
                            }));
                            this.queueIndex = startIndex;
                            this.loadAndPlay(this.queue[this.queueIndex]);
                        },

                        history(track) {
                            axios.post(`/songs/${track.id}/history`)
                                .catch((error) => {
                                    console.error(error);
                                })
                        }
                    }"
                    @play-song.window="playSong($event.detail)"
                    @add-to-queue.window="addToQueue($event.detail)"
                    @play-playlist.window="playPlaylist($event.detail)"
                    >
                        <div class="flex items-center gap-2">
                            <span x-text="currentTrack.title || 'Nothing playing'"></span>
                        </div>

                        <div class="flex justify-between text-gray-500 dark:text-gray-400 text-sm mb-6 rtl:flex-row-reverse">
                            <span x-text="formatTime(currentTime)">0:00</span>
                            <span x-text="formatTime(duration)">0:00</span>
                        </div>

                        <div class="w-full mb-4">
                            <div
                                x-ref="progressBar"
                                @click="seek($event)"
                                class="relative w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden cursor-pointer group"
                            >
                                <div
                                    class="absolute top-0 left-0 h-full bg-primary rounded-full"
                                    :style="`width: ${progress}%`"
                                ></div>
                                <div
                                    class="absolute top-1/2 w-4 h-4 bg-primary rounded-full transform -translate-x-1/2 -translate-y-1/2 shadow-lg opacity-0 group-hover:opacity-100 transition-opacity"
                                    :style="`left: ${progress}%`"
                                ></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <button
                                @click="togglePlay"
                                class="text-white bg-primary hover:bg-primary/80 transition-colors rounded-full w-16 h-16 flex items-center justify-center shadow-lg"
                            >
                                <svg x-show="!isPlaying" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                    <path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.648c1.295.742 1.295 2.545 0 3.286L7.279 20.99c-1.25.717-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />
                                </svg>
                                <svg x-show="isPlaying" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 ml-1" style="display: none;">
                                    <path fill-rule="evenodd" d="M6.75 5.25a.75.75 0 00-.75.75v12a.75.75 0 00.75.75h.75a.75.75 0 00.75-.75V6a.75.75 0 00-.75-.75H6.75zm5.25 0a.75.75 0 00-.75.75v12a.75.75 0 00.75.75h.75a.75.75 0 00.75-.75V6a.75.75 0 00-.75-.75h-.75z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div>
                                <button type="button" @click="prevSong()">
                                    <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </button>
                                <button type="button" @click="nextSong()">
                                    <svg xmlns="http://w3.org" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            </div>

                            <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                <button
                                    @click="toggleMute"
                                    class="text-gray-500 dark:text-gray-400 hover:text-primary transition-colors"
                                    :class="{ 'text-primary': isMuted }"
                                >
                                    <svg x-show="!isMuted && volume > 0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                                    </svg>

                                    <svg x-show="isMuted || volume == 0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6" style="display: none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75L19.5 12m0 0l2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                                    </svg>
                                </button>

                                <div class="relative flex items-center w-24 h-6">
                                    <div class="w-full h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-primary rounded-full w-full origin-left"
                                            :style="`transform: scaleX(${volume})`"
                                        ></div>
                                    </div>
                                    <div
                                        class="absolute top-1/2 w-3 h-3 bg-primary rounded-full transform -translate-x-1/2 -translate-y-1/2 shadow-lg pointer-events-none"
                                        :style="`left: ${volume * 100}%`"
                                    ></div>
                                    <input
                                        type="range"
                                        min="0"
                                        max="1"
                                        step="0.01"
                                        x-model.number="volume"
                                        @input="updateVolume"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                    >
                                </div>
                            </div>
                        </div>
                        <audio
                            x-ref="audio"
                            class="hidden"
                            controls
                            @timeupdate="updateProgress"
                            @loadedmetadata="duration = $refs.audio.duration || 0"
                            @timeupdate="
                                currentTime = $refs.audio.currentTime || 0;
                                progress = duration ? (currentTime / duration) * 100 : 0;
                            "
                            @ended="nextSong()"
                        ></audio>
                    </div>
                @endpersist
            @endauth

        @session('success')
            <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            class="bg-primary px-4 py-3 fixed bottom-4 right-4 rounded-lg z-51">{{ $value }}</div>
        @endsession

    </body>
</html>
