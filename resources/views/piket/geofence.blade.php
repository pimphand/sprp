<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Rekap Geofencing — Waktu Masuk & Keterlambatan
    </h2>
  </x-slot>

 <style>
  [x-cloak]{display:none!important}
  .row-card{border:1px solid #e5e7eb;border-radius:8px}
  .badge{display:inline-flex;align-items:center;gap:6px;padding:2px 8px;border-radius:9999px;font-size:12px;border:1px solid transparent}
  .b-green{background:#ecfdf5;color:#065f46;border-color:#a7f3d0}
  .b-yellow{background:#fffbeb;color:#92400e;border-color:#fde68a}
  .b-blue{background:#eff6ff;color:#1e40af;border-color:#bfdbfe}
  .b-red{background:#fee2e2;color:#991b1b;border-color:#fecaca}
  .b-gray{background:#f3f4f6;color:#374151;border-color:#e5e7eb}
  .pill{padding:2px 6px;border-radius:6px;font-size:11px;border:1px solid #e5e7eb}
  .hol{background:#fee2e2}
  .tr-select{background:#f0f9ff}
  .tr-select td{border-top-color:#bae6fd!important}
</style>


  <div x-data="geoPage()" x-init="init()" class="space-y-4">

    {{-- FILTER BAR --}}
    <!-- FILTER BAR -->
<div class="md:sticky md:top-2 z-10"> 
  <div class="bg-white/95 backdrop-blur-sm border rounded-lg p-2 md:p-3">
    <div class="grid grid-cols-2 md:grid-cols-12 gap-2 md:gap-3 items-end">
      <div class="col-span-2 md:col-span-3">
        <label class="text-xs text-gray-600">Kelas</label>
        <select x-model="filters.class_id" @change="reload()" class="w-full rounded border-gray-300">
          @foreach($classes as $c)
            <option value="{{ $c->id }}" @selected($loop->first)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-span-1 md:col-span-2">
        <label class="text-xs text-gray-600">Bulan</label>
        <input type="month" x-model="filters.month" @change="reload()" class="w-full rounded border-gray-300">
      </div>

      <div class="col-span-1 md:col-span-2">
        <label class="text-xs text-gray-600">Jam Masuk (acuan)</label>
        <input type="time" x-model="filters.start_time" @change="reload()" class="w-full rounded border-gray-300">
      </div>

      <div class="col-span-1 md:col-span-2">
        <label class="text-xs text-gray-600">Grace (menit)</label>
        <input type="number" min="0" x-model.number="filters.grace" @change="reload()" class="w-full rounded border-gray-300">
      </div>

      <div class="col-span-2 md:col-span-2">
        <label class="text-xs text-gray-600">Cari Siswa</label>
        <input type="text" x-model.debounce.400ms="filters.q" @input="reload()" placeholder="Ketik nama..."
               class="w-full rounded border-gray-300">
      </div>

      <!-- Tombol aksi -->
      <div class="col-span-2 md:col-span-1 md:justify-self-end">
        <button
          type="button"
          @click="openDetail()"
          :disabled="!selectedId"
          class="w-full md:w-auto inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm"
          :class="selectedId
                    ? 'border-gray-300 text-gray-700 hover:bg-gray-50'
                    : 'opacity-50 cursor-not-allowed border-gray-200 text-gray-400'">
          <span>Lihat harian</span>
        </button>
      </div>
    </div>
  </div>
</div>

    {{-- LEGENDA --}}
    <div class="mt-2 md:mt-3 flex flex-wrap items-center gap-2 text-xs">
      <span class="badge b-green">Hadir</span>
      <span class="badge b-yellow">Izin (I)</span>
      <span class="badge b-blue">Sakit (S)</span>
      <span class="badge b-red">Terlambat</span>
      <span class="badge b-gray">Tidak ada data (hari kerja)</span>
      <span class="ml-4 text-gray-500" x-text="monthLabel"></span>
      <span class="ml-2 text-gray-500">• Jam masuk: <span x-text="meta.start_time"></span> (grace <span x-text="meta.grace"></span>m)</span>
    </div>

    {{-- TABEL RINGKASAN --}}
    <div class="bg-white border rounded-lg overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr class="text-xs text-gray-600">
            <th class="px-3 py-2 text-left font-semibold">Siswa</th>
            <th class="px-3 py-2 text-center font-semibold">Hadir</th>
            <th class="px-3 py-2 text-center font-semibold">Terlambat</th>
            <th class="px-3 py-2 text-center font-semibold">Izin</th>
            <th class="px-3 py-2 text-center font-semibold">Sakit</th>
            <th class="px-3 py-2 text-center font-semibold">Tanpa Data</th>
            <th class="px-3 py-2 text-right font-semibold">Pilih</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <template x-for="row in rows" :key="row.student.id">
            <tr
              @click="select(row.student.id)"
              :class="selectedId === row.student.id ? 'tr-select cursor-pointer' : 'cursor-pointer hover:bg-gray-50'">
              <td class="px-3 py-2">
                <div class="font-medium" x-text="row.student.name"></div>
                <div class="text-xs text-gray-500" x-text="row.student.nis ? ('NIS: ' + row.student.nis) : ''"></div>
              </td>
              <td class="px-3 py-2 text-center text-sm text-green-700" x-text="row.summary.present"></td>
              <td class="px-3 py-2 text-center text-sm text-red-700"    x-text="row.summary.late"></td>
              <td class="px-3 py-2 text-center text-sm text-yellow-700" x-text="row.summary.izin"></td>
              <td class="px-3 py-2 text-center text-sm text-blue-700"   x-text="row.summary.sakit"></td>
              <td class="px-3 py-2 text-center text-sm text-gray-600"   x-text="row.summary.nodata"></td>
              <td class="px-3 py-2 text-right">
                <span class="text-xs" x-text="selectedId === row.student.id ? 'Dipilih' : '—'"></span>
              </td>
            </tr>
          </template>

          <tr x-show="rows.length===0">
            <td colspan="7" class="px-3 py-4 text-center text-sm text-gray-500">Tidak ada data untuk filter ini.</td>
          </tr>
        </tbody>
      </table>
    </div>

    {{-- MODAL DETAIL HARIAN (DI DALAM x-data) --}}
    <div x-cloak x-show="modalOpen" x-transition.opacity
         @keydown.escape.window="modalOpen=false"
         class="fixed inset-0 z-40 flex items-center justify-center">
      <div class="absolute inset-0 bg-black/40" @click="modalOpen=false"></div>

      <div class="relative z-10 bg-white rounded-lg shadow-lg w-[95vw] max-w-3xl">
        <div class="px-4 py-3 border-b flex items-center justify-between">
          <div>
            <div class="font-semibold" x-text="selectedRow ? selectedRow.student.name : ''"></div>
            <div class="text-xs text-gray-500">
              <span x-text="selectedRow && selectedRow.student.nis ? ('NIS: ' + selectedRow.student.nis) : ''"></span>
              <span class="ml-2" x-text="monthLabel"></span>
            </div>
          </div>
          <button class="px-2 py-1.5 rounded border border-gray-300 hover:bg-gray-50 text-sm"
                  @click="modalOpen=false">Tutup</button>
        </div>

        <div class="p-4">
          <div class="text-xs text-gray-500 mb-2">Detail harian (tanggal • jam masuk • status • telat)</div>
          <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
              <thead class="bg-gray-50">
                <tr class="text-gray-700">
                  <th class="px-2 py-1 text-left">Tanggal</th>
                  <th class="px-2 py-1 text-center">Masuk</th>
                  <th class="px-2 py-1 text-center">Status</th>
                  <th class="px-2 py-1 text-center">Terlambat</th>
                </tr>
              </thead>
              <tbody>
                <template x-for="d in (selectedRow && selectedRow.details ? selectedRow.details : [])" :key="d.date">
                  <tr :class="d.holiday ? 'hol' : ''">
                    <td class="px-2 py-1">
                      <span x-text="formatDate(d.date)"></span>
                      <span class="text-gray-400" x-text="d.holiday ? ' • Libur' : ''"></span>
                    </td>
                    <td class="px-2 py-1 text-center">
                      <span class="text-green-700" x-text="d.in ? d.in : '-'"></span>
                    </td>
                    <td class="px-2 py-1 text-center">
                      <template x-if="d.leave === 'izin'">
                        <span class="pill" :class="d.lv_status==='approved' ? 'bg-yellow-100 text-yellow-800' : ''">Izin</span>
                      </template>
                      <template x-if="d.leave === 'sakit'">
                        <span class="pill" :class="d.lv_status==='approved' ? 'bg-blue-100 text-blue-800' : ''">Sakit</span>
                      </template>
                      <template x-if="!d.leave && d.in">
                        <span class="pill bg-green-50 text-green-700">Hadir</span>
                      </template>
                      <template x-if="!d.leave && !d.in && !d.holiday">
                        <span class="pill bg-gray-50 text-gray-600">-</span>
                      </template>
                    </td>
                    <td class="px-2 py-1 text-center">
                      <template x-if="d.late">
                        <span class="pill bg-red-50 text-red-700">Terlambat</span>
                      </template>
                      <template x-if="!d.late">
                        <span class="pill text-gray-500">—</span>
                      </template>
                    </td>
                  </tr>
                </template>

                <tr x-show="!hasDetails()">
                  <td colspan="4" class="px-3 py-4 text-center text-sm text-gray-500">Tidak ada detail.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    {{-- /MODAL --}}
  </div>

  <script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('geoPage', () => ({
      filters: {
        class_id: '{{ $defaultClassId }}',
        month: '{{ $defaultMonth }}',
        start_time: '{{ $defaultStart }}',
        grace: {{ $defaultGrace }},
        q: '',
      },
      rows: [],
      monthLabel: '',
      meta: { start_time: '{{ $defaultStart }}', grace: {{ $defaultGrace }} },
      stuck: false,

      selectedId: null,
      modalOpen: false,

      get selectedRow(){
        if (!this.selectedId) return null;
        return this.rows.find(r => String(r.student.id) === String(this.selectedId)) || null;
      },
      hasDetails(){
        const r = this.selectedRow;
        return !!(r && Array.isArray(r.details) && r.details.length > 0);
      },

      init(){
      this.reload();
      // aktifkan efek bayangan saat lewat dari bar
      const onScroll = () => { this.stuck = window.scrollY > 10; };
      window.addEventListener('scroll', onScroll, { passive:true });
      // optional: bersihkan listener saat komponen dibuang
      this.$watch('modalOpen', () => {}); // hanya biar Alpine punya hook
      
    },

      select(id){ this.selectedId = id; },

      openDetail(){
        if (!this.selectedId) return;
        this.modalOpen = true;
      },

      async reload(){
        const params = new URLSearchParams(this.filters).toString();
        const res = await fetch(`{{ route('piket.geofence.data') }}?${params}`, {
          headers: {'X-Requested-With':'XMLHttpRequest'}
        });
        const js = await res.json().catch(()=>({}));
        this.rows = js.rows || [];
        this.monthLabel = js.monthLabel || '';
        this.meta.start_time = js.start_time || this.filters.start_time;
        this.meta.grace = (js.grace !== undefined ? js.grace : this.filters.grace);

        // reset pilihan jika tidak ada di data baru
        if (this.selectedId && !this.rows.some(r => String(r.student.id) === String(this.selectedId))) {
          this.selectedId = null;
        }
      },

      formatDate(s){
        const [y,m,d] = s.split('-').map(Number);
        const dt = new Date(y, m-1, d);
        const opts = { day:'2-digit', month:'short', weekday:'short' };
        return dt.toLocaleDateString('id-ID', opts);
      },
    }));
  });
  </script>
</x-app-layout>
