import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.catalogo = function(showBase, loansRoute, csrf) {
  return {
    q: { title:'', author:'', genre:'', isbn:'' },
    meta: { current_page:1, last_page:1, per_page:12, total:0 },
    data: [],
    loading:false,

    init(){ this.buscar(); },

    showUrl(id){ return showBase.replace(/0$/, id); },

    async buscar(page=null){
      this.loading = true;
      try{
        const params = new URLSearchParams({
          ...this.q,
          perPage: this.meta.per_page || 12,
          page: page || this.meta.current_page || 1,
        });
        const res  = await fetch(`/api/books?${params.toString()}`, { headers:{ Accept:'application/json' }});
        const json = await res.json();
        const m = json.meta ?? {};
        this.meta = {
          current_page: parseInt(m.current_page ?? 1),
          last_page:    parseInt(m.last_page ?? 1),
          per_page:     parseInt(m.per_page ?? 12),
          total:        parseInt(m.total ?? 0),
        };
        this.data = Array.isArray(json.data) ? json.data : [];
      } catch(e) {
        console.error('catalogo.buscar()', e);
        this.meta = { current_page:1, last_page:1, per_page:12, total:0 };
        this.data = [];
      } finally {
        this.loading = false;
      }
    },

    next(){ if(this.meta.current_page < this.meta.last_page) this.buscar(this.meta.current_page + 1); },
    prev(){ if(this.meta.current_page > 1) this.buscar(this.meta.current_page - 1); },

    async solicitar(b){
      if((b.available_copies ?? 0) <= 0){
        window.dispatchEvent(new CustomEvent('toast',{detail:'Sin copias disponibles'}));
        return;
      }
      try{
        const res = await fetch(loansRoute, {
          method:'POST',
          headers:{ 'X-CSRF-TOKEN': csrf, Accept:'application/json','Content-Type':'application/json' },
          body: JSON.stringify({ book_id: b.id })
        });
        const json = await res.json();
        window.dispatchEvent(new CustomEvent('toast',{detail: json.ok ? (json.msg || 'Solicitud enviada') : (json.msg || 'No se pudo solicitar')}));
      } catch(e) {
        window.dispatchEvent(new CustomEvent('toast',{detail:'Error de red'}));
      }
    },
  }
}



Alpine.start();
