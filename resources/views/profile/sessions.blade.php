<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Sesiones activas</h2></x-slot>

  @if(session('ok'))
    <div class="mb-3 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="mb-3 p-2 rounded bg-red-100 text-red-800">
      <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="bg-white rounded shadow p-4">
    <table class="w-full text-sm">
      <thead><tr class="bg-gray-50">
        <th class="p-2 text-left">IP</th>
        <th class="p-2 text-left">User Agent</th>
        <th class="p-2 text-left">Última actividad</th>
        <th class="p-2 text-left">Actual</th>
        <th class="p-2 text-left">Acciones</th>
      </tr></thead>
      <tbody>
      @forelse($sessions as $s)
        <tr class="border-t">
          <td class="p-2">{{ $s->ip ?: '—' }}</td>
          <td class="p-2 truncate max-w-[26rem]" title="{{ $s->ua }}">{{ $s->ua ?: '—' }}</td>
          <td class="p-2">{{ $s->last_activity }}</td>
          <td class="p-2">{{ $s->is_current ? 'Sí' : 'No' }}</td>
          <td class="p-2">
            @if(!$s->is_current)
              <form method="POST" action="{{ route('profile.sessions.destroy', $s->id) }}">
                @csrf @method('DELETE')
                <button class="px-3 py-1 rounded bg-slate-900 text-white">Cerrar</button>
              </form>
            @else
              —
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="p-3 text-gray-500">Sin sesiones.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4 bg-white rounded shadow p-4">
    <h3 class="font-semibold mb-2">Cerrar otras sesiones</h3>
    <form method="POST" action="{{ route('profile.sessions.logoutOthers') }}" class="flex gap-2 items-center">
      @csrf
      <input type="password" name="password" class="border p-2 rounded" placeholder="Tu contraseña" required>
      <button class="px-4 py-2 rounded bg-black text-white">Cerrar todas menos esta</button>
    </form>
  </div>
</x-app-layout>
