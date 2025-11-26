<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Panel de Administración</h2></x-slot>

  <div class="grid md:grid-cols-4 gap-4">
    <div class="p-4 bg-white rounded shadow">
      <div class="text-sm text-gray-500">Libros</div>
      <div class="text-2xl font-bold">{{ \App\Models\Infrastructure\Persistence\Eloquent\Models\BookModel::count() }}</div>
    </div>
    <div class="p-4 bg-white rounded shadow">
      <div class="text-sm text-gray-500">Préstamos totales</div>
      <div class="text-2xl font-bold">{{ \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::count() }}</div>
    </div>
    <div class="p-4 bg-white rounded shadow">
      <div class="text-sm text-gray-500">Solicitudes pendientes</div>
      <div class="text-2xl font-bold">{{ \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('status','requested')->count() }}</div>
    </div>
    <div class="p-4 bg-white rounded shadow">
      <div class="text-sm text-gray-500">Vencidos activos</div>
      <div class="text-2xl font-bold">
        {{ \App\Models\Infrastructure\Persistence\Eloquent\Models\LoanModel::where('status','approved')->whereNotNull('due_at')->whereNull('returned_at')->where('due_at','<',now())->count() }}
      </div>
    </div>
  </div>

  <div class="grid md:grid-cols-3 gap-4 mt-6">
    <a href="{{ route('admin.books.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Gestionar Libros</a>
    <a href="{{ route('admin.loans.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Gestionar Préstamos</a>
    <a href="{{ route('admin.users.index') }}" class="p-4 bg-slate-900 text-white rounded shadow">Usuarios & Roles</a>
  </div>
</x-app-layout>
