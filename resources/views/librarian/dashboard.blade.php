<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Panel de Bibliotecario</h2></x-slot>

  <div class="grid md:grid-cols-3 gap-4">
    <a href="{{ route('admin.books.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Libros</a>
    <a href="{{ route('admin.loans.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Préstamos</a>
    <a href="{{ route('books.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Catálogo (vista pública)</a>
  </div>
</x-app-layout>
