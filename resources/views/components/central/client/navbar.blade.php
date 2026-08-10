 <header
  class="sticky top-0 z-30 border-b border-zinc-800 bg-zinc-950/95 backdrop-blur">

  <div
      class="flex h-20 items-center justify-between px-8">

      <div>

          <h1
              class="text-3xl font-black tracking-tight">

              Dashboard

          </h1>

          <p
              class="mt-1 text-sm text-zinc-500">

              Administração da plataforma SaaS

          </p>

      </div>

      <div
          class="flex items-center gap-6">

          <div
              class="text-right">

              <h3
                  class="font-semibold">
                  {{ auth()->user()->name }}
              </h3>

              <p
                  class="text-sm text-zinc-500">
                  Administrador
              </p>

          </div>

          <div
              class="flex h-12 w-12 items-center justify-center rounded-full bg-red-600 font-bold shadow-lg shadow-red-600/30">

              @if(auth()->user()->avatar)
                  <img class="h-12 w-12 items-center justify-center rounded-full" src="{{ auth()->user()->avatar->path }}" alt="">
              @else
                  <span>{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
              @endif

          </div>

      </div>

  </div>

</header>