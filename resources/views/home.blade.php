<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

       @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-zinc-950 text-zinc-100">
      <div class="relative flex min-h-screen items-center justify-center overflow-hidden py-10">
            <!-- Background -->
        <div class="absolute inset-0">

            <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-indigo-600/20 blur-3xl"></div>

            <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(79,70,229,.08),transparent_40%)]"></div>

          </div>
          <div class="relative w-full max-w-md rounded-3xl border border-zinc-800 bg-zinc-900/90 p-10 shadow-2xl backdrop-blur">

            <!-- Logo -->
            <div class="mb-10 text-center">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-red-600 shadow-lg shadow-indigo-600/30">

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

                <h1 class="mt-6 text-3xl font-black tracking-tight">

                    SaaS Platform

                </h1>

                <p class="mt-2 text-sm leading-6 text-zinc-400">

                    Preencha os campos abaixo para se logar no painel administrativo

                </p>

            </div>

            <!-- Form -->
            <form method="POST"
                  action="{{ route('central.login') }}"
                  class="space-y-6">

                @csrf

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
                        type="email"
                        placeholder="seu@email.com"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-zinc-100 placeholder-zinc-500 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20">

                        @error('email')
                          <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                </div>

                <!-- Password -->
                <div>

                    <div class="mb-2 flex items-center justify-between">

                        <label
                            for="password"
                            class="text-sm font-medium text-zinc-300">

                            Senha

                        </label>

                        <a href="#"
                           class="text-sm text-indigo-400 transition hover:text-indigo-300">

                            Esqueceu?

                        </a>

                    </div>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-zinc-100 placeholder-zinc-500 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20">

                        @error('password')
                          <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                </div>

                <!-- Remember -->
                <div class="flex items-center justify-between">

                    <label class="flex items-center gap-3 text-sm text-zinc-400">

                        <input
                            type="checkbox"
                            class="h-4 w-4 rounded border-zinc-700 bg-zinc-800 text-indigo-600 focus:ring-indigo-500">

                        Lembrar-me

                    </label>

                </div>

                <!-- Button -->
                <button
                    class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white transition duration-200 hover:bg-indigo-500 hover:shadow-lg hover:shadow-indigo-600/30 cursor-pointer">

                    Entrar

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

            <!-- Register -->
            <div class="text-center">

                <p class="text-sm text-zinc-400">
                    Ainda não possui uma conta?
                </p>

                <a href="{{ route('central.user.create') }}"
                   class="mt-2 inline-block font-semibold text-indigo-400 transition hover:text-indigo-300">
                    Criar uma conta
                </a>

            </div>

        </div>
      </div>
    </body>
</html>
