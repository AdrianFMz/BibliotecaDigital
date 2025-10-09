<nav class="w-full bg-white border-b">
  <div class="max-w-5xl mx-auto flex items-center justify-between p-4">
    <a href="{{ route('home') }}" class="font-semibold">Biblioteca</a>

    <button id="menuBtn" class="md:hidden border px-3 py-1 rounded">Menú</button>

    <ul id="menu"
        class="hidden md:flex gap-6 text-gray-700">
      <li><a href="{{ route('home') }}" class="hover:text-black">Inicio</a></li>
      <li><a href="{{ route('books.index') }}" class="hover:text-black">Catálogo</a></li>
      <li><a href="{{ route('contact') }}" class="hover:text-black">Contacto</a></li>
      <li><a href="{{ route('about') }}" class="hover:text-black">Acerca</a></li>
      <li><a href="/login" class="hover:text-black">Entrar</a></li>
    </ul>
  </div>
  <ul id="menuMobile" class="md:hidden hidden flex-col gap-2 p-4 border-t text-gray-700">
    <li><a href="{{ route('home') }}">Inicio</a></li>
    <li><a href="{{ route('books.index') }}">Catálogo</a></li>
    <li><a href="{{ route('contact') }}">Contacto</a></li>
    <li><a href="{{ route('about') }}">Acerca</a></li>
    <li><a href="/login">Entrar</a></li>
  </ul>
</nav>
