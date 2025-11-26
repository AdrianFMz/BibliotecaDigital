<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Estadísticas</h2></x-slot>

  <form method="GET" class="mb-4 grid md:grid-cols-5 gap-3">
    <div>
      <label class="text-xs text-gray-500">Desde</label>
      <input type="date" name="date_from" value="{{ optional($dateFrom)->format('Y-m-d') }}" class="border p-2 rounded w-full">
    </div>
    <div>
      <label class="text-xs text-gray-500">Hasta</label>
      <input type="date" name="date_to" value="{{ optional($dateTo)->format('Y-m-d') }}" class="border p-2 rounded w-full">
    </div>
    <div>
      <label class="text-xs text-gray-500">Estado</label>
      <select name="status" class="border p-2 rounded w-full">
        <option value="">Todos</option>
        <option value="requested" @selected($status==='requested')>Solicitados</option>
        <option value="approved"  @selected($status==='approved')>Aprobados</option>
        <option value="returned"  @selected($status==='returned')>Devueltos</option>
      </select>
    </div>
    <div class="flex items-end">
      <button class="px-4 py-2 rounded bg-black text-white w-full">Aplicar</button>
    </div>
    <div class="flex items-end">
      <a href="{{ route('admin.stats.export', request()->query()) }}"
         class="px-4 py-2 rounded bg-slate-900 text-white w-full text-center">
        Exportar CSV
      </a>
    </div>
  </form>

  <div class="grid md:grid-cols-5 gap-4 mb-6">
    <div class="p-4 bg-white rounded shadow"><div class="text-sm text-gray-500">Total</div><div class="text-2xl font-bold">{{ $total }}</div></div>
    <div class="p-4 bg-white rounded shadow"><div class="text-sm text-gray-500">Solicitados</div><div class="text-2xl font-bold">{{ $requested }}</div></div>
    <div class="p-4 bg-white rounded shadow"><div class="text-sm text-gray-500">Aprobados</div><div class="text-2xl font-bold">{{ $approved }}</div></div>
    <div class="p-4 bg-white rounded shadow"><div class="text-sm text-gray-500">Devueltos</div><div class="text-2xl font-bold">{{ $returned }}</div></div>
    <div class="p-4 bg-white rounded shadow"><div class="text-sm text-gray-500">Vencidos activos</div><div class="text-2xl font-bold">{{ $overdue }}</div></div>
  </div>

  <div class="grid md:grid-cols-2 gap-4 mb-6">
    <div class="p-4 bg-white rounded shadow">
      <h3 class="font-semibold mb-3">Top 5 Libros</h3>
      <ul class="space-y-2">
        @forelse($topBooks as $tb)
          <li class="flex justify-between"><span>{{ $tb->book?->title ?? '—' }}</span><span class="text-gray-600">{{ $tb->total }}</span></li>
        @empty
          <li class="text-gray-500">Sin datos</li>
        @endforelse
      </ul>
    </div>
    <div class="p-4 bg-white rounded shadow">
      <h3 class="font-semibold mb-3">Top 5 Lectores</h3>
      <ul class="space-y-2">
        @forelse($topReaders as $tr)
          <li class="flex justify-between"><span>{{ $tr->user?->email ?? '—' }}</span><span class="text-gray-600">{{ $tr->total }}</span></li>
        @empty
          <li class="text-gray-500">Sin datos</li>
        @endforelse
      </ul>
    </div>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="bg-gray-50 border-b">
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Usuario</th>
          <th class="p-2 text-left">Libro</th>
          <th class="p-2 text-left">Estado</th>
          <th class="p-2 text-left">Fechas</th>
        </tr>
      </thead>
      <tbody>
        @forelse($loans as $l)
          <tr class="border-t">
            <td class="p-2 align-top">{{ $l->id }}</td>
            <td class="p-2 align-top">{{ $l->user?->email }}</td>
            <td class="p-2 align-top">{{ $l->book?->title }}</td>
            <td class="p-2 align-top">{{ $l->status }}</td>
            <td class="p-2 align-top text-xs">
              Sol: {{ $l->created_at?->format('Y-m-d') }}<br>
              Prestado: {{ $l->loaned_at?->format('Y-m-d') ?? '—' }}<br>
              Vence: {{ $l->due_at?->format('Y-m-d') ?? '—' }}<br>
              Devuelto: {{ $l->returned_at?->format('Y-m-d') ?? '—' }}
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-center text-gray-500" colspan="5">Sin resultados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $loans->links() }}</div>
</x-app-layout>
