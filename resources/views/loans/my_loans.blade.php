<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Mis préstamos</h2></x-slot>

  @if(session('ok'))<div class="mb-3 p-2 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif

  <div class="space-y-3">
    @foreach($list as $loan)
      <div class="border rounded p-3 flex items-center justify-between">
        <div>
          <div class="font-semibold">{{ $loan->book->title }}</div>
          <div class="text-sm text-gray-600">{{ $loan->status }} · {{ $loan->loaned_at?->format('Y-m-d') }} → {{ $loan->due_at?->format('Y-m-d') }}</div>
        </div>
        @if($loan->status==='approved')
          <form method="POST" action="{{ route('loans.return',$loan->id) }}">@csrf
            <button class="px-3 py-1 rounded bg-slate-900 text-white">Devolver</button>
          </form>
        @endif
      </div>
    @endforeach
  </div>

  <div class="mt-4">{{ $list->links() }}</div>
</x-app-layout>
