<x-app-layout>
  {{-- ====== HEADER (muncul di title bar navbar) ====== --}}
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Input Kehadiran
    </h2>
  </x-slot>

  <div x-data="piketToday()" x-init="init()" class="space-y-4">

    {{-- FILTER BAR --}}
    <div class="bg-white border rounded-lg p-3 md:p-4">
      <div class="grid grid-cols-2 md:grid-cols-12 gap-2 md:gap-3 items-end">
        <div class="col-span-2 md:col-span-3">
          <label class="text-[11px] md:text-xs text-gray-600">Kelas</label>
          <select x-model="filters.class_id" @change="reload()"
                  class="w-full h-9 md:h-10 rounded border-gray-300 text-sm">
            <option value="">Semua</option>
            @foreach($classes as $c)
              <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-span-2 md:col-span-7">
          <label class="text-[11px] md:text-xs text-gray-600">Cari Siswa</label>
          <input type="text" x-model.debounce.400ms="filters.q" @input="reload()"
                 placeholder="Ketik nama..." class="w-full h-9 md:h-10 rounded border-gray-300 text-sm">
        </div>

        <div class="col-span-2 md:col-span-2 md:text-right text-[12px] text-gray-500">
          <div>
            Hari ini:
            <span class="font-medium">{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
            <template x-if="isHoliday">
              <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">
                Libur.
              </span>
            </template>
            <template x-if="!canEdit">
              <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">
                Akses input hari ini tidak tersedia.
              </span>
            </template>
          </div>

          {{-- Tombol Set Semua Hadir (desktop) --}}
          <div class="mt-2 hidden md:block">
            <button type="button"
              @click="setAllHadir()"
              :disabled="isHoliday || !canEdit || rows.length===0 || bulkLoading"
              class="inline-flex items-center gap-2 px-3 py-1.5 rounded border text-[12px] font-medium transition"
              :class="(isHoliday || !canEdit || rows.length===0 || bulkLoading)
                        ? 'opacity-50 cursor-not-allowed border-gray-200 text-gray-400 bg-gray-50'
                        : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50 bg-white'">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
              <span x-show="!bulkLoading">Set Semua Hadir</span>
              <span x-show="bulkLoading">Memproses...</span>
            </button>
          </div>
        </div>
      </div>

      {{-- Tombol Set Semua Hadir (mobile) --}}
      <div class="mt-2 md:hidden">
        <button type="button"
          @click="setAllHadir()"
          :disabled="isHoliday || !canEdit || rows.length===0 || bulkLoading"
          class="w-full inline-flex justify-center items-center gap-2 px-3 py-2 rounded border text-sm font-medium transition"
          :class="(isHoliday || !canEdit || rows.length===0 || bulkLoading)
                    ? 'opacity-50 cursor-not-allowed border-gray-200 text-gray-400 bg-gray-50'
                    : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50 bg-white'">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span x-show="!bulkLoading">Set Semua Hadir</span>
          <span x-show="bulkLoading">Memproses...</span>
        </button>
      </div>
    </div>

    {{-- ===================== MOBILE LIST ( < md ) ===================== --}}
    <div class="md:hidden space-y-2">
      <template x-for="row in rows" :key="row.student.id">
        <div class="bg-white border rounded-lg p-3">
          <div class="flex items-start justify-between gap-3">
            <div>
              <div class="font-medium leading-tight" x-text="row.student.name"></div>
              <div class="text-[11px] text-gray-500" x-text="row.student.class ?? ''"></div>
            </div>
          <div class="text-sm font-medium" x-text="row.effective"></div>
        </div>
        <template x-if="row.teacher">
          <div class="mt-1 text-[11px] text-gray-500">Jam 1: <span class="font-medium" x-text="teacherLabel(row.teacher)"></span></div>
        </template>

<div class="mt-3 flex flex-wrap gap-1.5">
  <button @click="set(row,'hadir')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='present' ? ' bg-green-100 border-green-300' : '')"
          :disabled="isHoliday || !canEdit">H</button>

  <button @click="set(row,'sakit')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='sakit' ? ' bg-blue-100 border-blue-300' : '')"
          :disabled="isHoliday || !canEdit">S</button>

  <button @click="set(row,'izin')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='izin' ? ' bg-yellow-100 border-yellow-300' : '')"
          :disabled="isHoliday || !canEdit">I</button>

  <button @click="set(row,'tk')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='tk' ? ' bg-red-100 border-red-300' : '')"
          :disabled="isHoliday || !canEdit">TK</button>

  <!-- Dispensasi -->
  <button @click="set(row,'dispensasi')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='dispensasi' ? ' bg-cyan-100 border-cyan-300' : '')"
          :disabled="isHoliday || !canEdit">D</button>

  <!-- Terlambat -->
  <button @click="set(row,'terlambat')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='terlambat' ? ' bg-purple-100 border-purple-300' : '')"
          :disabled="isHoliday || !canEdit">T</button>

  <button @click="set(row,'clear')" class="px-2 py-1 text-[11px]"
          :class="btnCls(isHoliday || !canEdit) + (row.manual===null ? ' bg-gray-100 border-gray-300' : '')"
          :disabled="isHoliday || !canEdit">Clear</button>
</div>
        </div>
      </template>
    </div>

    {{-- ===================== DESKTOP TABLE ( md+ ) ===================== --}}
    <div class="hidden md:block bg-white border rounded-lg overflow-hidden">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr class="text-xs text-gray-600">
            <th class="px-3 py-2 text-left font-semibold">Siswa</th>
            <th class="px-3 py-2 text-left font-semibold">Geofencing</th>
            <th class="px-3 py-2 text-left font-semibold">Input Manual</th>
            <th class="px-3 py-2 text-left font-semibold">Efektif</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <template x-for="row in rows" :key="row.student.id">
            <tr>
              <td class="px-3 py-2 text-sm">
                <div class="font-medium" x-text="row.student.name"></div>
                <div class="text-xs text-gray-500" x-text="row.student.class ?? ''"></div>
              </td>

              <td class="px-3 py-2 text-sm">
                <template x-if="row.geo && row.geo.present">
                  <span class="inline-flex items-center gap-2 text-green-700">
                    <span class="px-1.5 py-0.5 text-xs rounded bg-green-100 border border-green-200">Hadir</span>
                    <span class="text-xs" x-text="row.geo.time_in ? '(' + row.geo.time_in + ')' : ''"></span>
                  </span>
                </template>
                <template x-if="!row.geo || !row.geo.present">
                  <span class="text-xs text-gray-400">Belum ada data</span>
                </template>
                <template x-if="row.teacher">
                  <div class="mt-1 text-xs text-gray-500">Jam 1: <span class="font-medium" x-text="teacherLabel(row.teacher)"></span></div>
                </template>
              </td>

              <td class="px-3 py-2">
<div class="inline-flex gap-1">
  <button @click="set(row,'hadir')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='present' ? ' bg-green-100 border-green-300' : '')"
          :disabled="isHoliday || !canEdit">H</button>

  <button @click="set(row,'sakit')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='sakit' ? ' bg-blue-100 border-blue-300' : '')"
          :disabled="isHoliday || !canEdit">S</button>

  <button @click="set(row,'izin')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='izin' ? ' bg-yellow-100 border-yellow-300' : '')"
          :disabled="isHoliday || !canEdit">I</button>

  <button @click="set(row,'tk')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='tk' ? ' bg-red-100 border-red-300' : '')"
          :disabled="isHoliday || !canEdit">TK</button>

  <!-- Dispensasi -->
  <button @click="set(row,'dispensasi')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='dispensasi' ? ' bg-cyan-100 border-cyan-300' : '')"
          :disabled="isHoliday || !canEdit">D</button>

  <!-- Terlambat -->
  <button @click="set(row,'terlambat')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual==='terlambat' ? ' bg-purple-100 border-purple-300' : '')"
          :disabled="isHoliday || !canEdit">T</button>

  <button @click="set(row,'clear')" class="px-2 py-0.5 text-xs"
          :class="btnCls(isHoliday || !canEdit) + (row.manual===null ? ' bg-gray-100 border-gray-300' : '')"
          :disabled="isHoliday || !canEdit">Clear</button>
</div>
              </td>

              <td class="px-3 py-2 text-sm font-medium" x-text="row.effective"></td>
            </tr>
          </template>
        </tbody>
      </table>
    </div>
  </div>

  <script>
  document.addEventListener('alpine:init', () => {
    Alpine.data('piketToday', () => ({
      filters: { class_id: '{{ $defaultClassId }}', q: '' },
      rows: [], isHoliday: false, canEdit: false, bulkLoading: false,

      btnCls(disabled){
        return `rounded border ${disabled ? 'opacity-50 pointer-events-none cursor-not-allowed border-gray-200' : 'border-gray-300 hover:bg-gray-50'}`;
      },

      teacherLabel(status){
        if (status === 'present') return 'H';
        if (status === 'sakit') return 'S';
        if (status === 'izin') return 'I';
        if (status === 'tk') return 'TK';
        return null;
      },

      effectiveFromRow(row){
        if (row.manual === 'present') return 'H';
        if (row.manual === 'sakit') return 'S';
        if (row.manual === 'izin') return 'I';
        if (row.manual === 'tk') return 'TK';
        if (row.manual === 'dispensasi') return 'D';
        if (row.manual === 'terlambat') return 'T';
        if (row.req_status === 'approved' && row.request) {
          return row.request === 'sakit' ? 'S' : 'I';
        }
        const fromTeacher = this.teacherLabel(row.teacher);
        if (fromTeacher) return fromTeacher;
        if (row.geo && row.geo.present) return 'H';
        return '-';
      },

      init(){ this.reload(); },

      async reload(){
        const params = new URLSearchParams(this.filters).toString();
        const res = await fetch(`{{ route('piket.today.data') }}?${params}`, {
          headers: {'X-Requested-With':'XMLHttpRequest', 'Accept':'application/json'}
        });
        const js = await res.json().catch(()=>({}));
        this.rows = js.rows ?? [];
        this.isHoliday = !!js.is_holiday;
        this.canEdit   = !!js.can_edit;
      },

      async set(row, status){
        if (this.isHoliday) { alert('Hari ini libur.'); return; }
        if (!this.canEdit)  { alert('Akses input hari ini tidak tersedia.'); return; }

        const body = new FormData();
        body.append('student_id', row.student.id);
        body.append('status', status);
        body.append('_token', '{{ csrf_token() }}');

        const res = await fetch(`{{ route('piket.today.update') }}`, {
          method:'POST',
          headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},
          body
        });
        const js = await res.json().catch(()=>({}));

if (res.ok && js.ok) {
  if (status === 'clear') {
    row.manual = null;
  } else if (status === 'hadir') {
    row.manual = 'present';
  } else {
    row.manual = status; // termasuk 'dispensasi'
  }

  row.effective = this.effectiveFromRow(row);
        } else {
          alert(js.msg ?? 'Gagal menyimpan.');
        }
      },

      async setAllHadir(){
        if (this.isHoliday) { alert('Hari ini libur.'); return; }
        if (!this.canEdit)  { alert('Akses input hari ini tidak tersedia.'); return; }
        if (this.rows.length === 0) { alert('Tidak ada data siswa.'); return; }

        const skipApproved = confirm('Lewati siswa dengan izin/sakit disetujui?');
        const ids = this.rows.map(r => r?.student?.id).filter(Boolean);

        if (!confirm(`Tandai HADIR untuk ${ids.length} siswa?`)) return;

        this.bulkLoading = true;
        try {
          const body = new FormData();
          body.append('_token', '{{ csrf_token() }}');
          body.append('skip_approved', skipApproved ? '1' : '0');
          ids.forEach(id => body.append('student_ids[]', id));

          const res = await fetch(`{{ route('piket.today.bulk') }}`, {
            method: 'POST',
            headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'},
            body
          });
          const js = await res.json().catch(()=>({}));

          if (res.ok && js.ok) {
            const updatedSet = new Set(js.updated_ids || []);
            this.rows.forEach(r => {
              if (updatedSet.has(r.student.id)) {
                r.manual = 'present';
                r.effective = this.effectiveFromRow(r);
              }
            });
            alert(`Berhasil tandai Hadir: ${js.updated_count} siswa.`);
          } else {
            alert(js.msg ?? 'Gagal memproses.');
          }
        } finally { this.bulkLoading = false; }
      },
    }));
  });
  </script>
</x-app-layout>
