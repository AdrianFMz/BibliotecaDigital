<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Libros (Admin)</h2>
  </x-slot>

  @if(session('ok'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif

  <div class="flex items-center justify-between mb-4">
    <form method="GET" class="flex flex-wrap gap-2">
      <input name="title"  value="{{ request('title') }}"  placeholder="Título" class="border p-2 rounded">
      <input name="author" value="{{ request('author') }}" placeholder="Autor"  class="border p-2 rounded">
      <input name="genre"  value="{{ request('genre') }}"  placeholder="Género" class="border p-2 rounded">
      <input name="isbn"   value="{{ request('isbn') }}"   placeholder="ISBN"   class="border p-2 rounded">
      <select name="perPage" class="border p-2 rounded">
        @foreach([12,24,40,100] as $n)
          <option value="{{ $n }}" @selected(request('perPage')==$n)>{{ $n }}/pág</option>
        @endforeach
      </select>
      <button class="px-4 py-2 rounded bg-black text-white">Filtrar</button>
    </form>

    <a href="{{ route('admin.books.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Nuevo</a>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b bg-gray-50">
          <th class="text-left p-2">ISBN</th>
          <th class="text-left p-2">Título</th>
          <th class="text-left p-2">Autor</th>
          <th class="text-left p-2">Género</th>
          <th class="text-left p-2">Año</th>
          <th class="text-left p-2">Disp/Total</th>
          <th class="text-left p-2 w-40">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($books as $b)
          <tr class="border-t">
            <td class="p-2">{{ $b->isbn }}</td>
            <td class="p-2">{{ $b->title }}</td>
            <td class="p-2">{{ $b->author }}</td>
            <td class="p-2">{{ $b->genre }}</td>
            <td class="p-2">{{ $b->publication_year }}</td>
            <td class="p-2">{{ $b->available_copies }} / {{ $b->total_copies }}</td>
            <td class="p-2">
              <div class="flex gap-2">
                <a href="{{ route('admin.books.edit',$b->id) }}" class="px-2 py-1 rounded bg-yellow-500 text-white">Editar</a>
                <form method="POST" action="{{ route('admin.books.destroy',$b->id) }}" onsubmit="return confirm('¿Eliminar?')">
                  @csrf @method('DELETE')
                  <button class="px-2 py-1 rounded bg-red-600 text-white">Borrar</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-center text-gray-500" colspan="7">Sin resultados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $books->links() }}</div>
</x-app-layout>
