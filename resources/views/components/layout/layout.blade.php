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
        <main class="max-w-7xl mx-auto px-6 pb-20">
            {{ $slot }}
            @persist('music-player')
                <div x-data="{}" @play-song.window="let audio = document.getElementById('globalAudioPlayer');
                                                    audio.src = $event.detail.url;
                                                    audio.play();">
                    <audio id="globalAudioPlayer" controls></audio>
                </div>
            @endpersist
        </main>

        @session('success')
            <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            class="bg-primary px-4 py-3 fixed bottom-4 right-4 rounded-lg">{{ $value }}</div>
        @endsession
    </body>
</html>
