<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Editar libro</h2></x-slot>
  <form method="POST" action="{{ route('admin.books.update',$book->id) }}" class="bg-white border rounded p-4 space-y-3 max-w-3xl">
    @csrf @method('PUT')
    @include('admin.books.form', ['book' => $book])
    <button class="px-4 py-2 rounded bg-indigo-600 text-white">Actualizar</button>
    <a href="{{ route('admin.books.index') }}" class="px-4 py-2 rounded border">Cancelar</a>
  </form>
</x-app-layout>