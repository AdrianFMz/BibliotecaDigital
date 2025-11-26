<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Préstamos — Administración</h2></x-slot>

  @if(session('ok'))
    <div class="mb-4 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
      <ul class="list-disc pl-5">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
    <select name="status" class="border p-2 rounded">
      <option value="">Todos</option>
      <option value="requested" @selected(request('status')==='requested')>Solicitados</option>
      <option value="approved"  @selected(request('status')==='approved')>Aprobados</option>
      <option value="returned"  @selected(request('status')==='returned')>Devueltos</option>
    </select>
    <input name="q" value="{{ request('q') }}" class="border p-2 rounded" placeholder="Buscar por usuario/libro">
    <button class="px-3 py-2 rounded bg-black text-white">Filtrar</button>
  </form>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="w-full text-sm">
      <thead>
        <tr class="bg-gray-50 border-b">
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Usuario</th>
          <th class="p-2 text-left">Libro</th>
          <th class="p-2 text-left">Estado</th>
          <th class="p-2 text-left">Fechas</th>
          <th class="p-2 text-left w-52">Acciones</th>
        </tr>
      </thead>

      <tbody x-data="loansAdmin()">
        @forelse($loans as $l)
          <tr id="loan-row-{{ $l->id }}" class="border-t">
            <td class="p-2 align-top">{{ $l->id }}</td>
            <td class="p-2 align-top">{{ $l->user->email }}</td>
            <td class="p-2 align-top">{{ $l->book->title }}</td>

            <td class="p-2 align-top" id="loan-status-{{ $l->id }}">{{ $l->status }}</td>

            <td class="p-2 align-top text-xs" id="loan-dates-{{ $l->id }}">
              Sol: {{ $l->created_at->format('Y-m-d') }}<br>
              Prestado: {{ $l->loaned_at?->format('Y-m-d') ?? '—' }}<br>
              Vence: {{ $l->due_at?->format('Y-m-d') ?? '—' }}<br>
              Devuelto: {{ $l->returned_at?->format('Y-m-d') ?? '—' }}
            </td>

            <td class="p-2 align-top" id="loan-actions-{{ $l->id }}">
              @if($l->status==='requested')
                <button class="px-3 py-1 rounded bg-indigo-600 text-white"
                        @click="openApprove({{ $l->id }}, '{{ addslashes($l->book->title) }}')">
                  Aprobar
                </button>
              @elseif($l->status==='approved')
                <button class="px-3 py-1 rounded bg-slate-900 text-white"
                        @click="markReturned({{ $l->id }})">
                  Marcar devuelto
                </button>
              @else
                —
              @endif
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-center text-gray-500" colspan="6">Sin resultados</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $loans->links() }}</div>

  {{-- ======= Modal Aprobar ======= --}}
  <style>[x-cloak]{display:none!important}</style>

  <div x-data="approveModal()" x-cloak x-show="open" x-transition
       class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div @click.away="close" class="bg-white rounded-2xl shadow p-6 w-full max-w-md">
      <h3 class="text-lg font-semibold mb-2">Aprobar préstamo</h3>
      <p class="text-sm text-gray-600 mb-4">
        Libro: <span class="font-medium" x-text="title"></span>
      </p>

      <label class="block text-sm mb-2">Fecha de vencimiento</label>
      <input type="date" x-model="due_at" class="border rounded p-2 w-full mb-4">

      <div class="flex justify-end gap-2">
        <button class="px-4 py-2 rounded border" @click="close">Cancelar</button>
        <button class="px-4 py-2 rounded bg-indigo-600 text-white" @click="confirm">Aprobar</button>
      </div>
    </div>
  </div>

  <script>
    function loansAdmin(){
      return {
        openApprove(id, title){
          const modal = document.querySelector('[x-data^="approveModal"]');
          const api   = Alpine.$data(modal);
          api.show(id, title);
        },

        async markReturned(id){
          try{
            const res = await fetch('{{ route('admin.loans.return', 0) }}'.replace('/0/','/'+id+'/'), {
              method:'POST',
              headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
            });
            const json = await res.json();
            if(json.ok){
              document.getElementById('loan-status-'+id).innerText = 'returned';
              const dates = document.getElementById('loan-dates-'+id);
              dates.innerHTML = dates.innerHTML
                .replace(/Devuelto: .*$/m, '') // limpia línea si existía
                + `\nDevuelto: ${json.returned_at ?? new Date().toISOString().slice(0,10)}`;
              document.getElementById('loan-actions-'+id).innerHTML = '—';
              window.dispatchEvent(new CustomEvent('toast',{detail:'Devuelto ✅'}));
            }else{
              window.dispatchEvent(new CustomEvent('toast',{detail: json.msg || 'No se pudo marcar devuelto'}));
            }
          }catch(e){
            window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
          }
        }
      }
    }

    function approveModal(){
      return {
        open:false, id:null, title:'', due_at:'',
        show(id, title){
          this.id = id; this.title = title;
          this.due_at = new Date(Date.now()+14*86400000).toISOString().slice(0,10); // 14 días
          this.open = true;
        },
        close(){ this.open = false; this.id=null; this.title=''; this.due_at=''; },

        async confirm(){
          if(!this.due_at){
            window.dispatchEvent(new CustomEvent('toast',{detail:'Elige fecha'}));
            return;
          }
          try{
            const res = await fetch('{{ route('admin.loans.approve', 0) }}'.replace('/0/','/'+this.id+'/'), {
              method:'POST',
              headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json','Content-Type':'application/json'},
              body: JSON.stringify({ due_at: this.due_at })
            });
            const json = await res.json();
            if(json.ok){
              document.getElementById('loan-status-'+this.id).innerText = 'approved';
              const dates = document.getElementById('loan-dates-'+this.id);
              const today = new Date().toISOString().slice(0,10);
              dates.innerHTML = dates.innerHTML
                .replace(/Prestado: .*?<br>/, `Prestado: ${today}<br>`)
                .replace(/Vence: .*?<br>/,    `Vence: ${this.due_at}<br>`);
              document.getElementById('loan-actions-'+this.id).innerHTML =
                `<button class="px-3 py-1 rounded bg-slate-900 text-white"
                         onclick="Alpine.$data(document.querySelector('tbody[x-data^=loansAdmin]')).markReturned(${this.id})">
                   Marcar devuelto
                 </button>`;
              window.dispatchEvent(new CustomEvent('toast',{detail:'Aprobado ✅'}));
              this.close();
            }else{
              window.dispatchEvent(new CustomEvent('toast',{detail: json.msg || 'Error al aprobar'}));
            }
          }catch(e){
            window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
          }
        }
      }
    }
  </script>
</x-app-layout>
