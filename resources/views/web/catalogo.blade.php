<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Catálogo</h2></x-slot>

  <form method="GET" class="mb-4 grid md:grid-cols-5 gap-3">
    <input name="title"  value="{{ request('title') }}"  class="border p-2 rounded" placeholder="Título">
    <input name="author" value="{{ request('author') }}" class="border p-2 rounded" placeholder="Autor">
    <input name="genre"  value="{{ request('genre') }}"  class="border p-2 rounded" placeholder="Género">
    <input name="isbn"   value="{{ request('isbn') }}"   class="border p-2 rounded" placeholder="ISBN">
    <button class="border px-4 py-2 rounded bg-black text-white">Buscar</button>
  </form>

  <p class="mb-3 text-sm text-gray-600">{{ $books->total() }} resultados</p>

  <div class="grid md:grid-cols-3 gap-4">
    @forelse($books as $b)
  <div class="bg-white rounded shadow p-4">
    {{-- Portada (con fallback si no hay o falla) --}}
    <img
      src="{{ $b->cover_image ?: asset('images/placeholder-book.jpg') }}"
      alt="Portada de {{ $b->title }}"
      class="w-full aspect-[2/3] object-cover rounded mb-3"
      loading="lazy"
      onerror="this.onerror=null;this.src='{{ asset('images/placeholder-book.jpg') }}';"
    />

    {{-- Datos --}}
    <div class="text-xs text-gray-500">{{ $b->isbn }}</div>
    <h3 class="font-semibold">{{ $b->title }}</h3>
    <p class="text-gray-600">{{ $b->author }}</p>
    <p class="text-xs text-gray-500">{{ $b->genre }} · {{ $b->publication_year }}</p>


    
    @php $sinCopias = ($b->available_copies ?? 0) <= 0; @endphp

    @auth
      <form method="POST" action="{{ route('loans.request') }}">@csrf
        <input type="hidden" name="book_id" value="{{ $b->id }}">
        <button
          class="mt-2 px-3 py-1 rounded text-white {{ $sinCopias ? 'bg-gray-400 cursor-not-allowed' : 'bg-slate-900 hover:bg-black' }}"
          {{ $sinCopias ? 'disabled' : '' }}
        >
          {{ $sinCopias ? 'Sin copias' : 'Solicitar préstamo' }}
        </button>
      </form>
    @endauth


    @if(session('ok'))
      <div class="mb-3 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
    @endif

  </div>
@empty
  <p>No se encontraron libros.</p>
@endforelse
  </div>

 


  <div class="mt-4">{{ $books->links() }}</div>
</x-app-layout>
