<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Editar roles — {{ $user->email }}</h2>
  </x-slot>

  @if ($errors->any())
    <div class="mb-3 p-3 rounded bg-red-100 text-red-800">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.users.update',$user->id) }}"
        class="bg-white border rounded p-4 space-y-4 max-w-xl">
    @csrf @method('PUT')

    <div>
      <div class="text-sm text-gray-600 mb-1">Usuario</div>
      <div class="font-semibold">{{ $user->name }} <span class="text-gray-500">({{ $user->email }})</span></div>
    </div>

    <div>
      <label class="block text-sm mb-1">Roles</label>
      <div class="flex flex-col gap-2">
        @php $current = $user->roles->pluck('name')->toArray(); @endphp
        @foreach($roles as $roleName)
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="roles[]" value="{{ $roleName }}"
                   @checked(in_array($roleName, old('roles', $current)))>
            <span>{{ $roleName }}</span>
          </label>
        @endforeach
      </div>
      @error('roles')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
    </div>

    <div class="flex gap-2">
      <button class="px-4 py-2 rounded bg-indigo-600 text-white">Guardar</button>
      <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded border">Cancelar</a>
    </div>
  </form>
</x-app-layout>
