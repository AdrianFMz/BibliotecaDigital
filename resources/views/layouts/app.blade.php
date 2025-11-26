{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- Oculta elementos con x-cloak hasta que Alpine cargue --}}
<style>[x-cloak]{display:none !important}</style>

{{-- Toast global --}}
<div id="global-toast"
     x-data="toast()"
     x-cloak
     x-show="open"
     x-transition
     class="fixed bottom-4 right-4 bg-black text-white px-4 py-2 rounded shadow z-50">
  <span x-text="msg"></span>
</div>

<script>
  function toast(){
    return {
      open:false, msg:'',
      show(m){ this.msg=m; this.open=true; setTimeout(()=>this.open=false, 2000); }
    }
  }
  // Listener global para disparar toasts desde cualquier parte
  window.addEventListener('toast', e => {
    const el = document.getElementById('global-toast');
    if(!el) return;
    const api = Alpine.$data(el);
    api?.show(e.detail || 'Listo');
  });
</script>

    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            {{-- Navbar: DEBE existir en resources/views/layouts/navigation.blade.php --}}
            @include('layouts.navigation')

            {{-- Encabezado opcional de cada página (slot "header") --}}
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- Contenido principal de la página (slot) --}}
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
