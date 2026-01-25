<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Pengajuan Izin & Sakit Siswa
    </h2>
  </x-slot>

  <style>
    .pill { padding:2px 6px; border-radius:6px; border:1px solid #e5e7eb; font-size:11px; }
    .row-selected { outline:2px solid #2563eb; outline-offset:-2px; background:#eff6ff; }
  </style>

  {{-- ▼ Prefix route otomatis --}}
  @php
      $routePrefix = request()->routeIs('walikelas.*')
          ? 'walikelas.attendance.leaves'
          : 'piket.leaves';
  @endphp

  <div x-data="leavesPage('{{ $routePrefix }}')" x-init="init()" class="space-y-4">

    <!-- FILTER BAR -->
    <div class="md:sticky md:top-2 z-10">
      <div class="bg-white/95 backdrop-blur-sm border rounded-lg p-3 md:p-4 space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-2 md:gap-3 items-end">

          {{-- Filter Kelas: hanya muncul jika bukan wali kelas --}}
          @unless(request()->routeIs('walikelas.*'))
          <div class="col-span-2 md:col-span-3">
            <label class="text-xs text-gray-600">Kelas</label>
            <select x-model="filters.class_name" @change="reload()" class="w-full rounded border-gray-300 text-sm">
              <option value="">Semua Kelas</option>
              @foreach($classNames as $name)
                <option value="{{ $name }}">{{ $name }}</option>
              @endforeach
            </select>
          </div>
          @endunless

          <div class="col-span-1 md:col-span-2">
            <label class="text-xs text-gray-600">Bulan</label>
            <input type="month" x-model="filters.month" @change="reload()" class="w-full rounded border-gray-300 text-sm">
          </div>

          <div class="col-span-1 md:col-span-2">
            <label class="text-xs text-gray-600">Status</label>
            <select x-model="filters.status" @change="reload()" class="w-full rounded border-gray-300 text-sm">
              <option value="all">Semua</option>
              <option value="pending">Pending</option>
              <option value="approved">Disetujui</option>
              <option value="rejected">Ditolak</option>
            </select>
          </div>

          <div class="col-span-2 md:col-span-3">
            <label class="text-xs text-gray-600">Cari Siswa</label>
            <input type="text" x-model.debounce.400ms="filters.q" @input="reload()"
                   placeholder="Ketik nama..." class="w-full rounded border-gray-300 text-sm">
          </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="mt-3 flex flex-wrap gap-2">
          <button type="button" @click="doApprove()" :disabled="!selected"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm"
            :class="selected ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-gray-100 text-gray-400 cursor-not-allowed'">
            Approve
          </button>
          <button type="button" @click="doReject()" :disabled="!selected"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm"
            :class="selected ? 'bg-rose-600 text-white hover:bg-rose-700' : 'bg-gray-100 text-gray-400 cursor-not-allowed'">
            Reject
          </button>
          <button type="button" @click="openFile()" :disabled="!selected || !selected.has_file"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm"
            :class="selected && selected.has_file ? 'bg-white hover:bg-gray-50 text-indigo-600' : 'bg-gray-100 text-gray-400 cursor-not-allowed'">
            Lihat Lampiran
          </button>
          <button type="button" @click="clearSel()" :disabled="!selected"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-md border text-sm"
            :class="selected ? 'bg-white hover:bg-gray-50' : 'bg-gray-100 text-gray-400 cursor-not-allowed'">
            Reset Pilihan
          </button>
        </div>
      </div>
    </div>

    <!-- TABEL DESKTOP -->
    <div class="hidden sm:block bg-white border rounded-lg overflow-x-auto shadow-sm">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr class="text-xs text-gray-600">
            <th class="px-3 py-2 text-left font-semibold">Siswa</th>
            <th class="px-3 py-2 text-left font-semibold">Kelas</th>
            <th class="px-3 py-2 text-center font-semibold">Jenis</th>
            <th class="px-3 py-2 text-center font-semibold">Tanggal</th>
            <th class="px-3 py-2 text-center font-semibold">Hari</th>
            <th class="px-3 py-2 text-center font-semibold">Status</th>
            <th class="px-3 py-2 text-center font-semibold">Lampiran</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <template x-for="row in rows" :key="row.id">
            <tr @click="selectRow(row)"
                :class="selected && selected.id===row.id ? 'row-selected' : 'hover:bg-gray-50 cursor-pointer'">
              <td class="px-3 py-2">
                <div class="font-medium" x-text="row.student.name"></div>
                <div class="text-xs text-gray-500" x-text="row.student.nis ? ('NIS: '+row.student.nis) : ''"></div>
              </td>
              <td class="px-3 py-2 text-sm" x-text="row.student.class ?? '-'"></td>
              <td class="px-3 py-2 text-center text-sm">
                <span class="pill"
                      :class="row.type==='izin' ? 'bg-yellow-50 text-yellow-700' : 'bg-blue-50 text-blue-700'"
                      x-text="row.type==='izin' ? 'Izin' : 'Sakit'"></span>
              </td>
              <td class="px-3 py-2 text-center text-sm" x-text="formatRange(row.date_from,row.date_to)"></td>
              <td class="px-3 py-2 text-center text-sm" x-text="row.days"></td>
              <td class="px-3 py-2 text-center text-sm">
                <span class="pill"
                      :class="row.status==='approved' ? 'bg-green-50 text-green-700'
                              : (row.status==='rejected' ? 'bg-rose-50 text-rose-700' : 'bg-gray-50 text-gray-600')"
                      x-text="row.status==='approved' ? 'Disetujui' : (row.status==='rejected' ? 'Ditolak' : 'Pending')"></span>
              </td>
              <td class="px-3 py-2 text-center text-sm">
                <template x-if="row.has_file"><span class="text-indigo-600">Ada</span></template>
                <template x-if="!row.has_file"><span class="text-gray-400">—</span></template>
              </td>
            </tr>
          </template>
          <tr x-show="rows.length===0">
            <td colspan="7" class="px-3 py-6 text-center text-sm text-gray-500">
              Tidak ada data untuk filter ini.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- TAMPILAN MOBILE -->
    <div class="sm:hidden grid grid-cols-1 gap-3">
      <template x-if="rows.length===0">
        <div class="text-center py-6 text-gray-500 bg-white border rounded-lg">
          Tidak ada data untuk filter ini.
        </div>
      </template>
      <template x-for="row in rows" :key="row.id">
        <div class="bg-white rounded-lg border p-3 shadow-sm"
             @click="selectRow(row)"
             :class="selected && selected.id===row.id ? 'ring-1 ring-blue-400 bg-blue-50' : 'hover:bg-gray-50'">
          <div class="font-semibold text-gray-800" x-text="row.student.name"></div>
          <div class="text-xs text-gray-500 mb-1" x-text="'NIS: '+(row.student.nis || '-')"></div>
          <div class="text-sm">
            <span class="inline-block mr-2 text-gray-600" x-text="row.student.class ?? '-'"></span>
            <span class="pill"
                  :class="row.type==='izin' ? 'bg-yellow-50 text-yellow-700' : 'bg-blue-50 text-blue-700'"
                  x-text="row.type==='izin' ? 'Izin' : 'Sakit'"></span>
          </div>
          <div class="text-xs text-gray-600 mt-1" x-text="'Tanggal: '+formatRange(row.date_from,row.date_to)"></div>
          <div class="text-xs text-gray-600">Hari: <span x-text="row.days"></span></div>
          <div class="mt-1 text-xs">
            <span class="pill"
                  :class="row.status==='approved' ? 'bg-green-50 text-green-700'
                          : (row.status==='rejected' ? 'bg-rose-50 text-rose-700' : 'bg-gray-50 text-gray-600')"
                  x-text="row.status==='approved' ? 'Disetujui' : (row.status==='rejected' ? 'Ditolak' : 'Pending')"></span>
            <template x-if="row.has_file">
              <span class="ml-2 text-indigo-600 font-medium">📎 Lampiran</span>
            </template>
          </div>
        </div>
      </template>
    </div>

  </div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('leavesPage', (routePrefix) => ({
    routePrefix,
    filters: { class_name: '', month: '{{ $defaultMonth ?? now()->format("Y-m") }}', status: 'all', q: '' },
    rows: [],
    selected: null,

    init() {
      this.reload();
    },

    mapPrefix(prefix) {
      if (prefix.startsWith('walikelas.attendance.leaves'))
        return '/walikelas/kehadiran/izin-sakit';
      if (prefix.startsWith('piket.leaves'))
        return '/piket/izin-sakit';
      return '/' + prefix.replaceAll('.', '/');
    },

    async reload() {
      try {
        this.selected = null;
        const params = new URLSearchParams(this.filters);

        const apiUrl = `${this.mapPrefix(this.routePrefix)}/data?${params.toString()}`;

        const res = await fetch(apiUrl, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });

        const js = await res.json();
        this.rows = js.rows ?? [];
      } catch (e) {
        console.error('Gagal memuat data leaves:', e);
        this.rows = [];
      }
    },

    selectRow(row) {
      this.selected = (this.selected && this.selected.id === row.id) ? null : row;
    },

    clearSel() { this.selected = null; },

    openFile() {
      if (!this.selected || !this.selected.has_file) return;
      window.open(`{{ url('walikelas/kehadiran/izin-sakit/file') }}/${this.selected.id}`, '_blank');
    },

    async doApprove() {
      if (!this.selected) return;
      await fetch(`{{ url('walikelas/kehadiran/izin-sakit') }}/${this.selected.id}/approve`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
      });
      this.reload();
    },

    async doReject() {
      if (!this.selected) return;
      await fetch(`{{ url('walikelas/kehadiran/izin-sakit') }}/${this.selected.id}/reject`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
      });
      this.reload();
    },

    formatDate(s) {
      if (!s) return '—';
      const [y, m, d] = (s + '').split('-').map(Number);
      const dt = new Date(y, (m || 1) - 1, d || 1);
      return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    },

    formatRange(a, b) {
      return this.formatDate(a) + ' — ' + this.formatDate(b);
    }
  }));
});
</script>
@endpush



</x-app-layout>
