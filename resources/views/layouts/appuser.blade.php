@props(['title' => null])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-zinc-50 text-zinc-800">



    {{-- CONTENT --}}
    <main class="pt-16">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
