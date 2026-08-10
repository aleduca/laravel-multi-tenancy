  <aside
        class="w-72 shrink-0 bg-zinc-900 border-r border-zinc-800">

        <div
            class="h-20 border-b border-zinc-800 flex items-center px-8">

            <div
                class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-xl">
                S
            </div>

            <div class="ml-4">

                <h1 class="font-black text-xl">
                    SaaS Platform
                </h1>

                <p class="text-zinc-500 text-sm">

                    Administração

                </p>

            </div>

        </div>

        <nav class="flex-1 px-5 py-8 space-y-2">

            <a href="#"
               class="flex items-center gap-4 rounded-xl bg-indigo-600 px-4 py-3">

                🏠 Dashboard

            </a>

          <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">

                💳 Planos

            </a>

            <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">

                👥 Users

            </a>

            <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">

                📝 Posts
            </a>

            <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">

                💬 Comments

            </a>

            <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">
                👤 Profile
            </a>

            <a href="#"
               class="flex items-center gap-4 rounded-xl px-4 py-3 hover:bg-zinc-800">

                ⚙️ Configurações

            </a>

        </nav>

        <div
            class="border-t border-zinc-800 p-5">

            <form action="{{ route('central.logout') }}" method="post">
              @csrf
              @method('DELETE')
              <button class="flex items-center gap-4 rounded-xl px-4 py-3 text-red-400 hover:bg-red-500/10 cursor-pointer">Logout</button>
            </form>

        </div>

    </aside>
