<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Mis préstamos</h2></x-slot>

  <div x-data="myLoans()" class="space-y-3">
    @foreach($list as $loan)
      <div class="border rounded p-3 flex items-center justify-between" id="loan-card-{{ $loan->id }}">
        <div>
          <div class="font-semibold">{{ $loan->book->title }}</div>
          <div class="text-sm text-gray-600" id="loan-info-{{ $loan->id }}">
            {{ $loan->status }} ·
            {{ $loan->loaned_at?->format('Y-m-d') }} → {{ $loan->due_at?->format('Y-m-d') }}
            @if($loan->returned_at)
              · devuelto: {{ $loan->returned_at->format('Y-m-d') }}
            @endif
          </div>
        </div>

        @if($loan->status==='approved')
          <div>
            <button
              class="px-3 py-1 rounded bg-slate-900 text-white"
              @click="devolver({{ $loan->id }})"
              id="btn-return-{{ $loan->id }}"
            >Devolver</button>
          </div>
        @endif
      </div>
    @endforeach
  </div>

  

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
