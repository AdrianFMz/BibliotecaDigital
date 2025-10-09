<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Biblioteca')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">

<x-nav/>
<!--
  <nav class="w-full bg-white border-b">
    <div class="max-w-5xl mx-auto flex items-center gap-6 p-4">
      <a href="{{ route('home') }}" class="font-semibold">Inicio</a>
      <a href="{{ route('books.index') }}" class="text-gray-600 hover:text-black">Catálogo</a>
      <a href="{{ route('contact') }}" class="text-gray-600 hover:text-black">Contacto</a>
    </div>
  </nav>

-->
  <main class="max-w-5xl mx-auto p-4">
    @yield('content')
  </main>
</body>
</html>
