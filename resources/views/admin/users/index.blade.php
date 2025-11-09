<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Usuarios & Roles</h2></x-slot>

  @if(session('ok'))
    <div class="mb-3 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif

  <form method="GET" class="mb-3 flex gap-2">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o email" class="border p-2 rounded w-64">
    <button class="px-3 py-2 rounded bg-black text-white">Buscar</button>
  </form>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="bg-gray-50 border-b">
          <th class="text-left p-2">ID</th>
          <th class="text-left p-2">Nombre</th>
          <th class="text-left p-2">Email</th>
          <th class="text-left p-2">Roles</th>
          <th class="text-left p-2 w-36">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr class="border-t">
            <td class="p-2">{{ $u->id }}</td>
            <td class="p-2">{{ $u->name }}</td>
            <td class="p-2">{{ $u->email }}</td>
            <td class="p-2">{{ $u->roles->pluck('name')->join(', ') ?: '—' }}</td>
            <td class="p-2">
              <a href="{{ route('admin.users.edit',$u->id) }}" class="px-3 py-1 rounded bg-indigo-600 text-white">Editar</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $users->links() }}</div>
</x-app-layout>
