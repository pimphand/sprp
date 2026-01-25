{{-- resources/views/piket/roster_index.blade.php --}}
<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Manajemen Jadwal Piket
    </h2>
  </x-slot>

  <div
    x-data="rosterPage({
      indexUrl:    '{{ route('admin.attendance.duty-rosters.versions') }}',
      storeUrl:    '{{ route('admin.attendance.duty-rosters.store') }}',
      updateUrl:   (id) => '{{ route('admin.attendance.duty-rosters.update', ':id') }}'.replace(':id', id),
      destroyUrl:  (id) => '{{ route('admin.attendance.duty-rosters.destroy', ':id') }}'.replace(':id', id),
      detailsUrl:  (id) => '{{ route('admin.attendance.duty-rosters.details', ':id') }}'.replace(':id', id),
      teacherSearchUrl: '{{ route('admin.attendance.duty-rosters.teacher-search') }}',
      csrf:        '{{ csrf_token() }}',
    })"
    x-init="load()"
    class="space-y-0"
  >
    {{-- Flash success simple (optional) --}}
    <template x-if="flash">
      <div class="p-3 rounded border border-emerald-300 bg-emerald-50 text-emerald-800" x-text="flash"></div>
    </template>

    {{-- ACTION BAR --}}
    <div class="bg-white border rounded p-4">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="text-sm text-gray-600">
          Tahun ajaran aktif • daftar versi jadwal piket
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <button @click="openAdd()" class="px-3 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none">
            Tambahkan Jadwal Piket
          </button>

          <button
            @click="openEdit()"
            :disabled="!selected || selected.details_count>0"
            :class="btnClass(!selected || selected.details_count>0)"
          >
            Edit Jadwal Piket
          </button>

          <button
            @click="remove()"
            :disabled="!selected || selected.details_count>0"
            :class="btnDangerClass(!selected || selected.details_count>0)"
          >
            Hapus Jadwal Piket
          </button>

          <button
            @click="openManage()"
            :disabled="!selected"
            :class="btnOutlineClass(!selected)"
            title="Lihat & isi petugas piket harian"
          >
            Lihat / Isi Petugas Piket
          </button>
        </div>
      </div>

      {{-- TABLE --}}
      <div class="mt-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-3 py-2 text-left">Mulai Berlaku</th>
              <th class="px-3 py-2 text-left">Berakhir</th>
              <th class="px-3 py-2 text-left">Jumlah Petugas</th>
            </tr>
          </thead>
          <tbody>
            <template x-if="versions.length === 0">
              <tr>
                <td colspan="3" class="px-3 py-6 text-center text-gray-500">Belum ada versi jadwal.</td>
              </tr>
            </template>
            <template x-for="v in versions" :key="v.id">
              <tr
                class="border-t cursor-pointer hover:bg-indigo-50"
                :class="selected && selected.id===v.id ? 'bg-indigo-100' : ''"
                @click="select(v)"
              >
                <td class="px-3 py-2" x-text="fmt(v.start_date)"></td>
                <td class="px-3 py-2" x-text="v.end_date ? fmt(v.end_date) : '—'"></td>
                <td class="px-3 py-2" x-text="v.details_count"></td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>

    {{-- MODAL: ADD/EDIT VERSION --}}
    <div
      x-cloak
      x-show="modalVersion.open"
      class="fixed inset-0 z-30 flex items-center justify-center bg-black/40 p-4"
      @keydown.escape.window="modalVersion.open=false"
    >
      <div class="w-full max-w-lg rounded-xl bg-white shadow p-5 space-y-4">
        <div class="text-lg font-semibold" x-text="modalVersion.mode==='add' ? 'Tambahkan Jadwal Piket' : 'Edit Jadwal Piket'"></div>

        <div class="grid gap-2">
          <label class="text-xs text-gray-500">Mulai Berlaku</label>
          <input type="date" x-model="modalVersion.form.start_date" class="rounded border-gray-300">
          <p class="text-[11px] text-gray-500">Versi aktif sebelumnya otomatis berakhir pada tanggal ini.</p>
        </div>

        <div class="flex gap-2 justify-end pt-2">
          <button class="px-3 py-2 text-sm rounded border hover:bg-gray-50" @click="modalVersion.open=false">Batal</button>
          <button class="px-3 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-700" @click="submitVersion()">Simpan</button>
        </div>
      </div>
    </div>

    {{-- MODAL: MANAGE DAILY STAFF --}}
    <div
      x-cloak
      x-show="modalManage.open"
      class="fixed inset-0 z-30 flex items-center justify-center bg-black/40 p-4"
      @keydown.escape.window="modalManage.open=false"
    >
      <div class="w-full max-w-3xl rounded-xl bg-white shadow p-5">
        <div class="flex items-center justify-between mb-3">
          <div class="text-lg font-semibold">
            Petugas Piket • <span x-text="selected ? fmt(selected.start_date) : ''"></span>
          </div>
          <button class="px-3 py-1 rounded border hover:bg-gray-50" @click="modalManage.open=false">Tutup</button>
        </div>

        <template x-if="loadingManage">
          <div class="p-8 text-center text-gray-500">Memuat data…</div>
        </template>

        <template x-if="!loadingManage">
          {{-- >>> perbaikan penting: kirim $event ke saveManage <<< --}}
          <form @submit.prevent="saveManage($event)">
            <div class="overflow-x-auto">
              <table class="min-w-max w-full border border-gray-200 rounded">
                <thead class="bg-gray-50 text-xs">
                  <tr>
                    <th class="px-3 py-2 text-left">Hari</th>
                    <th class="px-3 py-2 text-left">Pilih Petugas (ketik ≥4 huruf)</th>
                  </tr>
                </thead>
                <tbody>
                  <template x-for="(label, i) in days" :key="i">
                    <tr class="border-t align-top">
                      <td class="px-3 py-2 font-medium" x-text="label"></td>
                      <td class="px-3 py-2">
                        {{-- token select per-hari --}}
                        <div x-data="tokenSelect({
                              initial: manage.map[i] || [],
                              day: i,
                              searchUrl: cfg.teacherSearchUrl,
                              csrf: cfg.csrf
                            })" class="space-y-1">

                          {{-- chips + input --}}
                          <div class="w-full min-h-[42px] rounded border border-gray-300 px-2 py-1 flex flex-wrap gap-1"
                               @click="$refs.q.focus()">
                            <template x-for="u in selected" :key="u.id">
                              <span class="inline-flex items-center gap-1 rounded bg-indigo-100 text-indigo-800 text-xs px-2 py-1">
                                <span x-text="u.name"></span>
                                <button type="button" class="hover:text-indigo-900" @click="remove(u.id)">×</button>
                                <input type="hidden" :name="`days[${day}][]`" :value="u.id">
                              </span>
                            </template>
                            <input x-ref="q"
                                   type="text"
                                   x-model="q"
                                   @input.debounce.250ms="onType()"
                                   placeholder="Ketik nama…"
                                   class="flex-1 min-w-[160px] border-0 focus:ring-0 text-sm py-1" />
                          </div>

                          {{-- dropdown hasil --}}
                          <div x-show="open && results.length"
                               class="mt-1 max-h-56 overflow-auto rounded border border-gray-200 bg-white shadow"
                               @mousedown.prevent>
                            <template x-for="r in results" :key="r.id">
                              <button type="button"
                                      class="w-full text-left px-3 py-2 text-sm hover:bg-indigo-50"
                                      @click="pick(r)">
                                <span x-text="r.name"></span>
                              </button>
                            </template>
                          </div>

                          <p class="text-[11px] text-gray-500" x-text="`${selected.length} petugas dipilih`"></p>
                        </div>
                      </td>
                    </tr>
                  </template>
                </tbody>
              </table>
            </div>

            <div class="mt-4 flex justify-end gap-2">
              <button type="button" class="px-3 py-2 rounded border hover:bg-gray-50" @click="modalManage.open=false">Batal</button>
              <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Simpan Petugas</button>
            </div>
          </form>
        </template>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    // ===== Helpers tombol style
    function btnClass(disabled){ return `px-3 py-2 text-sm rounded ${disabled?'bg-gray-200 text-gray-500':'bg-slate-700 text-white hover:bg-slate-800'}` }
    function btnOutlineClass(disabled){ return `px-3 py-2 text-sm rounded border ${disabled?'border-gray-200 text-gray-400':'border-slate-600 text-slate-700 hover:bg-slate-50'}` }
    function btnDangerClass(disabled){ return `px-3 py-2 text-sm rounded ${disabled?'bg-gray-200 text-gray-500':'bg-rose-600 text-white hover:bg-rose-700'}` }

    // ===== Page store (Alpine)
    function rosterPage(cfg){
      return {
        cfg,
        versions: [],
        selected: null,
        flash: '',
        loadingManage: false,

        // modal state
        modalVersion: { open:false, mode:'add', form:{ start_date:'' } },
        modalManage:  { open:false },

        // days label
        days: {1:'Senin',2:'Selasa',3:'Rabu',4:'Kamis',5:'Jumat',6:'Sabtu',7:'Minggu'},

        // manage data
        manage: { version_id:null, teachers:[], map:{}, maxPerDay:0 },

        async load(){
          const res = await fetch(cfg.indexUrl, {headers:{'Accept':'application/json'}});
          this.versions = res.ok ? await res.json() : [];
          this.selected = null;
        },
        fmt(d){ try{ return new Date(d).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'}) }catch(e){ return d } },
        select(v){ this.selected = v; },

        // ==== ADD/EDIT VERSION
        openAdd(){ this.modalVersion = {open:true, mode:'add', form:{start_date:''}}; },
        openEdit(){
          if(!this.selected || this.selected.details_count>0) return;
          this.modalVersion = {open:true, mode:'edit', form:{start_date:this.selected.start_date}};
        },
        async submitVersion(){
          const payload = new FormData();
          payload.append('start_date', this.modalVersion.form.start_date || '');
          const opt = {
            method: this.modalVersion.mode==='add' ? 'POST' : 'POST',
            headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept':'application/json' },
            body: payload
          };
          let url = cfg.storeUrl;
          if(this.modalVersion.mode==='edit' && this.selected){
            opt.method = 'POST';
            payload.append('_method','PUT');
            url = cfg.updateUrl(this.selected.id);
          }
          const res = await fetch(url, opt);
          if(res.ok){
            this.modalVersion.open=false;
            this.flash = 'Jadwal tersimpan.';
            this.load();
          }else{
            alert('Gagal menyimpan. Periksa tanggal & aturan.');
          }
        },
        async remove(){
          if(!this.selected || this.selected.details_count>0) return;
          if(!confirm('Hapus jadwal ini? Tindakan tidak dapat dibatalkan.')) return;
          const res = await fetch(cfg.destroyUrl(this.selected.id), {
            method:'POST',
            headers:{'X-CSRF-TOKEN': cfg.csrf, 'Accept':'application/json'},
            body: new URLSearchParams({'_method':'DELETE'})
          });
          if(res.ok){ this.flash='Jadwal dihapus.'; this.load(); } else { alert('Gagal menghapus.'); }
        },

        // ==== MANAGE STAFF
        async openManage(){
          if(!this.selected) return;
          this.modalManage.open = true;
          this.loadingManage = true;
          const res = await fetch(cfg.detailsUrl(this.selected.id), {headers:{'Accept':'application/json'}});
          if(res.ok){
            const d = await res.json();
            this.manage = {
              version_id: this.selected.id,
              teachers:   d.teachers || [],
              map:        d.map      || {},
              maxPerDay:  0,
            };
          } else {
            this.manage = {version_id:null, teachers:[], map:{}, maxPerDay:0};
          }
          this.loadingManage = false;
        },
        async saveManage(e){
          const formEl = e.target;
          const payload = new FormData(formEl);
          payload.append('_token', cfg.csrf);

          const res = await fetch(cfg.detailsUrl(this.selected.id), {
            method:'POST',
            headers:{ 'Accept':'application/json' },
            body: payload
          });
          if(res.ok){
            this.modalManage.open = false;
            this.flash = 'Petugas piket tersimpan.';
            this.load();
          }else{
            alert('Gagal menyimpan petugas.');
          }
        }
      }
    }

    // token select per-hari dengan pencarian AJAX
    function tokenSelect({ initial = [], day, searchUrl, csrf }) {
      return {
        day, csrf, searchUrl,
        selected: [],    // [{id,name}]
        q: '', open: false, results: [],

        async hydrateInitial() {
          if (!Array.isArray(initial) || initial.length === 0) return;
          const url = new URL(searchUrl, window.location.origin);
          url.searchParams.set('ids', initial.join(','));
          const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
          if (res.ok) { this.selected = await res.json(); }
        },

        async onType() {
          this.open = false;
          const q = (this.q || '').trim();
          if (q.length < 4) { this.results = []; return; }
          const url = new URL(this.searchUrl, window.location.origin);
          url.searchParams.set('q', q);
          const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
          if (!res.ok) return;
          const data = await res.json();
          const picked = new Set(this.selected.map(s => s.id));
          this.results = data.filter(d => !picked.has(d.id));
          this.open = true;
        },

        pick(r) {
          this.selected.push(r);
          this.q = '';
          this.open = false;
          this.results = [];
        },
        remove(id) {
          this.selected = this.selected.filter(s => s.id !== id);
        },

        async init() {
          await this.hydrateInitial();
          document.addEventListener('click', (e) => {
            if (!e.target.closest('[x-data^="tokenSelect"]')) this.open = false;
          });
        }
      }
    }
  </script>
  @endpush
</x-app-layout>
