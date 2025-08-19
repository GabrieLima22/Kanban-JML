<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','KANBAN JML')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 antialiased">
@php
  $user = auth()->user();
  $nome = trim($user?->name ?? 'Usuário');
  $partes = preg_split('/\s+/', $nome);
  $i1 = mb_substr($partes[0] ?? 'E', 0, 1);
  $i2 = mb_substr($partes[count($partes)-1] ?? 'U', 0, 1);
  $iniciais = mb_strtoupper($i1.$i2);
@endphp

<header class="sticky top-0 z-40 bg-white border-b">
  <div class="mx-auto max-w-7xl px-6 h-16 flex items-center justify-between">
    <a href="{{ route('dashboard') }}" class="text-lg font-semibold hover:opacity-80">KANBAN JML</a>

    <div class="relative">
      <button id="avatarBtn"
              class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-white font-semibold ring-2 ring-blue-300 hover:opacity-90">
        {{ $iniciais }}
      </button>

      <div id="avatarMenu"
           class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-white shadow-xl ring-1 ring-black/5 z-50 p-1">
        <a href="{{ route('profile.edit') }}"
           class="block px-3 py-2 text-sm rounded-lg hover:bg-gray-50">Editar perfil</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit"
                  class="w-full text-left px-3 py-2 text-sm text-red-600 rounded-lg hover:bg-red-50">
            Sair
          </button>
        </form>
      </div>
    </div>
  </div>
</header>

<main class="mx-auto max-w-7xl px-6 py-8">
  @yield('content')
</main>

<script>
  (function () {
    const btn = document.getElementById('avatarBtn');
    const menu = document.getElementById('avatarMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', e => {
      e.stopPropagation();
      menu.classList.toggle('hidden');
    });
    document.addEventListener('click', () => menu.classList.add('hidden'));
  })();
</script>
</body>
</html>
