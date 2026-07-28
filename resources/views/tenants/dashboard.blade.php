@extends('tenants.layout')

@section('content')

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-72 border-r border-zinc-800 bg-zinc-900">

        <!-- Logo -->
        <div class="flex h-20 items-center border-b border-zinc-800 px-8">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-600">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

            </div>

            <div class="ml-4">

                <h2 class="text-white text-xl">
                    MultiTenant
                </h2>

                <p class="text-xs text-zinc-500">
                    SaaS Dashboard
                </p>

            </div>

        </div>

        <!-- Menu -->
        <nav class="mt-8 px-5">

            <p class="mb-4 px-3 text-xs font-semibold uppercase tracking-widest text-zinc-500">
                Menu
            </p>

            <ul class="space-y-2">

                <li>

                    <a href="#"
                       class="flex items-center gap-3 rounded-xl bg-red-600 px-4 py-3 font-medium text-white transition">

                        👤

                        Users

                    </a>

                </li>

                <li>

                    <a href="#"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-zinc-300 transition hover:bg-zinc-800 hover:text-white">

                        📝

                        Posts

                    </a>

                </li>

                <li>

                    <a href="#"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-zinc-300 transition hover:bg-zinc-800 hover:text-white">

                        💬

                        Comments

                    </a>

                </li>

                <li>

                    <a href="#"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-zinc-300 transition hover:bg-zinc-800 hover:text-white">

                        ⚙️

                        Profile

                    </a>

                </li>

            </ul>

        </nav>

    </aside>

    <!-- Conteúdo -->
    <div class="flex flex-1 flex-col">

        <!-- Navbar -->
        <header class="flex h-20 items-center justify-between border-b border-zinc-800 bg-zinc-900 px-10">

            <div>

                <h1 class="text-2xl font-bold text-white">

                    Dashboard

                </h1>

                <p class="text-sm text-zinc-500 ">

                    Bem-vindo ao seu ambiente.

                </p>

            </div>

            <div class="flex items-center gap-6">

                <div class="text-right">

                    <p class="font-semibold text-white">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-sm text-zinc-500">
                        Administrator
                    </p>

                </div>

                <div>
                  <img class="h-11 w-11 rounded-full bg-red-600 flex items-center justify-center font-bold" src=" {{ auth()->user()->avatar->path }}" alt="">
                </div>

                <form action="{{ route('tenants.logout') }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-xl border border-red-600 px-5 py-2.5 text-red-400 transition hover:bg-red-600 hover:text-white cursor-pointer">
                        Logout
                    </button>

                </form>

            </div>

        </header>

        <!-- Main -->
        <main class="flex-1 bg-zinc-950 p-10">

            <h2 class="mb-8 text-3xl text-white">
                Dashboard
            </h2>

            <!-- Cards -->
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

                    <p class="text-sm text-zinc-500">
                        Users
                    </p>

                    <h3 class="mt-3 text-4xl text-white">
                        32
                    </h3>

                </div>

                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

                    <p class="text-sm text-zinc-500">
                        Posts
                    </p>

                    <h3 class="mt-3 text-4xl text-white">
                        148
                    </h3>

                </div>

                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

                    <p class="text-sm text-zinc-500">
                        Comments
                    </p>

                    <h3 class="mt-3 text-4xl text-white">
                        812
                    </h3>

                </div>

                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

                    <p class="text-sm text-zinc-500">
                        Storage
                    </p>

                    <h3 class="mt-3 text-4xl text-white">
                        2.1 GB
                    </h3>

                </div>

            </div>

            <!-- Conteúdo -->
            <div class="mt-10 rounded-2xl border border-zinc-800 bg-zinc-900 p-8">

                <h3 class="mb-3 text-xl font-bold text-white">

                    Bem-vindo ao SaaS

                </h3>

                <p class="leading-7 text-zinc-400">

                    Esta área representa o conteúdo principal da aplicação.
                    Nas próximas aulas do curso iremos implementar o CRUD de
                    Users, Posts, Comments, autenticação, permissões e demais
                    funcionalidades do sistema Multi-Tenant.

                </p>

            </div>

@endsection