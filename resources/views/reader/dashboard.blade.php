<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Mi Biblioteca</h2></x-slot>

  <div class="grid md:grid-cols-3 gap-4">
    <a href="{{ route('books.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Ver Catálogo</a>
    <a href="{{ route('loans.index.me') }}" class="p-4 bg-slate-900 text-white rounded shadow">Mis Préstamos</a>
    <a href="{{ route('about') }}" class="p-4 bg-slate-900 text-white rounded shadow">Acerca</a>
  </div>
</x-app-layout>
