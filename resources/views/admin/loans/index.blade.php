<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Préstamos</h2></x-slot>
  @if(session('ok'))<div class="mb-3 p-2 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif

  <form method="GET" class="mb-3 flex gap-2">
    <select name="status" class="border p-2 rounded">
      <option value="">Todos</option>
      @foreach(['requested','approved','returned'] as $s)
        <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
      @endforeach
    </select>
    <button class="px-3 py-2 bg-black text-white rounded">Filtrar</button>
  </form>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead><tr class="bg-gray-50 border-b">
        <th class="p-2 text-left">Usuario</th>
        <th class="p-2 text-left">Libro</th>
        <th class="p-2 text-left">Estado</th>
        <th class="p-2 text-left">Fechas</th>
        <th class="p-2 text-left w-56">Acciones</th>
      </tr></thead>
      <tbody>
        @foreach($loans as $l)
          <tr class="border-t">
            <td class="p-2">{{ $l->user->email }}</td>
            <td class="p-2">{{ $l->book->title }}</td>
            <td class="p-2">{{ $l->status }}</td>
            <td class="p-2 text-xs">
              Sol: {{ $l->created_at->format('Y-m-d') }}<br>
              Prestado: {{ $l->loaned_at ? $l->loaned_at->format('Y-m-d') : '—' }}<br>
              Vence: {{ $l->due_at ? $l->due_at->format('Y-m-d') : '—' }}<br>
              Devuelto: {{ $l->returned_at ? $l->returned_at->format('Y-m-d') : '—' }}
            </td>
            <td class="p-2">
              @if($l->status==='requested')
                <form method="POST" action="{{ route('admin.loans.approve',$l->id) }}" class="flex gap-2 items-center">
                  @csrf
                  <input type="date" name="due_at" class="border p-1 rounded" required>
                  <button class="px-3 py-1 rounded bg-indigo-600 text-white">Aprobar</button>
                </form>
              @else
                —
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $loans->links() }}</div>
</x-app-layout>
