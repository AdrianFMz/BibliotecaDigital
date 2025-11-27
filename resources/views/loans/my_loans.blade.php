<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Mis préstamos</h2></x-slot>

  {{-- listado --}}
  <div class="space-y-3">
    @forelse($list as $loan)
      <div class="border rounded p-3 flex items-center gap-4 justify-between" id="loan-card-{{ $loan->id }}">
        {{-- Portada + datos --}}
        <div class="flex items-center gap-4">
          {{-- Portada --}}
          <img
            src="{{ $loan->book->cover_image ?: asset('images/placeholder-book.jpg') }}"
            alt="Portada"
            class="w-16 h-24 object-cover rounded"
            onerror="this.onerror=null;this.src='{{ asset('images/placeholder-book.jpg') }}';"
          />

          {{-- Texto --}}
          <div>
            <div class="font-semibold">{{ $loan->book->title }}</div>

            {{-- Badge de estado --}}
            @php
              $status = $loan->status;
              $badge = match($status) {
                'requested' => 'bg-yellow-100 text-yellow-800',
                'approved'  => 'bg-blue-100 text-blue-800',
                'loaned'    => 'bg-indigo-100 text-indigo-800',
                'returned'  => 'bg-green-100 text-green-800',
                default     => 'bg-gray-100 text-gray-800',
              };
            @endphp
            <span class="inline-block mt-1 px-2 py-0.5 text-xs rounded {{ $badge }}">
              {{ $status }}
            </span>

            {{-- Fechas --}}
            <div class="text-sm text-gray-600 mt-1" id="loan-info-{{ $loan->id }}">
              Prestado: {{ $loan->loaned_at?->format('Y-m-d') ?? '—' }}
              &nbsp;→&nbsp;
              Vence: {{ $loan->due_at?->format('Y-m-d') ?? '—' }}
              @if($loan->returned_at)
                &nbsp;·&nbsp; Devuelto: {{ $loan->returned_at->format('Y-m-d') }}
              @endif
            </div>
          </div>
        </div>

        {{-- Acciones --}}
        <div class="flex items-center gap-2 shrink-0" id="loan-actions-{{ $loan->id }}">
          {{-- LEER (si aprobado/loaned y hay file_url) --}}
          @if(in_array($loan->status, ['approved','loaned']) && ($loan->book?->file_url))
            <a href="{{ route('books.read', $loan->book_id) }}"
               target="_blank"
               class="px-3 py-1 rounded bg-emerald-600 text-white hover:bg-emerald-700">
              Leer
            </a>
          @endif

          {{-- DEVOLVER (si aprobado/loaned y no devuelto) --}}
          @if(in_array($loan->status, ['approved','loaned']) && is_null($loan->returned_at))
            <form method="POST" action="{{ route('loans.return', $loan->id) }}">
              @csrf
              <button class="px-3 py-1 rounded bg-slate-900 text-white hover:bg-black">
                Devolver
              </button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <div class="border rounded p-4 text-gray-600">
        Aún no tienes préstamos.
      </div>
    @endforelse
  </div>

  {{-- paginación --}}
  @if(method_exists($list, 'links'))
    <div class="mt-4">{{ $list->links() }}</div>
  @endif



  <script>
  function myLoans(){
    return {
      async devolver(id){
        const btn = document.getElementById('btn-return-'+id);
        btn.disabled = true;
        try{
          const res = await fetch('{{ route('loans.return',0) }}'.replace('/0/','/'+id+'/'), {
            method:'POST',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
          });
          const json = await res.json();
          if(json.ok){
            const info = document.getElementById('loan-info-'+id);
            info.innerHTML = info.innerHTML.replace(/^approved/, 'returned') + ` · devuelto: ${json.returned_at}`;
            btn.parentElement.innerHTML = '—';
            window.dispatchEvent(new CustomEvent('toast',{detail:'Devuelto ✅'}));
          }else{
            window.dispatchEvent(new CustomEvent('toast',{detail: json.msg || 'Error al devolver'}));
          }
        }catch(e){
          window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
        }finally{
          btn.disabled = false;
        }
      }
    }
  }
  </script>
</x-app-layout>
