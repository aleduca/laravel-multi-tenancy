<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Criar Conta</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-zinc-950 text-zinc-100">

<div class="relative flex min-h-screen items-center justify-center overflow-hidden py-12">

    <!-- Background -->

    <div class="absolute inset-0">

        <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-red-600/15 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-indigo-600/15 blur-3xl"></div>

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(239,68,68,.08),transparent_45%)]"></div>

    </div>

    <!-- Card -->

    <div
        class="relative w-full max-w-md rounded-3xl border border-zinc-800 bg-zinc-900/90 p-10 shadow-2xl backdrop-blur">

        <!-- Logo -->

        <div class="mb-10 text-center">

            <div
                class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-red-600 shadow-lg shadow-red-600/30">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-10 w-10 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>

                </svg>

            </div>

            <h1 class="mt-6 text-3xl font-black">
                Criar Conta
            </h1>

            <p class="mt-3 text-sm leading-6 text-zinc-400">
                Cadastre-se para criar seu primeiro tenant e começar a utilizar a plataforma.
            </p>

            @session('success')
                <div class="text-center text-green-400 italic text-2xl mt-3">
                    {{ $value }}
                </div>
            @endsession

        </div>

        <!-- Form -->

        <form
            method="POST"
            action="{{ route('central.user.store') }}"
            class="space-y-6">

            @csrf

            <!-- Nome -->

            <div>

                <label
                    for="name"
                    class="mb-2 block text-sm font-medium text-zinc-300">
                    Nome
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    placeholder="Seu nome"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-zinc-100 placeholder-zinc-500 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/20">

                    @error('name')
                      <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <!-- Email -->

            <div>

                <label
                    for="email"
                    class="mb-2 block text-sm font-medium text-zinc-300">
                    E-mail
                </label>

                <input
                    id="email"
                    name="email"
                    type="text"
                    placeholder="seu@email.com"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-zinc-100 placeholder-zinc-500 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/20">

                    @error('email')
                      <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <!-- Senha -->

            <div>

                <label
                    for="password"
                    class="mb-2 block text-sm font-medium text-zinc-300">

                    Senha

                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-zinc-100 placeholder-zinc-500 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/20">

                    @error('password')
                      <div class="text-red-500 text-sm-start mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <!-- Botão -->

            <button
                type="submit"
                class="w-full cursor-pointer rounded-xl bg-red-600 py-3 font-semibold text-white transition duration-200 hover:bg-red-500 hover:shadow-lg hover:shadow-red-600/30">
                Criar Conta
            </button>

        </form>

        <!-- Divider -->

        <div class="my-8 flex items-center">

            <div class="h-px flex-1 bg-zinc-800"></div>

            <span class="mx-4 text-sm text-zinc-500">

                ou

            </span>

            <div class="h-px flex-1 bg-zinc-800"></div>

        </div>

        <!-- Login -->

        <div class="text-center">

            <p class="text-sm text-zinc-400">
                Já possui uma conta?
            </p>

            <a
                href="{{ route('central.login') }}"
                class="mt-2 inline-block font-semibold text-red-400 transition hover:text-red-300">
                Fazer login
            </a>

        </div>

    </div>

</div>

</body>
</html>