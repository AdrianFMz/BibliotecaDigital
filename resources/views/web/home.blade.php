{{-- resources/views/web/home.blade.php --}}
<x-app-layout>
 

  {{-- HERO --}}
  <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-700 text-white">
    <div class="px-6 py-16 md:px-10 md:py-20 max-w-6xl mx-auto">
      <div class="grid md:grid-cols-2 gap-10 items-center">
        <div>
          <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">
            Biblioteca Digital<br>
            <span class="text-indigo-300">Encuentra, aprende y gestiona</span>
          </h1>
          <p class="mt-4 text-slate-200 md:text-lg">
            Catálogo con búsqueda rápida, fichas detalladas, y administración con roles. Construido con Laravel + Tailwind.
          </p>

          <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-5 py-2.5 font-medium hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-400">
              Ver catálogo
            </a>
            <a href="{{ route('about') }}"
               class="inline-flex items-center justify-center rounded-lg border border-white/30 px-5 py-2.5 font-medium hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/40">
              Acerca del proyecto
            </a>
          </div>

          {{-- mini buscador que redirige a /catalogo con query --}}
          <form action="{{ route('books.index') }}" method="GET" class="mt-6">
            <div class="flex gap-2">
              <input type="text" name="title" placeholder="Buscar por título…"
                     class="w-full rounded-lg border-0 px-4 py-2 text-slate-900 focus:ring-2 focus:ring-indigo-400">
              <button class="rounded-lg bg-white text-slate-900 px-4 py-2 font-semibold hover:bg-slate-100">
                Buscar
              </button>
            </div>
          </form>
        </div>

        <div class="order-first md:order-last">
          {{-- imagen/ilustración de portada (placeholder); puedes cambiarla por una propia en /public/images --}}
          {{-- <img src="{{ asset('images/tu-hero.png') }}" class="w-full h-full object-cover rounded-xl" alt=""> --}}

          <div class="aspect-[4/3] bg-white/5 ring-1 ring-white/10 rounded-xl flex items-center justify-center">
            <div class="text-center p-6">
              <div class="text-sm uppercase tracking-wider text-indigo-300">Vista previa</div>
              <div class="mt-3 text-4xl font-extrabold">Catálogo</div>
              <p class="mt-2 text-slate-300 text-sm">Tarjetas de libros con portada, autor y año.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- FEATURES --}}
  <section class="mt-10">
    <div class="max-w-6xl mx-auto px-6 md:px-10">
      <h2 class="text-xl md:text-2xl font-semibold">¿Qué incluye?</h2>
      <div class="mt-6 grid md:grid-cols-3 gap-6">
        <div class="rounded-xl border bg-white p-5">
          <h3 class="font-semibold">Búsqueda y filtros</h3>
          <p class="mt-2 text-sm text-gray-600">
            Filtra por título, autor, género e ISBN con paginación y ordenamiento.
          </p>
        </div>
        <div class="rounded-xl border bg-white p-5">
          <h3 class="font-semibold">Roles y seguridad</h3>
          <p class="mt-2 text-sm text-gray-600">
            Autenticación con Breeze y control de acceso por roles (Spatie).
          </p>
        </div>
        <div class="rounded-xl border bg-white p-5">
          <h3 class="font-semibold">Capa de datos</h3>
          <p class="mt-2 text-sm text-gray-600">
            Repositorios + Casos de uso: desacopla el acceso a BD del resto del sistema.
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- STATS / CTA --}}
  <section class="mt-10">
    <div class="max-w-6xl mx-auto px-6 md:px-10">
      <div class="rounded-2xl bg-slate-50 border p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-lg md:text-xl font-semibold">¿Listo para explorar?</h3>
          <p class="text-gray-600 text-sm mt-1">Revisa el catálogo y prueba los filtros en tiempo real.</p>
        </div>
        <a href="{{ route('books.index') }}"
           class="inline-flex items-center justify-center rounded-lg bg-slate-900 text-white px-5 py-2.5 font-medium hover:bg-black">
          Ir al catálogo
        </a>
      </div>
    </div>
  </section>

  {{-- FOOTER simple --}}
  <footer class="mt-10 text-center text-sm text-gray-500">
    <p>© {{ date('Y') }} Biblioteca Digital. Hecho con Laravel & Tailwind.</p>
  </footer>
</x-app-layout>