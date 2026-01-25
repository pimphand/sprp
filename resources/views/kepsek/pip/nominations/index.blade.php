@extends('layouts.app')

@section('header')
  <h1 class="text-lg font-semibold">Program Indonesia Pintar (PIP)</h1>
@endsection

@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  @php $stageLabels = [0=>'Terdaftar',1=>'Form & Berkas',2=>'Kirim ke Bank',3=>'Aktivasi',4=>'Menunggu SK',5=>'Siap Dicairkan',6=>'Selesai']; @endphp

  <div x-data="kepsekPipIndex()">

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

    {{-- TOOLBAR (hanya filter) --}}
    <div class="sticky top-0 z-20 bg-gray-100/95 backdrop-blur supports-backdrop-blur:border-b border-gray-200">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 py-3">
        <div class="flex flex-wrap items-end gap-3">
          @include('kepsek.pip._fiscal_filter')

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
                  <option value="nom:{{ $v }}" @selected(request('stage') === "nom:$v")>Nominasi {{ $v }}</option>
                @endforeach
                @foreach(($stageOptions['pmb'] ?? []) as $v)
                  <option value="pmb:{{ $v }}" @selected(request('stage') === "pmb:$v")>Pemberian {{ $v }}</option>
                @endforeach
              </select>
            </div>
          </form>
        </div>

        {{-- Tidak ada tombol impor/aksi massal untuk Kepsek --}}
      </div>
    </div>

    {{-- ACTION BAR MINI: hanya tombol Detail --}}
    <div class="my-4">
      <button type="button"
              class="px-3 py-2 text-sm rounded text-white"
              :class="selectedId ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-gray-300 cursor-not-allowed'"
              :disabled="!selectedId" @click="gotoDetail()">
        Detail
      </button>
    </div>

    {{-- TABEL desktop --}}
    <div class="relative max-h-[65vh] overflow-auto bg-white rounded shadow hidden sm:block">
      <table class="w-full text-sm table-fixed">
        <thead class="sticky top-0 z-20 bg-gray-50 text-left">
          <tr>
            <th class="w-14 px-3 py-2">No</th>
            <th class="w-32 px-3 py-2">NISN</th>
            <th class="w-72 px-3 py-2">Nama</th>
            <th class="w-32 px-3 py-2">Kelas</th>
            <th class="w-32 px-3 py-2">Rekening</th>
            <th class="w-28 px-3 py-2 text-right">Nominal</th>
            <th class="w-28 px-3 py-2 text-center">Nominasi</th>
            <th class="w-28 px-3 py-2 text-center">Pemberian</th>
            <th class="w-28 px-3 py-2">Th. Anggaran</th>
            <th class="w-40 px-3 py-2">Status</th>
          </tr>
        </thead>
        <tbody>
          @php $no = ($list->currentPage()-1)*$list->perPage()+1; @endphp
          @forelse($list as $n)
            <tr class="border-t cursor-pointer transition hover:bg-gray-50"
                :class="{ 'bg-amber-100 ring-1 ring-amber-300': selectedId === {{ $n->id }} }"
                data-id="{{ $n->id }}" @click="selectRow({{ $n->id }})">
              <td class="px-3 py-2">{{ $no++ }}</td>
              <td class="px-3 py-2">{{ $n->nisn }}</td>
              <td class="px-3 py-2 truncate" title="{{ $n->student_name }}">{{ $n->student_name }}</td>
              <td class="px-3 py-2 truncate">{{ $n->class_name ?? '—' }}</td>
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
            <tr><td colspan="10" class="px-3 py-6 text-center text-gray-500">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Kartu mobile --}}
    <div class="sm:hidden space-y-2 mt-2">
      @php $no = ($list->currentPage()-1)*$list->perPage()+1; @endphp
      @forelse($list as $n)
        <div class="rounded border bg-white p-3"
             :class="{'ring-1 ring-amber-300 bg-amber-50': selectedId === {{ $n->id }}}"
             data-id="{{ $n->id }}" @click="selectRow({{ $n->id }})">
          <div class="text-xs text-gray-500">#{{ $no++ }}</div>
          <div class="mt-1">
            <div class="font-medium">{{ $n->student_name }}</div>
            <div class="text-xs text-gray-600">Kelas: <span class="font-medium">{{ $n->class_name ?? '—' }}</span></div>
            <div class="text-xs text-gray-600">NISN: {{ $n->nisn }}</div>
            <div class="text-xs text-gray-600">Rek: {{ $n->bank_account_number ?: '—' }}</div>
            <div class="text-xs text-gray-600">Tahap Nominasi: <span class="font-medium">{{ $n->nomination_stage ?? '—' }}</span></div>
            <div class="text-xs text-gray-600">Tahap Pemberian: <span class="font-medium">{{ $n->sk_number ?? '—' }}</span></div>
            <div class="text-xs text-gray-600">Th. Anggaran: <span class="font-medium">{{ $n->fiscal_year ?? '—' }}</span></div>
            <div class="text-xs mt-1">
              <span class="inline-block rounded px-2 py-0.5 bg-gray-100">{{ $stageLabels[(int)$n->status_step] ?? 'Tidak Diketahui' }}</span>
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
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('kepsekPipIndex', () => ({
    selectedId: null,
    selectRow(id){ this.selectedId = (this.selectedId === id ? null : id); },
    gotoDetail(){
      if (!this.selectedId) return;
      const base = @json(route('kepsek.pip.nominations.index'));
      const detailBase = base.replace(/\/nominations(\?.*)?$/,'/nominations');
      const qs = window.location.search || '';
      window.location = `${detailBase}/${this.selectedId}${qs}`;
    },
  }));
});
</script>
@endpush
