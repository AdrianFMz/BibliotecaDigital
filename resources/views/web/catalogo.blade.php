<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Catálogo</h2></x-slot>

  @if(session('ok'))
    <div class="mb-4 p-2 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
  @endif

  {{-- Catálogo dinámico con Alpine + fetch --}}
  <div x-data="catalogo()" x-init="init()" class="mb-10">
    <form @submit.prevent="buscar" class="mb-4 grid md:grid-cols-5 gap-3">
      <input x-model="q.title"  class="border p-2 rounded" placeholder="Título">
      <input x-model="q.author" class="border p-2 rounded" placeholder="Autor">
      <input x-model="q.genre"  class="border p-2 rounded" placeholder="Género">
      <input x-model="q.isbn"   class="border p-2 rounded" placeholder="ISBN">
      <button class="border px-4 py-2 rounded bg-black text-white">Buscar</button>
    </form>

    <p class="mb-3 text-sm text-gray-600">
      <span x-text="meta.total ?? 0"></span> resultados
    </p>

    <template x-if="loading">
      <div class="text-gray-600">Cargando…</div>
    </template>

    <div class="grid md:grid-cols-3 gap-4" x-show="!loading">
      <template x-for="b in data" :key="b.id">
        <div class="bg-white rounded shadow p-4">
          <template x-if="b.cover_image">
            <img :src="b.cover_image" alt="" class="w-full aspect-[2/3] object-cover rounded mb-3" loading="lazy">
          </template>
          <template x-if="!b.cover_image">
            <img src="{{ asset('images/placeholder-book.jpg') }}" alt="" class="w-full aspect-[2/3] object-cover rounded mb-3" loading="lazy">
          </template>

          <div class="text-xs text-gray-500" x-text="b.isbn"></div>
          <h3 class="font-semibold" x-text="b.title"></h3>
          <p class="text-gray-600" x-text="b.author"></p>
          <p class="text-xs text-gray-500"><span x-text="b.genre"></span> · <span x-text="b.publication_year"></span></p>

          @auth
            <button
              class="mt-2 px-3 py-1 rounded text-white"
              :class="(b.available_copies ?? 0) <= 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-slate-900 hover:bg-black'"
              :disabled="(b.available_copies ?? 0) <= 0"
              @click="solicitar(b)"
            >
              <span x-text="(b.available_copies ?? 0) <= 0 ? 'Sin copias' : 'Solicitar préstamo'"></span>
            </button>
          @endauth
        </div>
      </template>
    </div>

<div class="mt-4 flex gap-2 items-center">
  <button class="px-3 py-1 border rounded" @click="prev" :disabled="meta.current_page<=1">Prev</button>
  <span>Página <span x-text="meta.current_page"></span> / <span x-text="meta.last_page"></span></span>
  <button class="px-3 py-1 border rounded" @click="next" :disabled="meta.current_page>=meta.last_page">Next</button>
</div>


<script>
  function catalogo(){
    return {
      q: {
        title:  '{{ request('title') }}',
        author: '{{ request('author') }}',
        genre:  '{{ request('genre') }}',
        isbn:   '{{ request('isbn') }}',
      },
      meta: { current_page: 1, last_page: 1, per_page: 12, total: 0 },
      data: [],
      loading: false,

      init(){ this.buscar(); },

      async buscar(page=null){
        this.loading = true;
        try{
          const params = new URLSearchParams({
            ...this.q,
            perPage: this.meta.per_page || 12,
            page: page || this.meta.current_page || 1,
          });

          const res  = await fetch(`/api/books?${params.toString()}`, { headers: { 'Accept':'application/json' }});
          const json = await res.json();

          // asegura estructura y números
          const m = json.meta ?? {};
          this.meta = {
            current_page: parseInt(m.current_page ?? 1),
            last_page:    parseInt(m.last_page ?? 1),
            per_page:     parseInt(m.per_page ?? 12),
            total:        parseInt(m.total ?? 0),
          };

          this.data = Array.isArray(json.data) ? json.data : [];
          // console.log(this.meta); // <- descomenta para ver qué llega
        }catch(e){
          console.error(e);
          this.meta = { current_page:1, last_page:1, per_page:12, total:0 };
          this.data = [];
        }finally{
          this.loading = false;
        }
      },

      next(){
        if(this.meta.current_page < this.meta.last_page){
          this.buscar(this.meta.current_page + 1);
        }
      },

      async solicitar(b){
        if((b.available_copies ?? 0) <= 0){ 
          window.dispatchEvent(new CustomEvent('toast',{detail:'Sin copias disponibles'}));
          return;
        }
        try{
          const res = await fetch('{{ route('loans.request') }}', {
            method:'POST',
            headers:{
              'X-CSRF-TOKEN':'{{ csrf_token() }}',
              'Accept':'application/json',
              'Content-Type':'application/json'
            },
            body: JSON.stringify({ book_id: b.id })
          });
          const json = await res.json();
          if(json.ok){
            window.dispatchEvent(new CustomEvent('toast',{detail: json.msg || 'Solicitud enviada'}));
          }else{
            window.dispatchEvent(new CustomEvent('toast',{detail: json.msg || 'No se pudo solicitar'}));
          }
        }catch(e){
          window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
        }
      },

      prev(){
        if(this.meta.current_page > 1){
          this.buscar(this.meta.current_page - 1);
        }
      },
    }
  }
</script>

</x-app-layout>
