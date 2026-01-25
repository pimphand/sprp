@extends('layouts.app')

@section('header')
  <div class="flex items-center justify-between">
    <h1 class="text-lg font-semibold">Program Indonesia Pintar (PIP)</h1>
    <a href="{{ route('portal.pip.list') }}"
       class="inline-flex items-center gap-2 rounded bg-gray-700 px-3 py-2 text-white hover:bg-gray-800 text-sm">
      ← Kembali ke Daftar
    </a>
  </div>

  <p class="text-xs text-gray-500 mt-2">
    Menampilkan data untuk <strong>TA {{ $nomination->fiscal_year ?? '—' }}</strong>.
  </p>
@endsection

@section('content')
  @includeIf('layouts.partials.flash')

  @php
    // pastikan variabel tersedia
    $nomination   = $nomination ?? ($n ?? null);
    $requirements = collect($requirements ?? []);
    $totalReq     = $requirements->count();
    $doneApproved = $requirements->whereNotNull('checked_admin_at')->count();
    $progressPct  = $totalReq ? intval($doneApproved / $totalReq * 100) : 0;
    $setting      = $setting ?? null; // dikirim dari controller
  @endphp

  {{-- ================================================================= --}}
  {{-- BLOK PERSETUJUAN KETENTUAN + GATING KONTEN MENGGUNAKAN ALPINE.JS   --}}
  {{-- ================================================================= --}}
  <div x-data="{ termsAgreed: false }">
    {{-- Ketentuan Penggunaan Dana (ditulis admin di pengaturan) --}}
    @if($setting && filled($setting->usage_terms_text))
  @php
    /**
     * Render teks ketentuan menjadi <ul>/<li> dinamis.
     * - Setiap 2 spasi di depan baris = 1 level indent.
     * - Baris berakhiran ":" dianggap heading (h3 kecil).
     */
    $__termsRaw = rtrim($setting->usage_terms_text);

    $renderTerms = function (string $text): string {
        $lines = preg_split("/\r\n|\n|\r/", $text);
        $html  = '';
        $lvl   = 0;                  // level <ul> yang sedang dibuka
        $open  = false;              // apakah sedang di dalam <li>

        $openUL = function() use (&$html){ $html .= '<ul class="list-disc ms-6 space-y-1">'; };
        $closeUL= function() use (&$html){ $html .= '</ul>'; };

        foreach ($lines as $ln) {
            // skip baris kosong
            if (trim($ln) === '') { continue; }

            // hitung indent (tiap 2 spasi = 1 level)
            preg_match('/^( *)(.*)$/', $ln, $m);
            $spaces = strlen($m[1] ?? '');
            $body   = $m[2] ?? '';
            $isBulletPrefix = preg_match('/^[-*]\s+(.+)$/', $body, $mb);
            if ($isBulletPrefix) { $body = $mb[1]; } // buang "- " / "* "

            $newLvl = intdiv($spaces, 2);

            // heading (baris berakhiran ":")
            if (str_ends_with(trim($body), ':')) {
                // tutup semua <ul> yang terbuka sebelum heading
                while ($lvl > 0) { $closeUL(); $lvl--; }
                $title = e(rtrim($body, ':'));
                $html .= '<h3 class="font-semibold text-sm mt-2 mb-1">'.$title.'</h3>';
                continue;
            }

            // atur buka/tutup <ul> sesuai level baru
            while ($lvl < $newLvl) { $openUL(); $lvl++; }
            while ($lvl > $newLvl) { $closeUL(); $lvl--; }
            if ($lvl === 0 && !str_starts_with($html, '<ul')) { $openUL(); $lvl = 1; }

            $html .= '<li>'.e($body).'</li>';
        }
        // tutup sisa <ul>
        while ($lvl > 0) { $closeUL(); $lvl--; }

        return $html;
    };
  @endphp

  <div class="bg-yellow-50 border border-yellow-200 rounded shadow p-4 mb-6">
    <div x-data="{ open: true }">
      <div class="flex items-center justify-between mb-2">
        <h2 class="font-semibold text-base">Ketentuan Penggunaan Dana PIP</h2>
        <button @click="open = !open"
                class="text-sm text-yellow-800/80 hover:text-yellow-900 underline underline-offset-4">
          <span x-show="!open">Lihat Detail</span>
          <span x-show="open">Sembunyikan</span>
        </button>
      </div>

      {{-- Detail Ketentuan (toggle) --}}
      <div x-show="open" x-cloak x-collapse class="max-w-none mt-2 text-sm leading-6 text-gray-800">
        {!! $renderTerms($__termsRaw) !!}
      </div>
    </div>

    {{-- Checkbox Persetujuan --}}
    <div class="mt-4 border-t border-yellow-200 pt-3">
      <label class="flex items-center gap-3 cursor-pointer">
        <input type="checkbox" x-model="termsAgreed" class="rounded accent-yellow-600">
        <span class="text-sm text-gray-800">
          Saya telah membaca dan menyetujui syarat & ketentuan penggunaan dana PIP di atas.
        </span>
      </label>
    </div>
  </div>
@else
  {{-- Fallback jika admin belum mengisi ketentuan --}}
  <div x-init="termsAgreed = true" class="hidden"></div>
@endif

    {{-- Pesan pengingat bila belum menyetujui --}}
    <div x-show="!termsAgreed" x-cloak
         class="rounded border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3 text-center">
      Silakan baca dan setujui ketentuan penggunaan dana PIP untuk melihat detail informasi Anda.
    </div>

    {{-- ================================================================= --}}
    {{-- SELURUH KONTEN PIP DIBUNGKUS DAN BARU TAMPIL SAAT termsAgreed == true --}}
    {{-- ================================================================= --}}
    <template x-if="termsAgreed">
      <div x-cloak>
        @if (!empty($message) && !$nomination)
          <div class="rounded border border-yellow-200 bg-yellow-50 text-yellow-800 px-4 py-3">
            {{ $message }}
          </div>
        @elseif($nomination)
          @php
            $step        = (int) ($nomination->status_step ?? 0);
            $requirements = $nomination->requirements ?? collect();
            $totalReq     = $requirements->count();
            $doneApproved = $requirements->whereNotNull('checked_admin_at')->count();
            $progressPct  = $totalReq > 0 ? intval($doneApproved / $totalReq * 100) : 0;
            $hasPassbook  = filled($nomination->passbook_image_path ?? null);
            $hasSk        = filled($nomination->sk_pemberian_date ?? null);
          @endphp

          <div class="grid md:grid-cols-2 gap-4">
            {{-- Data nominasi --}}
            <div class="rounded bg-white shadow p-4">
              <h2 class="font-semibold mb-3">Data Nominasi</h2>
              <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Nama</dt>
                  <dd class="text-right">{{ $nomination->student_name ?? auth()->user()->student?->full_name }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">NISN</dt>
                  <dd class="text-right">{{ $nomination->nisn ?? auth()->user()->student?->nisn ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">PIP ID</dt>
                  <dd class="text-right">{{ $nomination->pip_id ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">No. Rekening</dt>
                  <dd class="text-right">{{ $nomination->bank_account_number ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Nominal</dt>
                  <dd class="text-right">{{ number_format((int) ($nomination->amount ?? 0), 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Batas Aktivasi</dt>
                  <dd class="text-right">{{ optional($nomination->activation_deadline)->format('d M Y') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Tahap Nominasi</dt>
                  <dd class="text-right">{{ $nomination->nomination_stage ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Tahun Anggaran</dt>
                  <dd class="text-right">{{ $nomination->fiscal_year ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                  <dt class="text-gray-500">Status</dt>
                  <dd class="text-right" data-portal-status-label>
                    {{ method_exists($nomination, 'statusLabel') ? $nomination->statusLabel() : ($nomination->status_step ?? '—') }}
                  </dd>
                </div>
              </dl>

              {{-- Riwayat status (toggle) --}}
              @php
                $skLabel = filled($nomination->sk_number)
                  ? "Terbit SK Pemberian dengan Tahap {$nomination->sk_number}"
                  : 'Terbit SK Pemberian';

                $history = collect([
                    ['label' => 'Form SIMPEL & Berkas terkumpul', 'date' => $nomination->formulir_simplel_submitted_at],
                    ['label' => 'Berkas dikirim ke Bank',          'date' => $nomination->school_sent_docs_to_bank_at],
                    ['label' => 'Aktivasi rekening di bank',       'date' => $nomination->bank_activation_at],
                    ['label' => $skLabel,                          'date' => $nomination->sk_pemberian_date],
                    ['label' => 'Mulai pencairan',                 'date' => $nomination->disbursement_start_date],
                ])
                ->map(fn($r) => ['label' => $r['label'], 'date' => filled($r['date']) ? \Carbon\Carbon::parse($r['date']) : null])
                ->filter(fn($r) => $r['date'] !== null)
                ->sortBy('date')
                ->values();
              @endphp

              <div x-data="{ open: false }" class="mt-2">
                <button type="button" @click="open = !open"
                  class="text-xs text-indigo-700 hover:text-indigo-900 inline-flex items-center gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                  <span>Riwayat status</span>
                </button>

                <div x-show="open" x-cloak class="mt-2 rounded border border-gray-200 bg-gray-50 p-3">
                  <div data-portal-history>
                    @if ($history->isEmpty())
                      <div class="text-xs text-gray-500">Belum ada riwayat yang tercatat.</div>
                    @else
                      <ol class="relative ms-3 border-s border-gray-200">
                        @foreach ($history as $item)
                          <li class="mb-3 ms-4">
                            <span class="absolute -start-1.5 mt-1 h-3 w-3 rounded-full bg-emerald-500"></span>
                            <div class="text-xs text-gray-500">{{ $item['date']->translatedFormat('d M Y') }}</div>
                            <div class="text-sm text-gray-800">{{ $item['label'] }}</div>
                          </li>
                        @endforeach
                      </ol>
                    @endif
                  </div>
                </div>
              </div>
            </div>

            {{-- Tindakan --}}
            <div class="rounded bg-white shadow p-4">
              <h2 class="font-semibold mb-3">Tindakan</h2>
              <div class="flex flex-wrap gap-2">
                @if (($simpelUrl ?? false) && $step < 2)
                  <a href="{{ $simpelUrl }}" class="px-3 py-2 rounded bg-emerald-600 text-white text-sm">
                    Unduh Formulir SIMPEL
                  </a>
                @endif

                @php $canUploadPassbook = (int)($nomination->status_step ?? 0) >= 3; @endphp

                <label for="passbook-input" @class([
                    'px-3 py-2 rounded text-white text-sm cursor-pointer',
                    $canUploadPassbook ? 'bg-gray-800 hover:bg-gray-900' : 'bg-gray-300 cursor-not-allowed',
                ])>
                  Upload/Perbarui Foto Buku Tabungan
                </label>

                <input id="passbook-input" type="file" name="passbook" class="hidden" accept="image/*"
                      @if (!$canUploadPassbook) disabled @endif form="passbook-form"
                      onchange="document.getElementById('passbook-form').submit()">

                <form id="passbook-form" method="post" enctype="multipart/form-data"
                      action="{{ route('portal.pip.upload_passbook') }}">
                  @csrf
                  <input type="hidden" name="nomination_id" value="{{ $nomination->id }}">
                </form>
              </div>

              @if (!empty($nomination->passbook_image_path))
                <div class="mt-4">
                  <div class="text-sm text-gray-500 mb-1">Pratinjau Buku Tabungan:</div>
                  <img src="{{ asset('storage/' . $nomination->passbook_image_path) }}" alt="Passbook"
                      class="rounded border max-h-64">
                </div>
              @endif
            </div>
          </div>

          @php
            $step        = (int) ($nomination->status_step ?? 0);
            $hasPassbook = filled($nomination->passbook_image_path ?? null);
            $hasSk       = filled($nomination->sk_pemberian_date ?? null);
          @endphp

          {{-- ============================ --}}
          {{-- Bagian Notifikasi            --}}
          {{-- ============================ --}}

          {{-- 1. Pengumuman Jadwal Aktivasi --}}
          @if ($nomination->activation_schedule_date && !$nomination->bank_activation_at)
            @php
              $scheduleDate  = \Carbon\Carbon::parse($nomination->activation_schedule_date)->translatedFormat('d F Y');
              $bankName      = $nomination->bank_distributor_name;
              $extraReq      = trim((string)($nomination->activation_extra_requirements ?? ''));

              if ($extraReq === '') {
                  $student = auth()->user()->student;
                  $level   = strtoupper($student?->enrollments()->latest('id')->first()?->studentClass?->level_name ?? '');
                  $isHigh  = str_contains($level, 'SMA') || str_contains($level, 'SMK') || str_contains($level, 'MA');
                  $extraReq = $isHigh
                      ? 'Bawa KK asli / ijazah asli jenjang sebelumnya. Jika sudah memiliki KTP, harap membawa KTP asli.'
                      : 'Datang bersama orang tua/wali, membawa berkas-berkas asli (KK, akta kelahiran/ijazah, dsb.).';
              }
            @endphp
            <div class="mt-4 rounded border border-sky-200 bg-sky-50 px-4 py-3 text-sky-800">
              <div class="font-semibold mb-1">Informasi Jadwal Aktivasi Bank</div>
              <p class="text-sm">Anda dijadwalkan untuk melakukan aktivasi rekening di bank sesuai detail berikut:</p>
              <ul class="list-disc ms-5 text-sm mt-2">
                <li>Tanggal Jadwal Aktivasi: <strong>{{ $scheduleDate }}</strong></li>
                <li>Nama Bank Penyalur: <strong>{{ $bankName ?: '—' }}</strong></li>
                <li>Persyaratan Tambahan yang harus dibawa:</li>
              </ul>
              <div class="text-sm mt-1 ml-5 p-2 bg-sky-100 rounded">{{ $extraReq }}</div>
            </div>
          @endif

          {{-- 2. Perintah Upload Buku Tabungan --}}
          @if ($nomination->bank_activation_at && !$hasPassbook)
            <div class="mt-4 rounded border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
              Status PIP Anda sudah <strong>Aktivasi di Bank</strong>.<br>
              Silakan <strong>unggah halaman informasi buku tabungan</strong> agar proses dapat dilanjutkan.
            </div>
          @endif

          {{-- 3. Menunggu SK --}}
          @if ($nomination->bank_activation_at && $hasPassbook && !$hasSk)
            <div class="mt-4 rounded border border-sky-200 bg-sky-50 px-4 py-3 text-sky-800">
              Berkas Anda lengkap. <strong>Menunggu SK Pemberian terbit dari Kementerian.</strong>
            </div>
          @endif

          {{-- 4. Siap Cair --}}
          @if ($step >= 5)
            <div class="mt-4 rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
              <div class="font-medium">Dana PIP Anda <strong>Siap Dicairkan</strong>.</div>
              @if($nomination->disbursement_start_date)
                <div>
                  Pencairan dapat dilakukan mulai tanggal
                  <strong>{{ \Carbon\Carbon::parse($nomination->disbursement_start_date)->translatedFormat('d F Y') }}</strong>.
                </div>
              @endif
              <div>Silakan lakukan pencairan melalui <strong>Bank terdekat</strong> atau <strong>ATM terdekat</strong>.</div>
            </div>

            @include('portal.finance._arrears_mini', [
              'unpaidBills'  => $unpaidBills ?? collect(),
              'totalArrears' => $totalArrears ?? 0,
            ])
          @endif

          @if ($step >= 5)
            {{-- Lapor & Riwayat Pencairan --}}
            <div class="mt-6 rounded bg-white shadow p-4" x-data='{ editingDisbursement: null }'>
              <h2 class="font-semibold text-base">Lapor & Riwayat Pencairan Dana</h2>
              <p class="text-sm text-gray-600 mt-1">
                Setelah Anda menarik dana PIP (melalui ATM atau bank), silakan laporkan dengan mengunggah buktinya di sini.
              </p>

              <div class="grid md:grid-cols-2 gap-6 mt-4 border-t pt-4">
                {{-- Form kiri --}}
                <div>
                  <div class="flex justify-between items-center mb-2">
                      <h3 class="font-medium" x-text="editingDisbursement ? 'Edit Laporan Ditolak' : 'Unggah Bukti Pencairan Baru'"></h3>
                      <button x-show="editingDisbursement"
                              @click="editingDisbursement = null; $nextTick(() => {document.getElementById('withdrawal_date').value = '';document.getElementById('amount').value = ''; document.getElementById('proof_image').value = '';})" class="text-xs text-blue-600 hover:underline">
                        + Lapor Baru
                      </button>
                  </div>

                  <form
                    x-bind:action="editingDisbursement ? `{{ url('/portal/pip/disbursement') }}/${editingDisbursement.id}` : '{{ route('portal.pip.disbursement.store') }}'"
                    method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
                    @csrf
                    <template x-if="editingDisbursement"><input type="hidden" name="_method" value="POST"></template>
                    <input type="hidden" name="pip_nomination_id" value="{{ $nomination->id }}">

                    <div>
                      <label for="withdrawal_date" class="block mb-1 font-medium">Tanggal Penarikan</label>
                      <input type="date" id="withdrawal_date" name="withdrawal_date" class="border p-2 rounded w-full" required
                         x-bind:value="editingDisbursement ? editingDisbursement.withdrawal_date : ''">
                    </div>
                    <div>
                      <label for="amount" class="block mb-1 font-medium">Nominal yang Ditarik</label>
                      <input type="number" id="amount" name="amount" class="border p-2 rounded w-full" placeholder="Contoh: 450000" required
                           x-bind:value="editingDisbursement ? editingDisbursement.amount : ''">
                    </div>
                    <div>
                      <label for="proof_image" class="block mb-1 font-medium">Upload Bukti Baru</label>
                      <input type="file" id="proof_image" name="proof_image"
                             class="border p-2 rounded w-full text-xs" accept="image/*" required>
                      <p class="text-xs text-gray-500 mt-1">Bisa berupa foto struk ATM atau screenshot mutasi rekening.</p>
                    </div>
                    <div>
                      <button type="submit"
                              class="w-full px-4 py-2 mt-2 rounded bg-emerald-600 text-white hover:bg-emerald-700 font-semibold"
                              x-text="editingDisbursement ? 'Simpan Perubahan' : 'Simpan Laporan'">
                      </button>
                    </div>
                  </form>
                </div>

                {{-- Riwayat kanan --}}
                <div>
                  <h3 class="font-medium mb-2">Riwayat yang Sudah Dilaporkan</h3>
                  @if($nomination->disbursements->isNotEmpty())
                    <div class="border rounded overflow-hidden">
                      <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                          <tr>
                            <th class="p-2 text-left font-semibold">Tanggal</th>
                            <th class="p-2 text-right font-semibold">Nominal</th>
                            <th class="p-2 text-left font-semibold">Status Bukti</th>
                          </tr>
                        </thead>
                        <tbody class="divide-y">
                          @foreach($nomination->disbursements as $disbursement)
                            <tr
                              @if($disbursement->rejection_reason)
                                x-on:click="editingDisbursement = {{ $disbursement->toJson() }}"
                                class="cursor-pointer hover:bg-amber-50"
                                :class="{ 'bg-amber-100 ring-2 ring-amber-400': editingDisbursement && editingDisbursement.id === {{ $disbursement->id }} }"
                              @endif
                            >
                              <td class="p-2 align-top">{{ \Carbon\Carbon::parse($disbursement->withdrawal_date)->format('d M Y') }}</td>
                              <td class="p-2 text-right align-top">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</td>

                              @if($disbursement->rejection_reason)
                                <td class="p-2 text-xs text-red-700">
                                  <span class="font-semibold">Ditolak oleh Admin. Klik untuk perbaiki.</span>
                                  <p class="mt-1">{{ $disbursement->rejection_reason }}</p>
                                </td>
                              @else
                                <td class="p-2 text-center align-top">
                                  <a href="{{ asset('storage/' . $disbursement->proof_image_path) }}" target="_blank"
                                     class="text-blue-600 underline">Lihat Bukti</a>
                                </td>
                              @endif
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @else
                    <div class="text-sm text-gray-500 border rounded p-4 text-center bg-gray-50">
                      Belum ada riwayat pencairan yang diunggah.
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @endif

          {{-- ============================================================ --}}
          {{-- Persyaratan Aktivasi (dibatasi: hanya tampil saat step < 2)  --}}
          {{-- ============================================================ --}}
          @if ($step < 2)
            <div class="mt-6 rounded bg-white shadow p-4">
              <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold">Persyaratan Aktivasi</h2>
                <div class="text-sm text-gray-600" data-portal-progress-text>
                  Selesai {{ $doneApproved }}/{{ $totalReq }} · Progres {{ $progressPct }}%
                </div>
              </div>
              <div class="w-full h-2 bg-gray-200 rounded">
                <div class="h-2 bg-emerald-500 rounded" style="width: {{ $progressPct }}%" data-portal-progress-bar></div>
              </div>

              @if ($totalReq === 0)
                <div class="text-sm text-gray-500 mt-4">Belum ada daftar persyaratan dari sekolah.</div>
              @else
                <div class="mt-3 divide-y">
                  @foreach ($requirements->sortBy('sort_order') as $req)
                    <div class="flex items-start gap-3 py-3">
                      <input type="checkbox" class="h-4 w-4 rounded border-gray-300"
                             disabled {{ $req->checked_admin_at ? 'checked' : '' }}>
                      <div class="grow">
                        <div>{{ $req->title }}</div>
                        <div class="text-xs text-gray-500">
                          {{ $req->is_required ? 'Wajib' : 'Opsional' }}
                          · {{ $req->checked_admin_at ? 'Disetujui admin' : 'Belum disetujui' }}
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          @endif
        @endif
      </div>
    </template>
  </div>

  @push('scripts')
<script>
(function () {
  const HAS_NOM = {{ isset($nomination) && $nomination ? 'true' : 'false' }};
  if (!HAS_NOM) return;

  const URL = @json(route('portal.pip.status.json', $nomination)); // ← pakai ID yang sedang dibuka
  const OPT = { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' };

  let timer = null, lastHash = null, same = 0;

  async function tick() {
    if (document.hidden) return;
    try {
      const r = await fetch(URL, OPT);
      if (!r.ok) return;
      const j = await r.json();
      if (!j?.ok) return;

      const h = [j.status_step, j.progress_pct,
        j.history?.formulir_simplel_submitted_at,
        j.history?.school_sent_docs_to_bank_at,
        j.history?.bank_activation_at,
        j.history?.sk_pemberian_date,
        j.history?.disbursement_start_date
      ].join('|');

      if (h !== lastHash) {
        lastHash = h; same = 0;

        const sl = document.querySelector('[data-portal-status-label]');
        if (sl && j.status_label) sl.textContent = j.status_label;

        const hw = document.querySelector('[data-portal-history]');
        if (hw && j.history) {
          const items = [];
          if (j.history.formulir_simplel_submitted_at) items.push(['Form SIMPEL & berkas', j.history.formulir_simplel_submitted_at]);
          if (j.history.school_sent_docs_to_bank_at)   items.push(['Berkas dikirim ke bank', j.history.school_sent_docs_to_bank_at]);
          if (j.history.bank_activation_at)            items.push(['Aktivasi di bank', j.history.bank_activation_at]);
          if (j.history.sk_pemberian_date) {
            const skLabel = j.history.sk_number ? `Terbit SK Pemberian dengan Tahap ${j.history.sk_number}` : 'Terbit SK Pemberian';
            items.push([skLabel, j.history.sk_pemberian_date]);
          }
          if (j.history.disbursement_start_date)       items.push(['Mulai bisa dicairkan', j.history.disbursement_start_date]);

          hw.innerHTML = items.length
            ? '<ol class="relative ms-3 border-s border-gray-200">' +
                items.map(([l, d]) => `<li class="mb-3 ms-4"><span class="absolute -start-1.5 mt-1 h-3 w-3 rounded-full bg-emerald-500"></span><div class="text-xs text-gray-500">${d}</div><div class="text-sm text-gray-800">${l}</div></li>`).join('') +
              '</ol>'
            : '<div class="text-xs text-gray-500">Belum ada riwayat yang tercatat.</div>';
        }

        const bar = document.querySelector('[data-portal-progress-bar]');
        if (bar) bar.style.width = (j.progress_pct || 0) + '%';
        const txt = document.querySelector('[data-portal-progress-text]');
        if (txt) txt.textContent = `Selesai ${j.done||0}/${j.total||0} · Progres ${j.progress_pct||0}%`;
      } else {
        same++; if (same >= 12) { clearInterval(timer); timer = null; }
      }
    } catch (e) { console.error('PIP status poll failed:', e); }
  }

  function start() { if (timer) return; timer = setInterval(tick, 10000); tick(); }
  document.addEventListener('visibilitychange', () => { if (!document.hidden) start(); });
  start();
})();
</script>
  @endpush
@endsection
