<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Detalle del Libro</h2></x-slot>

  <div class="grid md:grid-cols-[280px_1fr] gap-6">
    <div>
      <img
        src="{{ $book->cover_image ?: asset('images/placeholder-book.jpg') }}"
        alt="Portada de {{ $book->title }}"
        class="w-full aspect-[2/3] object-cover rounded shadow"
        onerror="this.onerror=null;this.src='{{ asset('images/placeholder-book.jpg') }}';">
    </div>

    <div class="space-y-4">
      <div>
        <h1 class="text-3xl font-bold">{{ $book->title }}</h1>
        <p class="text-gray-600 text-lg">{{ $book->author }}</p>
      </div>

      @if($book->synopsis)
        <p class="text-gray-800 leading-relaxed">{{ $book->synopsis }}</p>
      @endif

      <div class="flex flex-wrap gap-3 text-sm text-gray-700">
        <span class="px-2 py-1 rounded bg-gray-100">Género: {{ $book->genre ?: '—' }}</span>
        <span class="px-2 py-1 rounded bg-gray-100">Año: {{ $book->publication_year ?: '—' }}</span>
        <span class="px-2 py-1 rounded bg-gray-100">ISBN: {{ $book->isbn ?: '—' }}</span>
        <span class="px-2 py-1 rounded bg-gray-100">Disponibles: {{ $book->available_copies ?? 0 }}</span>
      </div>

      <div class="flex items-center gap-3">
        @php $sinCopias = ($book->available_copies ?? 0) <= 0; @endphp

        @auth
          @if($approvedLoan)
            @if($book->file_url)
              <a href="{{ route('books.read',$book->id) }}" target="_blank" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Leer</a>
            @else
              <span class="px-4 py-2 rounded bg-gray-300 text-gray-700">No hay archivo disponible</span>
            @endif
          @else
            <form method="POST" action="{{ route('loans.request') }}">
              @csrf
              <input type="hidden" name="book_id" value="{{ $book->id }}">
              <button class="px-4 py-2 rounded text-white {{ $sinCopias ? 'bg-gray-400 cursor-not-allowed' : 'bg-slate-900 hover:bg-black' }}"
                      {{ $sinCopias ? 'disabled' : '' }}>
                {{ $sinCopias ? 'Sin copias' : 'Solicitar préstamo' }}
              </button>
            </form>
          @endif
        @else
          <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-slate-900 text-white">Inicia sesión para realizar una reserva</a>
        @endauth

        <a href="{{ route('books.index') }}" class="px-4 py-2 rounded border">Volver al catálogo</a>
      </div>

      @if(session('ok'))
        <div class="p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
      @endif
    </div>
  </div>
</x-app-layout>
