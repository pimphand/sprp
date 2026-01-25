@extends('layouts.app')

@section('header')
@php
  $backQs = session('pip.index.qs', []);
@endphp
  <div class="flex items-center justify-between">
    <h1 class="text-lg font-semibold">Detail PIP Nominasi</h1>&nbsp;
    <a href="{{ route('admin.pip.nominations.index', request()->query()) }}"
       class="inline-flex items-center gap-2 rounded bg-gray-700 px-2 py-2 text-white hover:bg-gray-800">
      ← Kembali
    </a>
    
  </div>

  @push('styles')
  <style>
    .pip-field[disabled]{ background:#f3f4f6; color:#6b7280; border-color:#e5e7eb; cursor:not-allowed; }
    .pip-field:not([disabled]){ background:#fff; border-color:#10b981; box-shadow:0 0 0 3px rgba(16,185,129,.15); }
    .pip-field:disabled::placeholder{ color:#9ca3af; }
  </style>
  @endpush
@endsection

@section('content')
  @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

  @php
    // Kunci field kotak merah mulai status Kirim ke Bank (>=2)
    $lockTop = (int) $n->status_step >= 2;
  @endphp

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    {{-- Kartu Data Nominasi --}}
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Data Nominasi</h2>
      <dl class="text-sm space-y-2">
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Nama</dt><dd class="text-right">{{ $n->student_name }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Siswa</dt><dd class="text-right">{{ $n->student?->full_name ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">NISN</dt><dd class="text-right">{{ $n->nisn ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">PIP ID</dt><dd class="text-right">{{ $n->pip_id ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Rekening</dt><dd class="text-right">{{ $n->bank_account_number ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Nominal</dt><dd class="text-right">Rp {{ number_format((int)$n->amount,0,',','.') }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Batas Aktivasi</dt><dd class="text-right">{{ $n->activation_deadline?->format('d M Y') ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahap Nominasi</dt><dd class="text-right">{{ $n->nomination_stage ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-gray-500">Tahun Anggaran</dt><dd class="text-right">{{ $n->fiscal_year ?? '—' }}</dd></div>
        <div class="flex justify-between gap-4">
          <dt class="text-gray-500">Status</dt>
          <dd class="text-right" data-status-label>{{ $n->statusLabel() }}</dd>
        </div>
      </dl>

      <form method="post" action="{{ route('admin.pip.nominations.rematch',$n) }}" class="mt-3">
        @csrf
        <button class="px-3 py-2 rounded bg-gray-700 text-white">Cocokkan Ulang (berdasar NISN)</button>
      </form>
    </div>

    {{-- Bukti Buku Tabungan (upload siswa) --}}
    <div class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Bukti Aktivasi / Buku Tabungan</h2>
      @if($n->passbook_image_path)
        <img src="{{ Storage::disk('public')->url($n->passbook_image_path) }}"
             class="max-h-64 rounded border" alt="Buku Tabungan">
        <div class="mt-2">
          <a class="text-blue-600 underline"
             href="{{ Storage::disk('public')->url($n->passbook_image_path) }}" target="_blank">Lihat ukuran penuh</a>
        </div>
      @else
        <div class="text-gray-500 text-sm">Belum ada unggahan dari siswa.</div>
      @endif
    </div>
  </div>

  {{-- Persyaratan Aktivasi --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <div class="flex items-center justify-between mb-3">
      <h2 class="font-semibold">Persyaratan Aktivasi</h2>
      <div class="text-sm text-gray-600">
        Admin terselesaikan {{ $doneAdmin }}/{{ $totalReq }},
      </div>
    </div>

    @if($n->requirements->isEmpty())
      <div class="text-sm text-gray-500">Belum ada daftar persyaratan (isi di menu <b>Pengaturan Persyaratan</b>).</div>
    @else
      <div class="divide-y">
        @foreach($n->requirements->sortBy('sort_order') as $req)
          <form method="post" action="{{ route('admin.pip.requirements.admin.toggle', $req->id) }}" class="flex items-start gap-3 py-3">
            @csrf
            <input type="hidden" name="checked" value="{{ $req->checked_admin_at ? '0':'1' }}">
            <button type="submit" class="mt-0.5">
              <input type="checkbox" {{ $req->checked_admin_at ? 'checked':'' }} class="h-4 w-4 pointer-events-none">
            </button>
            <div class="grow">
              <div class="font-medium">{{ $req->title }}</div>
              <div class="text-xs text-gray-500">
                Wajib: {{ $req->is_required ? 'Ya':'Tidak' }} ·
                Siswa: {{ $req->checked_student_at ? 'Sudah':'Belum' }}
                @if($req->checked_student_at)
                  ({{ optional($req->checked_student_at)->format('d M Y H:i') }})
                @endif
              </div>
            </div>
          </form>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Form Update Admin (AUTOSAVE) --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Ubah Info / Status</h2>

    @if(!$canEdit)
      <div class="p-3 mb-2 bg-yellow-50 text-yellow-700 rounded">Di luar TA aktif → hanya lihat.</div>
    @endif

    <form id="pip-nomination-form" method="POST" action="{{ route('admin.pip.nominations.update', $n->id) }}" enctype="multipart/form-data" data-canedit="{{ $canEdit ? 1 : 0 }}" data-isadmin="{{ Auth::user()->hasRole('admin_sekolah') ? 1 : 0 }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @csrf
      @method('PUT')

      {{-- === KOTAK MERAH (dikunci jika status >= 2) === --}}
      <div>
        <label class="block text-sm mb-1">Nomor Rekening</label>
        <input name="bank_account_number" value="{{ old('bank_account_number',$n->bank_account_number) }}"
               class="pip-field border p-2 rounded w-full" @disabled(!$canEdit || $lockTop)>
      </div>

      <div>
        <label class="block text-sm mb-1">Nominal</label>
        <input type="number" name="amount" value="{{ old('amount',$n->amount) }}"
               class="pip-field border p-2 rounded w-full" @disabled(!$canEdit || $lockTop)>
      </div>

      <div>
        <label class="block text-sm mb-1">Batas Aktivasi</label>
        <input type="date" name="activation_deadline"
               value="{{ old('activation_deadline', optional($n->activation_deadline)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(!$canEdit || $lockTop)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tahap Nominasi</label>
        <input type="number" name="nomination_stage" value="{{ old('nomination_stage',$n->nomination_stage) }}"
               class="pip-field border p-2 rounded w-full" @disabled(!$canEdit || $lockTop)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tahun Anggaran</label>
        <input type="text" name="fiscal_year" value="{{ old('fiscal_year',$n->fiscal_year) }}"
               class="pip-field border p-2 rounded w-full" placeholder="mis. 2025 atau 2025/2026" @disabled(!$canEdit || $lockTop)>
      </div>

      <div>
        <label class="block text-sm mb-1">Status</label>
        <select name="status_step" class="pip-field border p-2 rounded w-full" @disabled(true) disabled>
          @foreach([0=>'Terdaftar',1=>'Form & Berkas',2=>'Kirim ke Bank',3=>'Aktivasi',4=>'Menunggu SK',5=>'Siap Dicairkan',6=>'Selesai'] as $k=>$v)
            <option value="{{ $k }}" @selected((int)old('status_step',$n->status_step)===$k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>

      {{-- === Rantai proses (dikontrol dari halaman index/bulk) === --}}
      <div>
        <label class="block text-sm mb-1">Tgl Form/Berkas Terkumpul</label>
        <input type="date" name="formulir_simplel_submitted_at"
               value="{{ old('formulir_simplel_submitted_at', optional($n->formulir_simplel_submitted_at)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" disabled>
      </div>

      <div>
        <label class="block text-sm mb-1">Tgl Kirim Berkas ke Bank</label>
        <input type="date" name="school_sent_docs_to_bank_at"
               value="{{ old('school_sent_docs_to_bank_at', optional($n->school_sent_docs_to_bank_at)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      @php
        $valSchedule = filled($n->activation_schedule_date)
          ? \Carbon\Carbon::parse($n->activation_schedule_date)->toDateString()
          : null;
      @endphp
      <div>
        <label class="block text-sm mb-1">Tgl Jadwal Aktivasi</label>
        <input type="date" name="activation_schedule_date"
               value="{{ old('activation_schedule_date', $valSchedule) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      <div>
        <label class="block text-sm mb-1">Nama Bank Penyalur</label>
        <input type="text" name="bank_distributor_name"
               value="{{ old('bank_distributor_name', $n->bank_distributor_name) }}"
               class="pip-field border p-2 rounded w-full"
               placeholder="mis. BNI KCP Limbangan" @disabled(true)>
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm mb-1">Persyaratan Tambahan</label>
        <textarea name="activation_extra_requirements" rows="2"
                  class="pip-field border p-2 rounded w-full" @disabled(true)>{{ old('activation_extra_requirements', $n->activation_extra_requirements) }}</textarea>
      </div>

      <div>
        <label class="block text-sm mb-1">Tgl Aktivasi di Bank (Aktual)</label>
        <input type="date" name="bank_activation_at"
               value="{{ old('bank_activation_at', optional($n->bank_activation_at)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tgl SK Pemberian</label>
        <input type="date" name="sk_pemberian_date"
               value="{{ old('sk_pemberian_date', optional($n->sk_pemberian_date)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tahap SK Pemberian</label>
        <input type="text" name="sk_number"
               value="{{ old('sk_number',$n->sk_number) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tgl Mulai Bisa Dicairkan</label>
        <input type="date" name="disbursement_start_date"
               value="{{ old('disbursement_start_date', optional($n->disbursement_start_date)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      <div>
        <label class="block text-sm mb-1">Tanggal Pencairan (Admin)</label>
        <input type="date" name="admin_disbursement_date"
               value="{{ old('admin_disbursement_date', optional($n->admin_disbursement_date)->toDateString()) }}"
               class="pip-field border p-2 rounded w-full" @disabled(true)>
      </div>

      {{-- Upload halaman info buku tabungan oleh admin — DIHAPUS SESUAI PERMINTAAN --}}
      {{-- (tidak ada input file di sini) --}}

      <div class="md:col-span-2">
        <label class="block text-sm mb-1">Catatan</label>
        <textarea name="notes" rows="3" class="border p-2 rounded w-full" @disabled(!$canEdit)>{{ old('notes',$n->notes) }}</textarea>
      </div>
    </form>
  </div>

  {{-- RIWAYAT PENCAIRAN --}}
  <div class="mt-6 bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Riwayat Pencairan Dana (Dilaporkan Siswa)</h2>
    @if($n->disbursements->isEmpty())
      <div class="text-sm text-gray-500 border rounded p-4 text-center bg-gray-50">
        Belum ada riwayat pencairan yang dilaporkan oleh siswa.
      </div>
    @else
      <div class="border rounded overflow-hidden">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="p-2 text-left font-semibold">No</th>
              <th class="p-2 text-left font-semibold">Tanggal Penarikan</th>
              <th class="p-2 text-right font-semibold">Nominal</th>
              <th class="p-2 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @foreach($n->disbursements as $disbursement)
              <tr>
                <td class="p-2">{{ $loop->iteration }}</td>
                <td class="p-2">{{ \Carbon\Carbon::parse($disbursement->withdrawal_date)->format('d M Y') }}</td>
                <td class="p-2 text-right">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</td>
                <td class="p-2 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('admin.pip.disbursements.download', $disbursement) }}" title="Download Bukti" class="text-blue-600 hover:text-blue-800">
                      Download
                    </a>
                    <span class="text-gray-300">|</span>
                    <form action="{{ route('admin.pip.disbursements.reject', $disbursement) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak bukti ini dan meminta siswa upload ulang?')">
                      @csrf
                      <button type="submit" class="text-red-600 hover:text-red-800" title="Tolak Bukti">Tolak</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  @push('scripts')
<script>
(function () {
  const form   = document.querySelector('#pip-nomination-form');
  const action = form?.getAttribute('action');
  if (!form || !action) return;

  // Field referensi
  const el = {
    status:      document.querySelector('dl [data-status-label]') || null,
    reqChecks:   Array.from(document.querySelectorAll('form[action*="requirements"] input[type="checkbox"]')),
    // Tanggal / proses
    tForm:       form.querySelector('[name="formulir_simplel_submitted_at"]'),
    tBankSend:   form.querySelector('[name="school_sent_docs_to_bank_at"]'),
    tActivate:   form.querySelector('[name="bank_activation_at"]'),
    tSk:         form.querySelector('[name="sk_pemberian_date"]'),
    tCair:       form.querySelector('[name="disbursement_start_date"]'),
    tAdminDisb:  form.querySelector('[name="admin_disbursement_date"]'),
    skNumber:    form.querySelector('[name="sk_number"]'),
    statusSel:   form.querySelector('[name="status_step"]'),
    // Informasi jadwal
    tSchedule:   form.querySelector('[name="activation_schedule_date"]'),
    bankName:    form.querySelector('[name="bank_distributor_name"]'),
    extraReq:    form.querySelector('[name="activation_extra_requirements"]'),
    // KOTAK MERAH (untuk dikunci mulai step 2)
    bankNo:      form.querySelector('[name="bank_account_number"]'),
    amount:      form.querySelector('[name="amount"]'),
    deadline:    form.querySelector('[name="activation_deadline"]'),
    stageNom:    form.querySelector('[name="nomination_stage"]'),
    fiscal:      form.querySelector('[name="fiscal_year"]'),
    // Lainnya
    allFields:   form.querySelectorAll('.pip-field'),
    passbookPreview: document.querySelector('img[alt="Buku Tabungan"]'),
  };

  const toast = makeToast();
  let debounceTimer;
  const debounce = (fn, w=500)=>{ clearTimeout(debounceTimer); debounceTimer=setTimeout(fn,w); };

  function disableAllFields() {
    el.allFields.forEach(field => field.disabled = true);
  }

  function adminProgress100() {
    if (!el.reqChecks.length) return false;
    return el.reqChecks.every(ch => ch.checked);
  }

  function ensureFormDateWhen100() {
    if (adminProgress100()) {
      if (el.tForm && !el.tForm.value) {
        const today = new Date();
        const y = today.getFullYear(), m = String(today.getMonth()+1).padStart(2,'0'), d = String(today.getDate()).padStart(2,'0');
        el.tForm.value = `${y}-${m}-${d}`;
        autosave('auto_form_date_100');
      }
    }
  }
  const canEdit = form.getAttribute('data-canedit') === '1';
  const isAdmin = form.getAttribute('data-isadmin') === '1';

  function updateEnabledState(passbookPresent) {
    if (el.tForm) el.tForm.disabled = true;

    const currentStatus = parseInt(el.statusSel?.value || '0', 10);

    // Kunci seluruh field bila Selesai
   if (currentStatus === 6) {
      document.querySelectorAll('.pip-field').forEach(i => i.disabled = true);
      return;
    }

    // Kunci 5 field kotak merah mulai step 2
    const lockTop = (currentStatus >= 2) || !canEdit;
    [el.bankNo, el.amount, el.deadline, el.stageNom, el.fiscal].forEach(i => { if (i) i.disabled = lockTop; });

    // Field proses ini dikunci di halaman detail
    if (el.tBankSend) el.tBankSend.disabled = true;
    if (el.tSchedule) el.tSchedule.disabled = true;
    if (el.bankName)  el.bankName.disabled  = true;
    if (el.extraReq)  el.extraReq.disabled  = true;
    if (el.tActivate) el.tActivate.disabled = true;

    // SK & Cair tetap terkunci di UI detail (dikelola mass action)
    if (el.tSk)       el.tSk.disabled      = true;
    if (el.skNumber)  el.skNumber.disabled = true;
    if (el.tCair)     el.tCair.disabled    = true;
    if (el.tAdminDisb) {
      const allowAdminDisb = canEdit && isAdmin && currentStatus >= 5;
      el.tAdminDisb.disabled = !allowAdminDisb;
    }
  }

  async function autosave(trigger) {
    const fd = new FormData(form);
    const autoStep = computeAutoStep();
    const manual   = el.statusSel ? parseInt(el.statusSel.value || 0,10) : 0;
    fd.set('status_step', Math.max(autoStep, manual));

    try {
      const res  = await fetch(action, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}, body:fd });
      const json = await res.json();

      if (json?.ok) {
        if (el.statusSel) el.statusSel.value = json.status_step;
        const ddStatus = document.querySelector('dd[data-status-label]');
        if (ddStatus && json.status_label) ddStatus.textContent = json.status_label;

        if (json.history) {
          if (el.tForm)     el.tForm.value     = json.history.formulir_simplel_submitted_at || el.tForm.value;
          if (el.tBankSend) el.tBankSend.value = json.history.school_sent_docs_to_bank_at   || el.tBankSend.value;
          if (el.tActivate) el.tActivate.value = json.history.bank_activation_at            || el.tActivate.value;
          if (el.tSk)       el.tSk.value       = json.history.sk_pemberian_date            || el.tSk.value;
          if (el.skNumber)  el.skNumber.value  = json.history.sk_number                    ?? el.skNumber.value;
          if (el.tCair)     el.tCair.value     = json.history.disbursement_start_date      || el.tCair.value;
          if (el.tAdminDisb) el.tAdminDisb.value = json.history.admin_disbursement_date    || el.tAdminDisb.value;
        }

        updateEnabledState(json.passbook_present);
        toast.show('Tersimpan otomatis' + (trigger ? ` (${trigger})` : ''));
      } else {
        toast.show('Gagal menyimpan otomatis', true);
      }
    } catch(e) {
      console.error(e);
      toast.show('Gagal menyimpan otomatis', true);
    }
  }

  function computeAutoStep() {
    let step = 0;
    if (el.tForm?.value)     step = Math.max(step, 1);
    if (el.tBankSend?.value) step = Math.max(step, 2);
    if (el.tActivate?.value) step = Math.max(step, 3);
    if (el.tSk?.value)       step = Math.max(step, 4);
    if (el.tCair?.value)     step = Math.max(step, 5);
    if (el.tAdminDisb?.value) step = Math.max(step, 6);
    return step;
  }

  form.querySelectorAll('input, textarea, select').forEach(i => {
    if (i.type === 'file') return;
    i.addEventListener('change', () => debounce(()=> autosave(i.name)));
    i.addEventListener('blur',   () => debounce(()=> autosave(i.name), 150));
    if (i.tagName === 'INPUT' || i.tagName === 'TEXTAREA') {
      i.addEventListener('input', () => debounce(()=> autosave(i.name)));
    }
  });

  el.reqChecks.forEach(ch => ch.addEventListener('change', () => {
    setTimeout(() => { ensureFormDateWhen100(); updateEnabledState(!!el.passbookPreview); }, 50);
  }));

  ensureFormDateWhen100();
  updateEnabledState(!!el.passbookPreview);

  function makeToast(){
    const box = document.createElement('div');
    box.style.cssText='position:fixed;right:16px;bottom:16px;z-index:9999;pointer-events:none;';
    document.body.appendChild(box);
    function show(msg, err=false){
      const d=document.createElement('div');
      d.textContent=msg;
      d.style.cssText='margin-top:8px;padding:10px 12px;border-radius:8px;color:#0a0a0a;'
        +(err?'background:#fde1e1;border:1px solid #f8b4b4;':'background:#e6ffed;border:1px solid #a7f3d0;');
      box.appendChild(d); setTimeout(()=>d.remove(),1600);
    }
    return {show};
  }
})();
</script>
  @endpush
@endsection
