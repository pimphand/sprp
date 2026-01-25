@extends('layouts.app')

@section('header')
  <h1 class="text-lg font-semibold">Program Indonesia Pintar (PIP)</h1>
@endsection

@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  @php
    $stageLabels = [ 0 => 'Terdaftar', 1 => 'Form & Berkas', 2 => 'Kirim ke Bank', 3 => 'Aktivasi', 4 => 'Menunggu SK', 5 => 'Siap Dicairkan', 6 => 'Selesai' ];
    if (!isset($recap)) {
      $by = [];
      foreach ($list as $row) { $by[$row->status_step] = ($by[$row->status_step] ?? 0) + 1;
      }
      $recap = ['by_stage' => $by, 'total' => $list->total()];
    }
  @endphp

  <div x-data="pipIndex()" data-candelete='@json($canDeleteMap ?? [])' data-haspassbook='@json($hasPassbookMap ?? [])'>

    {{-- REKAP --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3 mb-4">
      @foreach($stageLabels as $k => $label)
        <div class="rounded-lg border bg-white p-3">
          <div class="text-xs text-gray-500">{{ $label }}</div>
          <div class="mt-1 text-2xl font-semibold">{{ $recap['by_stage'][$k] ?? 0 }}</div>
        </div>
      @endforeach
      <div class="rounded-lg border bg-gray-900 text-white p-3">
        <div class="text-xs opacity-80">Total</div>
        <div class="mt-1 text-2xl font-semibold">{{ $recap['total'] ?? 0 }}</div>
      </div>
    </div>

    {{-- ================================================================= --}}
    {{-- PERUBAHAN 1: TOOLBAR HANYA BERISI FILTER DAN TOMBOL PENGATURAN/IMPOR --}}
    {{-- ================================================================= --}}
    <div class="sticky top-0 z-20 bg-gray-100/95 backdrop-blur supports-backdrop-blur:border-b border-gray-200">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 py-3">

        {{-- BAR FILTER: kiri = Fiscal Year + Form GET (search, status, stage) --}}
        <div class="flex flex-wrap items-end gap-3">
      
           {{-- 1) Tahun Anggaran (POST ke session), diletakkan PALING DEPAN --}}
          @include('admin.pip._fiscal_filter')

          {{-- 2) Form GET untuk filter lain --}}
          <form method="get" class="flex flex-wrap items-center gap-2">
            <div class="flex-1 min-w-[220px]">
              <label class="block text-xs font-semibold text-gray-600 mb-1">Cari NISN/Nama…</label>
          
                 <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Ketik untuk mencari"
                    class="border p-2 rounded w-full sm:w-60 text-sm">
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
 
                           <select name="status" class="border p-2 rounded w-auto text-sm" onchange="this.form.submit()">
                <option value="">— Semua Status —</option>
                @foreach($stageLabels as $k=>$v)
                  <option value="{{ $k }}" @selected(request('status') === (string)$k)>{{ $v }}</option>
                
                @endforeach
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-600 mb-1">Tahap</label>
              <select name="stage" class="border p-2 rounded w-auto text-sm" onchange="this.form.submit()">
                <option value="">— Semua Tahap —</option>
  
                               @foreach(($stageOptions['nom'] ?? []) as $v)
                  <option value="nom:{{ $v }}" @selected(request('stage') === "nom:$v")>
                    Nominasi {{ $v }}
                  </option>
                @endforeach
                @foreach(($stageOptions['pmb'] ?? []) as $v)
                  <option value="pmb:{{ $v }}" @selected(request('stage') === "pmb:$v")>
                    Pemberian {{ $v }}
                  </option>
                @endforeach
              </select>
  
                     </div>
          </form>
        </div>

        {{-- TOMBOL PENGATURAN & IMPOR (kanan) --}}
        @if(Auth::user()->hasRole('admin_sekolah'))
        <div class="flex flex-wrap gap-2">
          
          <a href="{{ route('admin.pip.nominations.import') }}" class="px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 text-sm">
            Impor Nominasi
    
             </a>
          @if (Route::has('admin.pip.requirement-schemas.index'))
            <a href="{{ route('admin.pip.requirement-schemas.index') }}" class="px-3 py-2 rounded bg-amber-600 text-white hover:bg-amber-700 text-sm">
              Pengaturan Nominasi
            </a>
          @endif
          <a href="{{ route('admin.pip.pemberian.import') }}" class="px-3 py-2 rounded bg-sky-600 text-white hover:bg-sky-700 text-sm">
    
                Impor SK Pemberian
          </a>
        </div>
        @endif

      </div>
    </div>

    {{-- ================================================================= --}}
    {{-- PERUBAHAN 2: MEMBUAT ACTION BAR BARU DI ATAS TABEL --}}
    {{-- ================================================================= --}}
    <div class="my-4 flex flex-wrap gap-2">
      @if(Auth::user()->hasAnyRole(['admin_sekolah', 'tas']))
        <button type="button" class="px-3 py-2 text-sm rounded bg-indigo-600 text-white disabled:opacity-50" :disabled="!isMassActionAllowed(1)" @click="openMass('set_send_date')">
          Set Tgl Kirim
        </button>
        <button type="button" class="px-3 py-2 text-sm rounded bg-cyan-600 text-white disabled:opacity-50" :disabled="!isMassActionAllowed(2)" @click="openMass('set_activation_schedule')">
          Buat Jadwal
        </button>
        <button type="button" class="px-3 py-2 text-sm rounded bg-indigo-600 text-white disabled:opacity-50" :disabled="!isMassActionAllowed(2)" @click="openMass('set_activate_date')">
          Konfirmasi Aktivasi
        </button>
      @endif

      @if(Auth::user()->hasRole('admin_sekolah'))
        <button type="button" class="px-3 py-2 text-sm rounded bg-indigo-600 text-white disabled:opacity-50" :disabled="!isSkActionAllowed()" @click="openMass('set_sk_date')">
          Set SK & Pencairan
        </button>
        <button type="button" class="px-3 py-2 text-sm rounded bg-emerald-600 text-white disabled:opacity-50" :disabled="!isMassActionAllowed(5)" @click="openMass('set_admin_disbursement')">
          Set Sudah Dicairkan (Belum Lapor)
        </button>
      @endif
 
       <button type="button" class="px-3 py-2 text-sm rounded text-white" :class="selectedId ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-gray-300 cursor-not-allowed'" :disabled="!selectedId" @click="gotoDetail()">
        Detail
      </button>
      
      @if(Auth::user()->hasRole('admin_sekolah'))
        <button type="button" class="px-3 py-2 text-sm rounded text-white" :class="allowDelete ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-300 cursor-not-allowed'" :disabled="!allowDelete" @click="submitDelete()">
          Hapus
        </button>
      @endif
    </div>

    <form x-ref="delForm" method="POST" class="hidden">@csrf @method('DELETE')</form>


    {{-- TABEL (desktop/tablet) --}}
    <div class="relative max-h-[65vh] overflow-auto bg-white rounded shadow hidden sm:block">
      <table class="w-full text-sm table-fixed">
        <thead class="sticky top-0 z-20 bg-gray-50 text-left">
          {{-- Baris Header Utama --}}
          <tr>
   
                   <th rowspan="2" class="w-12 px-3 py-2"><input type="checkbox" @change="toggleSelectAll($event.target.checked)" :checked="allSelected && listNotEmpty"></th>
            <th rowspan="2" class="w-14 px-3 py-2">No</th>
            <th rowspan="2" class="w-32 px-3 py-2">NISN</th>
            {{-- ▼▼ PERUBAHAN LEBAR KOLOM NAMA ▼▼ --}}
            <th rowspan="2" class="w-72 px-3 py-2">Nama</th>
            
            {{-- ================================================================= --}}
        
             {{-- PERUBAHAN 1: Menambahkan Kolom "Kelas" --}}
            {{-- ================================================================= --}}
            <th rowspan="2" class="w-32 px-3 py-2">Kelas</th>
            {{-- ================================================================= --}}

            <th rowspan="2" class="w-32 px-3 py-2">Rekening</th>
            <th rowspan="2" class="w-28 px-3 py-2 text-right">Nominal</th>
            <th  colspan="2" class="px-3 py-2 text-center">Tahap</th>
            <th rowspan="2" class="w-28 px-3 py-2">Th.
            Anggaran</th>
            <th rowspan="2" class="w-40 px-3 py-2">Status</th>
          </tr>
          {{-- Baris Sub-Header --}}
          <tr>
            {{-- ▼▼ PERUBAHAN LEBAR SUB-KOLOM TAHAP ▼▼ --}}
            <th class="w-28 px-3 py-2 bg-gray-100 text-center">Nominasi</th>
            <th class="w-28 px-3 py-2 bg-gray-100 text-center">Pemberian</th>
          </tr>
       
         </thead>
        <tbody>
          @php $no = ($list->currentPage()-1)*$list->perPage()+1;
 @endphp
          @forelse($list as $n)
            <tr class="border-t cursor-pointer transition"
                :class="{ 'bg-amber-100 ring-1 ring-amber-300': selectedId === {{ $n->id }}, 'bg-indigo-50': rowSelected({{ $n->id }}) && selectedId !== {{ $n->id }}, 'hover:bg-gray-50': selectedId !== {{ $n->id }} }"
                data-id="{{ $n->id }}" data-stage="{{ (int)$n->status_step }}" @click="selectRow({{ $n->id }})">
        
             
              <td class="px-3 py-2"><input type="checkbox" :checked="rowSelected({{ $n->id }})" @click.stop @change="toggleCheck({{ $n->id }})"></td>
              <td class="px-3 py-2">{{ $no++ }}</td>
              <td class="px-3 py-2">{{ $n->nisn }}</td>
              <td class="px-3 py-2 truncate" title="{{ $n->student_name }}">{{ $n->student_name }}</td>

            
               {{-- ================================================================= --}}
              {{-- PERUBAHAN 2: Menampilkan data kelas --}}
              {{-- ================================================================= --}}
              <td class="px-3 py-2 truncate">{{ $n->class_name ?? '—' }}</td>
              {{-- ================================================================= --}}

              <td class="px-3 py-2">{{ $n->bank_account_number }}</td>
              <td class="px-3 py-2 text-right">{{ number_format((int)$n->amount,0,',','.') }}</td>
              <td class="px-3 py-2 text-center">{{ $n->nomination_stage ?? '—' }}</td>
              <td class="px-3 py-2 text-center">{{ $n->sk_number ?? '—' }}</td>
              <td class="px-3 py-2">{{ $n->fiscal_year ?? '—' }}</td>
              <td class="px-3 py-2">
                <div>{{ $stageLabels[(int)$n->status_step] ?? 'Tidak Diketahui' }}</div>
                @if($n->status_step == 2 && !empty($n->activation_schedule_date))
                  <div class="text-xs text-emerald-600 font-medium mt-1">(Jadwal Dibuat)</div>
                @endif
                @if($n->bank_activation_at && empty($n->passbook_image_path))
                  <div class="text-xs text-amber-600 font-medium mt-1">Aktivasi (Belum Lapor)</div>
                @endif
                @if($n->admin_disbursement_date && ($n->disbursements_count ?? 0) === 0)
                  <div class="text-xs text-rose-700 font-medium mt-1">Sudah Dicairkan (Belum Lapor - {{ $n->admin_disbursement_date->format('d M Y') }})</div>
                @endif
              </td>
            </tr>
          @empty
            {{-- Colspan sekarang 13 --}}
            <tr><td colspan="13" class="px-3 py-6 text-center text-gray-500">Belum ada data.</td></tr>
   
               @endforelse
        </tbody>
      </table>
    </div>

    {{-- LIST KARTU (mobile) --}}
    {{-- Tampilan ini seharusnya sudah benar (vertikal) dan tidak tumpang tindih --}}
    <div class="sm:hidden space-y-2 mt-2">
      @php $no = ($list->currentPage()-1)*$list->perPage()+1;
 @endphp
      @forelse($list as $n)
        <div class="rounded border bg-white p-3"
             :class="{'ring-1 ring-amber-300 bg-amber-50': selectedId === {{ $n->id }}}"
             data-id="{{ $n->id }}" data-stage="{{ (int)$n->status_step }}"
             @click="selectRow({{ $n->id }})">
          <div class="flex items-start justify-between gap-2">
            <div  class="text-xs text-gray-500">#{{ $no++ }}</div>
            <input type="checkbox" class="shrink-0" :checked="rowSelected({{ $n->id }})" @click.stop @change="toggleCheck({{ $n->id }})">
          </div>
          <div class="mt-1">
            <div class="font-medium">{{ $n->student_name }}</div>
            
            {{-- ================================================================= --}}
            {{-- PERUBAHAN  4: Menambahkan Kelas di tampilan mobile --}}
            {{-- ================================================================= --}}
            <div class="text-xs text-gray-600">Kelas: <span class="font-medium">{{ $n->class_name ?? '—' }}</span></div>
            {{-- ================================================================= --}}

            <div class="text-xs text-gray-600">NISN: {{ $n->nisn }}</div>
            <div class="text-xs text-gray-600">Rek: {{ $n->bank_account_number ?: '—' }}</div>
            <div class="text-xs text-gray-600">Tahap Nominasi: <span class="font-medium">{{ $n->nomination_stage ?? '—' }}</span></div>
            <div class="text-xs text-gray-600">Tahap Pemberian: <span class="font-medium">{{ $n->sk_number ?? '—' }}</span></div>
            <div class="text-xs text-gray-600">Thn.
 Anggaran: <span class="font-medium">{{ $n->fiscal_year ?? '—' }}</span></div>
            <div class="text-xs mt-1">
              <span class="inline-block rounded px-2 py-0.5 bg-gray-100">{{ $stageLabels[(int)$n->status_step] ?? 'Tidak Diketahui' }}</span>
              @if($n->status_step == 2 && !empty($n->activation_schedule_date))
                <span class="inline-block rounded px-2 py-0.5 bg-emerald-100 text-emerald-700 ml-1">Jadwal Dibuat</span>
              @endif
              @if($n->bank_activation_at && empty($n->passbook_image_path))
                <span class="inline-block rounded px-2 py-0.5 bg-amber-100 text-amber-700 ml-1">Aktivasi (Belum Lapor)</span>
              @endif
              @if($n->admin_disbursement_date && ($n->disbursements_count ?? 0) === 0)
                <span class="inline-block rounded px-2 py-0.5 bg-rose-100 text-rose-700 ml-1">Sudah Dicairkan (Belum Lapor - {{ $n->admin_disbursement_date->format('d M Y') }})</span>
              @endif
            </div>
          </div>
        </div>
      @empty
        <div class="rounded border bg-white p-6 text-center text-gray-500">Belum ada data.</div>
      @endforelse
    </div>

    <div class="mt-3">{{ $list->links() }}</div>

    {{-- MODAL AKSI MASSAL --}}
    <div x-show="mass.open" x-cloak class="fixed inset-0  z-50 flex items-center justify-center bg-black/40"
         @keydown.escape.window="mass.open = false">
      <div class="bg-white rounded shadow w-[95%] max-w-lg p-4" @click.outside="mass.open = false">
        <h3 class="font-semibold text-lg mb-3" x-text="mass.title"></h3>

        <form method="POST" action="{{ route('admin.pip.nominations.bulk') }}">
          @csrf
          <input type="hidden" name="mode" :value="mass.mode">
          <template x-for="id in selectedIds" :key="id">
         
            <input type="hidden" name="ids[]" :value="id">
          </template>

          <template x-if="['set_send_date','set_activate_date'].includes(mass.mode)">
            <div>
              <label class="block text-sm mb-1">Tanggal</label>
              <input type="date" name="date" class="border p-2 rounded w-full" required>
            </div>
          </template>

 
                   <template x-if="mass.mode === 'set_activation_schedule'">
            <div class="space-y-3">
              <div>
                <label class="block text-sm mb-1">Tanggal Jadwal Aktivasi</label>
                <input type="date" name="date" class="border p-2 rounded w-full" required>
              </div>
   
                         <div>
                <label class="block text-sm mb-1">Nama Bank Penyalur</label>
                <input type="text" name="bank_distributor_name" class="border p-2 rounded w-full" placeholder="mis. BNI KCP Limbangan">
              </div>
              <div>
                <label class="block text-sm mb-1">Persyaratan Tambahan</label>
                <textarea name="activation_extra_requirements" rows="3" class="border p-2 rounded w-full" placeholder="Tulis persyaratan yang harus dibawa saat aktivasi"></textarea>
              </div>
       
             </div>
          </template>

          <template x-if="mass.mode === 'set_sk_date'">
            <div class="space-y-3">
              <div>
                <label class="block text-sm mb-1">Tanggal SK Pemberian</label>
                <input type="date" name="date" class="border p-2 rounded w-full" required>
 
                           </div>
              <div>
                <label class="block text-sm mb-1">Tahap SK Pemberian</label>
                <input type="text" name="sk_number" class="border p-2 rounded w-full" placeholder="Tahap SK Pemberian">
              </div>
             
               <div>
                <label class="block text-sm mb-1">Tanggal Mulai Bisa Dicairkan</label>
                <input type="date" name="disbursement_date" class="border p-2 rounded w-full" required>
              </div>
            </div>
          </template>

          <template x-if="mass.mode === 'set_admin_disbursement'">
            <div class="space-y-3">
              <div>
                <label class="block text-sm mb-1">Tanggal Pencairan (Admin)</label>
                <input type="date" name="date" class="border p-2 rounded w-full" required>
              </div>
            </div>
          </template>

          <div class="mt-4 flex justify-end gap-2">
    
                 <button type="button" class="px-3 py-2 rounded bg-gray-200" @click="mass.open=false">Batal</button>
            <button class="px-3 py-2 rounded bg-indigo-600 text-white">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('pipIndex', () => ({
    selectedId: null,
    canDelete: {},
    hasPassbook: {},
    selectedIds: [],
    mass: { open:false, mode:null, title:'' },

  
     init() {
      try { this.canDelete = JSON.parse(this.$el.getAttribute('data-candelete') || '{}');
 } catch(e){ this.canDelete = {}; }
      try { this.hasPassbook = JSON.parse(this.$el.getAttribute('data-haspassbook') || '{}');
 } catch(e){ this.hasPassbook = {}; }

      // ---- Auto submit untuk search tanpa Enter (debounce 400ms)
      const form = this.$root.querySelector('form[method="get"]');
      const search = form?.querySelector('input[name="search"]');
      if (search && form) {
        let t = null;
        search.addEventListener('input', () => {
          clearTimeout(t);
          t = setTimeout(() => {
            // reset ke halaman 1 saat cari
            if (!form.querySelector('input[name="page"]')) {
              const p = document.createElement('input');
              p.type = 'hidden'; p.name = 'page'; p.value = '1';
  
                           form.appendChild(p);
            } else {
              form.querySelector('input[name="page"]').value = '1';
            }
            form.submit();
          }, 400);
        });
      }
    },

    rowSelected(id){ return this.selectedIds.includes(id);
 },
    selectRow(id){ this.selectedId = (this.selectedId === id ? null : id);
 },
    toggleCheck(id){
      if (this.rowSelected(id)) this.selectedIds = this.selectedIds.filter(x => x !== id);
      else this.selectedIds.push(id);
    },
    get listNotEmpty(){ return this.$root.querySelectorAll('tbody tr[data-id], .sm\\:hidden [data-id]').length > 0;
 },
    get allSelected(){
      const rows = Array.from(this.$root.querySelectorAll('tbody tr[data-id]'));
      return rows.length > 0 && rows.every(tr => this.selectedIds.includes(Number(tr.dataset.id)));
    },
    toggleSelectAll(force){
      const rows = Array.from(this.$root.querySelectorAll('tbody tr[data-id]'));
      if (force === undefined) force = !this.allSelected;
      this.selectedIds = force ? rows.map(tr => Number(tr.dataset.id)) : [];
    },

    get allowDelete(){ return !!(this.selectedId && this.canDelete[String(this.selectedId)] === true);
 },

    // === PENTING: sertakan query string saat buka detail ===
    gotoDetail(){
      if (!this.selectedId) return;
      const base = @json(url('/admin/pip/nominations'));
      const qs = window.location.search || '';
      window.location = `${base}/${this.selectedId}${qs}`;
    },

    // === PENTING: sertakan query string saat hapus & redirect tetap pakai query ===
    submitDelete(){
      if (!this.allowDelete) return;
      if (confirm('Yakin ingin menghapus data ini? Tindakan tidak bisa dibatalkan.')) {
        const f = this.$refs.delForm;
        const qs = window.location.search || '';
        // kirim query juga sebagai hidden inputs agar controller bisa redirect dengan query yang sama
        const params = new URLSearchParams(qs);
        params.forEach((val, key) => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = key;
          input.value = val;
          f.appendChild(input);
        });
        f.action = @json(url('/admin/pip/nominations')) + '/' + this.selectedId + qs;
        f.submit();
      }
    },

    isMassActionAllowed(requiredStage){
      if (this.selectedIds.length === 0) return false;
      const selectedRows = this.selectedIds
        .map(id => this.$root.querySelector(`tr[data-id='${id}']`) || this.$root.querySelector(`.sm\\:hidden [data-id='${id}']`))
        .filter(el => el);
      return selectedRows.every(row => Number(row.dataset.stage) === requiredStage);
    },

    isSkActionAllowed(){
      if (this.selectedIds.length === 0) return false;
      const allInStage3 = this.selectedIds
        .map(id => this.$root.querySelector(`tr[data-id='${id}']`) || this.$root.querySelector(`.sm\\:hidden [data-id='${id}']`))
        .filter(el => el)
        .every(row => Number(row.dataset.stage) === 3);
      return allInStage3;
    },

    openMass(mode){
      const titles = {
        set_send_date: 'Set Tanggal Kirim Berkas ke Bank (Massal)',
        set_activation_schedule: 'Buat Jadwal Aktivasi Bank (Massal)',
        set_activate_date: 'Konfirmasi Tanggal Aktivasi Aktual (Massal)',
        set_sk_date: 'Set SK & Tanggal Pencairan (Massal)',
        set_admin_disbursement: 'Set Sudah Dicairkan (Belum Lapor) (Massal)',
      };
      this.mass.mode = mode;
      this.mass.title = titles[mode] || 'Aksi Massal';
      this.mass.open = true;
    },
  }));
});
</script>
@endpush
