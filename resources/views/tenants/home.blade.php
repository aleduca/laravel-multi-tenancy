@extends('tenants.layout')

@section('content')


        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="mb-10 text-center">

                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-2xl bg-red-600 shadow-lg shadow-red-600/30">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-10 w-10 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>

                    </svg>

                </div>

                <h1 class="text-3xl text-white tracking-tight">
                    SaaS Multi-Tenant
                </h1>

                <p class="mt-3 text-sm text-zinc-400">
                    Entre na sua conta para acessar seu ambiente.
                </p>

            </div>

            <!-- Card -->
            <div class="rounded-3xl border border-zinc-800 bg-zinc-900/80 p-8 backdrop-blur-xl shadow-2xl">

                <form method="POST" action="{{ route('tenants.login') }}" class="space-y-6">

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
                            autocomplete="email"
                            autofocus
                            value="{{ old('email') }}"

                            class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3
                                   text-white placeholder-zinc-500
                                   focus:border-red-500
                                   focus:ring-2
                                   focus:ring-red-500/20
                                   outline-none
                                   transition"

                            placeholder="voce@empresa.com">

                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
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
                               class="text-sm text-red-400 hover:text-red-300 transition">

                                Esqueceu a senha?

                            </a>

                        </div>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"

                            class="w-full rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-3
                                   text-white placeholder-zinc-500
                                   focus:border-red-500
                                   focus:ring-2
                                   focus:ring-red-500/20
                                   outline-none
                                   transition"

                            placeholder="••••••••">

                        @error('password')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between">

                        <label class="flex items-center gap-3 text-sm text-zinc-400">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-zinc-600 bg-zinc-800 text-red-600 focus:ring-red-500">

                            Lembrar de mim

                        </label>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"

                        class="flex w-full items-center justify-center rounded-xl
                               bg-red-600 py-3.5
                               font-semibold text-white
                               transition
                               hover:bg-red-500
                               hover:shadow-lg
                               hover:shadow-red-600/30
                               cursor-pointer">

                        Entrar

                    </button>

                </form>

            </div>

            <!-- Register -->
            <div class="mt-8 text-center">

                <p class="text-sm text-zinc-500">

                    Ainda não possui uma conta?

                    <a href="#"
                       class="font-semibold text-red-400 hover:text-red-300">

                        Criar conta

                    </a>

                </p>

            </div>

        </div>


@endsection