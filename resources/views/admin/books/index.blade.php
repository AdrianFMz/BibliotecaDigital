<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Libros — Administración</h2></x-slot>

  @if(session('ok'))
    <div class="mb-4 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
      <ul class="list-disc pl-5">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="mb-4 flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.books.create') }}" class="px-4 py-2 rounded bg-slate-900 text-white">Nuevo libro</a>

    <form method="GET" class="ml-auto flex gap-2">
      <input name="q" value="{{ request('q') }}" class="border p-2 rounded" placeholder="Buscar por título/autor/ISBN">
      <button class="px-3 py-2 rounded bg-black text-white">Buscar</button>
    </form>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="bg-gray-50 border-b">
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Portada</th>
          <th class="p-2 text-left">Título</th>
          <th class="p-2 text-left">Autor</th>
          <th class="p-2 text-left">Género</th>
          <th class="p-2 text-left">Año</th>
          <th class="p-2 text-left">Disp / Total</th>
          <th class="p-2 text-left w-44">Acciones</th>
        </tr>
      </thead>
      <tbody x-data="booksAdmin()">
        @forelse($books as $b)
          <tr id="book-row-{{ $b->id }}" class="border-t">
            <td class="p-2 align-top">{{ $b->id }}</td>
            <td class="p-2 align-top">
              <img
                src="{{ $b->cover_image ?: asset('images/placeholder-book.jpg') }}"
                class="h-16 w-12 object-cover rounded"
                onerror="this.onerror=null;this.src='{{ asset('images/placeholder-book.jpg') }}';"
                alt=""
              >
            </td>
            <td class="p-2 align-top">
              <div class="font-semibold">{{ $b->title }}</div>
              <div class="text-xs text-gray-500 break-all">{{ $b->isbn }}</div>
            </td>
            <td class="p-2 align-top">{{ $b->author }}</td>
            <td class="p-2 align-top">{{ $b->genre }}</td>
            <td class="p-2 align-top">{{ $b->publication_year }}</td>
            <td class="p-2 align-top">{{ $b->available_copies }} / {{ $b->total_copies }}</td>
            <td class="p-2 align-top">
              <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.books.edit', $b->id) }}"
                   class="px-3 py-1 rounded bg-indigo-600 text-white">Editar</a>

                <button type="button"
                        class="px-3 py-1 rounded bg-red-600 text-white"
                        @click="openDelete({{ $b->id }}, '{{ addslashes($b->title) }}')">
                  Eliminar
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-center text-gray-500" colspan="8">Sin resultados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $books->links() }}</div>

  {{-- ======= Modal Eliminar ======= --}}
  <style>[x-cloak]{display:none!important}</style>

  <div x-data="deleteModal()" x-cloak x-show="open" x-transition
       class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div @click.away="close" class="bg-white rounded-2xl shadow p-6 w-full max-w-md">
      <h3 class="text-lg font-semibold mb-2">Eliminar libro</h3>
      <p class="text-sm text-gray-600 mb-4">
        ¿Seguro que deseas eliminar <span class="font-medium" x-text="title"></span>?
      </p>
      <div class="flex justify-end gap-2">
        <button class="px-4 py-2 rounded border" @click="close">Cancelar</button>
        <button class="px-4 py-2 rounded bg-red-600 text-white" @click="confirm">Eliminar</button>
      </div>
    </div>
  </div>

  <script>
    function booksAdmin(){
      return {
        openDelete(id, title){
          const modal = document.querySelector('[x-data^="deleteModal"]');
          const api   = Alpine.$data(modal);
          api.show(id, title);
        }
      }
    }
    function deleteModal(){
      return {
        open:false, id:null, title:'',
        show(id, title){ this.id=id; this.title=title; this.open=true; },
        close(){ this.open=false; this.id=null; this.title=''; },
        async confirm(){
          try{
            const res = await fetch('{{ route('admin.books.destroy', 0) }}'.replace('/0','/'+this.id), {
              method:'POST',
              headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
              body: new URLSearchParams({'_method':'DELETE'})
            });
            if(res.ok){
              document.getElementById('book-row-'+this.id)?.remove();
              window.dispatchEvent(new CustomEvent('toast',{detail:'Eliminado ✅'}));
              this.close();
            }else{
              window.dispatchEvent(new CustomEvent('toast',{detail:'No se pudo eliminar'}));
            }
          }catch(e){
            window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
          }
        }
      }
    }
  </script>
</x-app-layout>
