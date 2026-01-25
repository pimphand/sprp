<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Lihat Harian Geofencing
    </h2>
  </x-slot>

  <style>
    .badge { display:inline-flex; align-items:center; gap:6px; padding:2px 8px; border-radius:9999px; font-size:12px; border:1px solid transparent;}
    .b-green { background:#ecfdf5; color:#065f46; border-color:#a7f3d0; }
    .b-yellow{ background:#fffbeb; color:#92400e; border-color:#fde68a; }
    .b-blue  { background:#eff6ff; color:#1e40af; border-color:#bfdbfe; }
    .b-red   { background:#fee2e2; color:#991b1b; border-color:#fecaca; }
    .b-gray  { background:#f3f4f6; color:#374151; border-color:#e5e7eb; }
  </style>

  <div x-data="geoDaily()" x-init="init()" class="space-y-4">
    {{-- FILTER BAR --}}
    <div class="bg-white border rounded-lg p-3">
      <div class="grid grid-cols-2 md:grid-cols-12 gap-3 items-end">
        <div class="col-span-2 md:col-span-3">
          <label class="text-xs text-gray-600">Kelas</label>
          <select x-model="filters.class_id" @change="reload()" class="w-full rounded border-gray-300">
            @foreach($classes as $c)
              <option value="{{ $c->id }}" @selected($loop->first)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-span-1 md:col-span-2">
          <label class="text-xs text-gray-600">Tanggal</label>
          <input type="date" x-model="filters.date" @change="reload()" class="w-full rounded border-gray-300">
        </div>
        <div class="col-span-1 md:col-span-2">
          <label class="text-xs text-gray-600">Jam Masuk (acuan)</label>
          <input type="time" x-model="filters.start_time" @change="reload()" class="w-full rounded border-gray-300">
        </div>
        <div class="col-span-1 md:col-span-2">
          <label class="text-xs text-gray-600">Grace (menit)</label>
          <input type="number" min="0" x-model.number="filters.grace" @change="reload()" class="w-full rounded border-gray-300">
        </div>
        <div class="col-span-2 md:col-span-3">
          <label class="text-xs text-gray-600">Cari Siswa</label>
          <input type="text" x-model.debounce.400ms="filters.q" @input="reload()" placeholder="Ketik nama..." class="w-full rounded border-gray-300">
        </div>
      </div>
    </div>

    {{-- INFO BAR --}}
    <div class="flex flex-wrap items-center gap-2 text-xs">
      <span class="badge b-green">Hadir</span>
      <span class="badge b-red">Terlambat</span>
      <span class="badge b-yellow">Izin (I)</span>
      <span class="badge b-blue">Sakit (S)</span>
      <span class="badge b-gray">Tanpa data (hari kerja)</span>
      <template x-if="isHoliday">
        <span class="badge b-red">Hari Libur</span>
      </template>
      <span class="ml-4 text-gray-500">Acuan: <span x-text="meta.start_time"></span> (grace <span x-text="meta.grace"></span>m)</span>
      <span class="ml-2 text-gray-500">• Tgl: <span x-text="formatDate(meta.date)"></span></span>
      <span class="ml-2 text-gray-500">• Ringkas: H=<span x-text="counts.present"></span>, Telat=<span x-text="counts.late"></span>, I=<span x-text="counts.izin"></span>, S=<span x-text="counts.sakit"></span>, - =<span x-text="counts.nodata"></span></span>
    </div>

    {{-- TABLE --}}
    <div class="bg-white border rounded-lg overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr class="text-xs text-gray-600">
            <th class="px-3 py-2 text-left font-semibold">Siswa</th>
            <th class="px-3 py-2 text-center font-semibold">Masuk</th>
            <th class="px-3 py-2 text-center font-semibold">Status</th>
            <th class="px-3 py-2 text-center font-semibold">Terlambat</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <template x-for="row in rows" :key="row.student.id">
            <tr>
              <td class="px-3 py-2">
                <div class="font-medium" x-text="row.student.name"></div>
                <div class="text-xs text-gray-500" x-text="row.student.nis ? ('NIS: ' + row.student.nis) : ''"></div>
              </td>
              <td class="px-3 py-2 text-center">
                <span class="text-green-700" x-text="row.in ?? '-'"></span>
              </td>
              <td class="px-3 py-2 text-center">
                <template x-if="row.leave==='izin'">
                  <span class="badge b-yellow" x-text="row.lv_status==='approved' ? 'Izin • disetujui' : 'Izin • pending'"></span>
                </template>
                <template x-if="row.leave==='sakit'">
                  <span class="badge b-blue" x-text="row.lv_status==='approved' ? 'Sakit • disetujui' : 'Sakit • pending'"></span>
                </template>
                <template x-if="!row.leave && row.in">
                  <span class="badge b-green">Hadir</span>
                </template>
                <template x-if="!row.leave && !row.in && !isHoliday">
                  <span class="badge b-gray">-</span>
                </template>
              </td>
              <td class="px-3 py-2 text-center">
                <template x-if="row.late">
                  <span class="badge b-red">Terlambat</span>
                </template>
                <template x-if="!row.late">
                  <span class="text-gray-500">—</span>
                </template>
              </td>
            </tr>
          </template>

          <tr x-show="rows.length===0">
            <td colspan="4" class="px-3 py-4 text-center text-sm text-gray-500">
              Tidak ada data untuk filter ini.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('geoDaily', () => ({
      filters: {
        class_id: '{{ $defaultClassId }}',
        date: '{{ $defaultDate }}',
        start_time: '{{ $defaultStart }}',
        grace: {{ $defaultGrace }},
        q: '',
      },
      rows: [],
      isHoliday: false,
      counts: {present:0, late:0, izin:0, sakit:0, nodata:0},
      meta: { date:'{{ $defaultDate }}', start_time:'{{ $defaultStart }}', grace: {{ $defaultGrace }} },

      init(){ this.reload(); },
      async reload(){
        const params = new URLSearchParams(this.filters).toString();
        const res = await fetch(`{{ route('piket.geofence.daily.data') }}?${params}`, {
          headers:{'X-Requested-With':'XMLHttpRequest'}
        });
        const js = await res.json().catch(()=>({}));
        this.rows = js.rows || [];
        this.isHoliday = !!js.is_holiday;
        this.counts = js.counts || this.counts;
        this.meta.date = js.date || this.filters.date;
        this.meta.start_time = js.start_time || this.filters.start_time;
        this.meta.grace = js.grace ?? this.filters.grace;
      },

      formatDate(s){
        const [y,m,d] = s.split('-').map(Number);
        const dt = new Date(y, m-1, d);
        return dt.toLocaleDateString('id-ID', { weekday:'long', day:'2-digit', month:'long', year:'numeric' });
      },
    }));
  });
  </script>
</x-app-layout>
