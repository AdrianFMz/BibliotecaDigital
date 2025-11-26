<nav x-data="{ open:false }" class="w-full bg-white border-b">
  <div class="max-w-5xl mx-auto flex items-center justify-between p-4">
    <a href="{{ route('home') }}" class="font-semibold">Biblioteca</a>

    <button @click="open = !open" class="md:hidden border px-3 py-1 rounded">
      Menú
    </button>

    <ul class="hidden md:flex items-center gap-6 text-gray-700">
      <li><a href="{{ route('home') }}" class="hover:text-black">Inicio</a></li>
      <li><a href="{{ route('books.index') }}" class="hover:text-black">Catálogo</a></li>
      <li><a href="{{ route('contact') }}" class="hover:text-black">Contacto</a></li>
      <li><a href="{{ route('about') }}" class="hover:text-black">Acerca</a></li>


      @role('admin|librarian')
        <li><a href="{{ route('admin.books.index') }}">Libros (Admin)</a></li>
      @endrole

      @role('admin|librarian')
        <li><a href="{{ route('admin.loans.index') }}">Préstamos</a></li>
      @endrole

      @role('admin')
        <li><a href="{{ route('admin.users.index') }}">Usuarios & Roles</a></li>
      @endrole

      @auth
        <li><a href="{{ route('loans.mine') }}">Mis préstamos</a></li>
      @endauth

      @role('librarian')
        <li><a href="{{ route('librarian.dashboard') }}">Bibliotecario</a></li>
      @endrole
        <li><a href="{{ route('reader.dashboard') }}">Mi panel</a></li>

        @auth
          @role('admin|librarian')
            <li><a href="{{ route('admin.stats.index') }}" class="hover:text-black">Estadísticas</a></li>
          @endrole
        @endauth


      @auth
        @role('admin')
          <li><a href="{{ route('admin.dashboard') }}" class="hover:text-black">Admin</a></li>
        @endrole
        <li class="text-gray-500">
          {{ auth()->user()->name ?? auth()->user()->email }}
        </li>
        <li>
          <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="hover:text-black">Salir</button>
          </form>
        </li>
      @else
        <li><a href="{{ route('login') }}" class="hover:text-black">Entrar</a></li>
        <li><a href="{{ route('register') }}" class="hover:text-black">Registro</a></li>
      @endauth
    </ul>
  </div>

  {{-- menú móvil --}}
  <ul x-cloak x-show="open" class="md:hidden flex flex-col gap-2 p-4 border-t text-gray-700">
    <li><a href="{{ route('home') }}">Inicio</a></li>
    <li><a href="{{ route('books.index') }}">Catálogo</a></li>
    <li><a href="{{ route('contact') }}">Contacto</a></li>
    <li><a href="{{ route('about') }}">Acerca</a></li>

    @role('admin|librarian')
    <li><a href="{{ route('admin.books.index') }}">Libros (Admin)</a></li>
    @endrole

    @role('admin|librarian')
      <li><a href="{{ route('admin.loans.index') }}">Préstamos</a></li>
    @endrole

    @role('admin')
      <li><a href="{{ route('admin.users.index') }}">Usuarios & Roles</a></li>
    @endrole

    @auth
      <li><a href="{{ route('loans.mine') }}">Mis préstamos</a></li>
    @endauth

    @auth
    

    @role('librarian')
      <li><a href="{{ route('librarian.dashboard') }}">Bibliotecario</a></li>
    @endrole
      <li><a href="{{ route('reader.dashboard') }}">Mi panel</a></li>


      @auth
        @role('admin|librarian')
          <li><a href="{{ route('admin.stats.index') }}" class="hover:text-black">Estadísticas</a></li>
        @endrole
      @endauth

      @role('admin')
        <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
      @endrole

      <li class="text-gray-500">
        {{ auth()->user()->name ?? auth()->user()->email }}
      </li>
      <li>
        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
          <button>Salir</button>
        </form>
      </li>
    @else
      <li><a href="{{ route('login') }}">Entrar</a></li>
      <li><a href="{{ route('register') }}">Registro</a></li>
    @endauth
  </ul>
</nav>
