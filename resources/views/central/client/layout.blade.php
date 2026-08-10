<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Dashboard Home' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-zinc-950 text-zinc-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <x-central.client.sidebar />

    {{-- Área principal --}}
    <div class="flex flex-1 flex-col overflow-hidden">

        {{-- Navbar --}}
        <x-central.client.navbar />

        {{-- Conteúdo --}}
        <main
            class="flex-1 overflow-y-auto p-8">

            {{-- Tables --}}
            @yield('content')

            {{-- Rodapé --}}
            <x-central.client.footer />

        </main>

    </div>

</div>

</body>
</html>