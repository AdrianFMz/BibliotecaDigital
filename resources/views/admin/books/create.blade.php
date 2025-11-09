<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Nuevo libro</h2></x-slot>
  <form method="POST" action="{{ route('admin.books.store') }}" class="bg-white border rounded p-4 space-y-3 max-w-3xl">
    @csrf
    @include('admin.books.form', ['book' => null])
    <button class="px-4 py-2 rounded bg-indigo-600 text-white">Guardar</button>
    <a href="{{ route('admin.books.index') }}" class="px-4 py-2 rounded border">Cancelar</a>
  </form>
</x-app-layout>