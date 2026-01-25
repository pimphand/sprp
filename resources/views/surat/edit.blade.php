{{-- resources/views/surat/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Surat (Smart Editor)</h2>
    </x-slot>

@php
    $school = Auth::user()->school;
    $hasRightLogo = (bool)($school->logo_kanan ?? null);
    $defaultLogoMode = $hasRightLogo ? 'dual' : 'single_left';

    $meta    = $letter->layout_meta ?? [];
    $margins = $meta['margins'] ?? [];
    $hasPrincipalNip = !empty($school->principal_nip) && $school->principal_nip !== '-';

    // Ambil pages dari content_data kalau ada
    $pagesData = $letter->content_data['pages'] ?? [];

    if ($pagesData && count($pagesData) > 0) {
        // NORMALISASI: with_header -> showHeader, dst
        $normalized = [];
        foreach ($pagesData as $page) {
            $normalized[] = [
                'id'   => $page['id'] ?? ('p'.uniqid()),
                'content' => $page['content'] ?? ($letter->body_html ?? '<p>Ketik isi surat di sini...</p>'),
                'orientation' => $page['orientation'] ?? ($letter->orientation ?? 'portrait'),

                // pakai showHeader kalau sudah ada, fallback ke with_header, fallback lagi ke default
                'showHeader' => array_key_exists('showHeader', $page)
                    ? (bool) $page['showHeader']
                    : (array_key_exists('with_header', $page)
                        ? (bool) $page['with_header']
                        : (bool) ($letter->use_letterhead ?? true)),

                'showSignature' => array_key_exists('showSignature', $page)
                    ? (bool) $page['showSignature']
                    : (array_key_exists('with_signature', $page)
                        ? (bool) $page['with_signature']
                        : ($letter->signature_type !== null)),

                'showFooterInfo' => array_key_exists('showFooterInfo', $page)
                    ? (bool) $page['showFooterInfo']
                    : (array_key_exists('with_footer_info', $page)
                        ? (bool) $page['with_footer_info']
                        : true),

                'lineHeight' => $page['lineHeight']
                    ?? ($page['line_height'] ?? ($margins['line_height'] ?? '1')),
            ];
        }
        $pagesData = $normalized;
    }

    // Kalau masih kosong (belum pernah disimpan halaman multi)
    if (!$pagesData || count($pagesData) === 0) {
        $pagesData = [
            [
                'id'            => 'p' . time(),
                'content'       => $letter->body_html ?? '<p>Ketik isi surat di sini...</p>',
                'orientation'   => $letter->orientation ?? 'portrait',
                'showHeader'    => $letter->use_letterhead ?? true,
                'showSignature' => ($letter->signature_type !== null),
                'showFooterInfo'=> true,
                'lineHeight'    => $margins['line_height'] ?? '1',
            ]
        ];
    }

    $initialPages            = $pagesData;
    $defaultCity = $meta['city_name'] ?? ($school->address_line_2 ?? 'Tempat');
    $defaultDate             = now()->translatedFormat('d F Y');
    $globalLineHeightDefault = $initialPages[0]['lineHeight'] ?? ($margins['line_height'] ?? '1');
    $paperSizeDefault        = $meta['paper_size'] ?? 'A4';
    $orientationDefault      = $meta['orientation'] ?? $letter->orientation ?? 'portrait';
    $uiSignatureType         = $letter->signature_type ?? 'local';
    if ($uiSignatureType === 'local') $uiSignatureType = 'tte';
    if ($uiSignatureType === 'certified') $uiSignatureType = 'external';
@endphp


    @push('styles')
<style>
    #paper-scroll-container .spr-letter-page {
        font-family: "Times New Roman", Times, serif;   /* sama dengan preview/pdf */
        font-size: 12pt;  
        line-height: var(--page-line-height, 1);
    }
    #paper-scroll-container .spr-letter-page p,
    #paper-scroll-container .spr-letter-page li {
        margin-bottom: 0.5em;
    }
        .spr-number-table {
        border-collapse: collapse;
        margin-left: 0 !important;
        margin-right: auto !important;
    }
    .spr-number-table td,
    .spr-number-table th {
        border: none !important;
        padding: 1px 4px;
        text-align: left;
    }
    .kop-surat-area {
        padding-bottom: 2px !important;
        margin-bottom: 25px !important;
        border-bottom-width: 3px !important;
    }
    .kop-surat-area div,
    .kop-surat-area p,
    .kop-surat-area span,
    .kop-surat-area td {
        line-height: 1 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }
    .kop-school-name {
        margin-bottom: 2px !important;
        display: block;
    }
    .signature-block p {
        margin-bottom: 0;
        line-height: 1.15 !important;
    }
    .specimen-box {
        border: 1px solid #000;
        padding: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        max-width: 400px;
        background: #fff;
        text-align: left;
        margin-left: auto;
    }
    .specimen-logo img {
        width: 50px;
        height: 50px;
        object-fit: contain;
    }
    .specimen-content {
        flex: 1;
        line-height: 1.2;
    }
    .tte-header { font-size: 8pt; font-weight: bold; margin-bottom: 4px; }
    .tte-jabatan { font-size: 9pt; }
    .tte-nama { font-size: 9pt; font-weight: bold; text-decoration: underline; }
    .tte-nip { font-size: 9pt; }
    .tte-spacer { height: 10px; }
    .specimen-text {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        width: 100%;
        max-width: 350px;
        margin-left: auto;
        background: #fff;
        font-size: 9pt;
    }
    .specimen-header { font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 4px; margin-bottom: 4px; }
    .archive-footer {
        position: absolute;
        bottom: 0.5cm !important;
        left: 1.5cm;
        right: 1.5cm;
        border-top: 1px solid #d2cdcd;
        padding-top: 5px;
        display: flex;
        gap: 15px;
        align-items: flex-start;
    }
    .archive-qr-wrapper {
        width: 70px;
        height: 70px;
        border: 1px dashed #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f9fafb;
    }
    .tte-official-box {
        border: 2px solid #000;
        border-radius: 15px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        min-width: 320px;
        max-width: 380px;
    }
    .tte-official-logo img {
        width: 55px;
        height: 55px;
        object-fit: contain;
    }
    .tte-blue-title {
        color: #0033cc;
        font-size: 7pt;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 1.2;
        margin-bottom: 2px;
    }
    .tte-black-role {
        font-size: 8pt;
        font-weight: bold;
        text-transform: uppercase;
        color: #000;
        line-height: 1.2;
        margin-bottom: 12px;
    }
    .tte-signer-name {
        font-size: 9pt;
        font-weight: bold;
        text-decoration: underline;
        color: #000;
        line-height: 1.2;
    }
    .tte-signer-nip {
        font-size: 9pt;
        color: #000;
        line-height: 1.2;
    }
.mce-content-body {
        background: white;
        border: 1px solid #e5e7eb !important; /* gray-200 */
        border-radius: 6px;
        padding: 0px !important;
        box-shadow: inset 0 0 4px rgba(0,0,0,0.05);
    }
    .spr-col-resizer {
        position: absolute;
        top: 0;
        right: -3px;
        width: 6px;
        height: 100%;
        cursor: col-resize;
        user-select: none;
    }
    .spr-col-resizer:hover {
        background: rgba(59,130,246,0.25);
    }

    /* Hilangkan margin negatif container (-mx-2) agar border tidak terpotong */
    .editor-container {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
        .spr-col-resizer {
    position: absolute;
    top: 0;
    right: -3px;
    width: 6px;
    height: 100%;
    cursor: col-resize;
    user-select: none;
    z-index: 5;
}

.spr-col-resizer::after {
    content: '';
    position: absolute;
    left: 2px;
    top: 0;
    bottom: 0;
    border-right: 1px dashed rgba(59,130,246,0.7);
}

.spr-col-resizer:hover {
    background: rgba(59,130,246,0.12);
}
</style>
    @endpush

    <div class="flex flex-col lg:flex-row h-[calc(100vh-120px)] overflow-hidden bg-gray-100 fixed bottom-0 left-0 lg:relative lg:inset-auto"
         x-data="smartDoc({
            defaultCity: '{{ $defaultCity }}',
            defaultDate: '{{ $defaultDate }}',
            defaultLogoMode: '{{ $defaultLogoMode }}',
            hasRightLogo: {{ $hasRightLogo ? 'true' : 'false' }},
            hasPrincipalNip: {{ $hasPrincipalNip ? 'true' : 'false' }}
         })">

{{-- SIDEBAR FORM + TOGGLE --}}
<div class="relative flex-shrink-0">
    {{-- PANEL SAMPING --}}
    <div
        class="bg-white border-r border-gray-200 overflow-y-auto h-full p-4 shadow-xl z-20 transition-all duration-200 ease-in-out"
        :class="sidebarOpen ? 'w-full lg:w-80' : 'w-0 lg:w-0 p-0 border-0 shadow-none overflow-hidden'">

        <div x-show="sidebarOpen" x-transition.opacity.duration.150ms>
            <form id="letterForm" action="{{ route('surat.update', $letter) }}" method="post" enctype="multipart/form-data">
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-xs">
                        <strong class="font-bold">Gagal Menyimpan!</strong>
                        <ul class="list-disc pl-4 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @csrf
                @method('PUT')

                {{-- HEADER + TOMBOL CIUTKAN --}}
                <div class="mb-3 flex items-center justify-between gap-2 border-b pb-2">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <h3 class="font-bold text-gray-700 text-sm">
                            Pengaturan Surat
                        </h3>
                    </div>

                    <button type="button"
                            @click="sidebarOpen = false"
                            class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-full border border-gray-300 text-gray-500 hover:bg-gray-100"
                            title="Sembunyikan panel pengaturan">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                {{-- Jenis Surat --}}
                <div class="mb-4 space-y-1">
                    <label class="label-text font-semibold text-xs uppercase text-gray-500">Jenis Surat</label>
                    <select name="template_type" x-model="settings.layoutType"
                            class="input-sm w-full border rounded text-sm bg-blue-50 font-semibold text-blue-800">
                        <option value="standard">Standar (Nomor Kiri)</option>
                        <option value="centered">Judul Tengah (SK/Ket)</option>
                    </select>
                </div>

                {{-- Kertas & Line Height --}}
                <div class="mb-6 space-y-3">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kertas</div>

                    <select name="paper_size" x-model="settings.paperSize"
                            class="input-sm w-full border rounded text-sm">
                        <option value="A4">A4 (21 x 29.7 cm)</option>
                        <option value="F4">F4 (21.5 x 33 cm)</option>
                    </select>

                    <div class="mt-2">
                        <label class="label-text font-semibold text-xs text-gray-500 uppercase">Jarak Baris (Global)</label>
                        <select x-model="settings.globalLineHeight"
                                class="input-sm w-full border rounded text-sm mt-1"
                                @change="applyGlobalLineHeight">
                            <option value="1">1.0 (Default)</option>
                            <option value="1.15">1.15</option>
                            <option value="1.5">1.5</option>
                            <option value="2">2.0</option>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="label-text font-semibold text-xs text-gray-500 uppercase">
                            Jarak Baris (Pilih teks yang diblok)
                        </label>
                        <select class="input-sm w-full border rounded text-sm mt-1"
                                @change="applySelectionLineHeight($event)">
                            <option value="">-- Terapkan ke blok terpilih --</option>
                            <option value="0.8">0.8</option>
                            <option value="1">1.0</option>
                            <option value="1.15">1.15</option>
                            <option value="1.25">1.25</option>
                            <option value="1.5">1.5</option>
                            <option value="1.75">1.75</option>
                            <option value="2">2.0</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[10px]">
                        <div>
                            <label>Atas</label>
                            <input type="number" step="0.1" name="margin_top"
                                   x-model="settings.marginTop"
                                   class="input-sm w-full border rounded text-center">
                        </div>
                        <div>
                            <label>Bawah</label>
                            <input type="number" step="0.1" name="margin_bottom"
                                   x-model="settings.marginBottom"
                                   class="input-sm w-full border rounded text-center">
                        </div>
                        <div>
                            <label>Kiri</label>
                            <input type="number" step="0.1" name="margin_left"
                                   x-model="settings.marginLeft"
                                   class="input-sm w-full border rounded text-center">
                        </div>
                        <div>
                            <label>Kanan</label>
                            <input type="number" step="0.1" name="margin_right"
                                   x-model="settings.marginRight"
                                   class="input-sm w-full border rounded text-center">
                        </div>
                    </div>
                </div>

                {{-- Mode Tanda Tangan --}}
                <div class="mb-6 space-y-3">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Mode Tanda Tangan</div>
                    <div class="space-y-2">
                        <label class="flex items-start gap-2 p-2 border rounded cursor-pointer hover:bg-gray-50 transition"
                               :class="settings.signatureType === 'tte' ? 'bg-blue-50 border-blue-400' : ''">
                            <input type="radio" name="signature_type" value="tte"
                                   x-model="settings.signatureType" class="mt-1">
                            <div class="leading-tight">
                                <span class="text-xs font-bold block">TTE Lokal (QR)</span>
                                <span class="text-[9px] text-gray-500">QR di posisi tanda tangan.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-2 p-2 border rounded cursor-pointer hover:bg-gray-50 transition"
                               :class="settings.signatureType === 'wet' ? 'bg-blue-50 border-blue-400' : ''">
                            <input type="radio" name="signature_type" value="wet"
                                   x-model="settings.signatureType" class="mt-1">
                            <div class="leading-tight">
                                <span class="text-xs font-bold block">Tanda Tangan Basah</span>
                                <span class="text-[9px] text-gray-500">Spesimen & Footer Arsip.</span>
                            </div>
                        </label>
                        <label class="flex items-start gap-2 p-2 border rounded cursor-pointer hover:bg-gray-50 transition"
                               :class="settings.signatureType === 'external' ? 'bg-blue-50 border-blue-400' : ''">
                            <input type="radio" name="signature_type" value="external"
                                   x-model="settings.signatureType" class="mt-1">
                            <div class="leading-tight">
                                <span class="text-xs font-bold block">TTE Eksternal</span>
                                <span class="text-[9px] text-gray-500">Untuk ditandatangani di luar.</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Atribut Surat --}}
                <div class="mb-6 space-y-3">
                    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Atribut Surat</div>

                    <div class="space-y-1">
                        <label class="text-xs font-semibold">Divisi</label>
                        <select name="letter_division_id"
                                class="input-sm w-full border rounded text-xs">
                            @foreach($divisions as $d)
                                <option value="{{ $d->id }}"
                                        @selected(old('letter_division_id', $letter->letter_division_id) == $d->id)>
                                    {{ $d->code }} - {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-semibold">Perihal</label>
                        <textarea name="subject" x-model="settings.subjectText" rows="2"
                                  class="w-full border rounded text-xs p-2"
                                  placeholder="Perihal...">{{ old('subject', $letter->subject) }}</textarea>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-semibold">Penerima</label>
                        <input name="recipient" x-model="settings.recipientName"
                               class="input-sm w-full border rounded text-xs" placeholder="Yth..."
                               value="{{ old('recipient', $letter->recipient) }}">
                    </div>

                    <div x-show="settings.layoutType === 'standard'" class="space-y-3 pt-2 border-t border-gray-200">
                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-600">Alamat Tujuan</label>
                            <div class="flex gap-2">
                                <label class="flex items-center text-xs cursor-pointer">
                                    <input type="radio" name="address_type" value="place"
                                           x-model="settings.addressType" class="mr-1"> di Tempat
                                </label>
                                <label class="flex items-center text-xs cursor-pointer">
                                    <input type="radio" name="address_type" value="full"
                                           x-model="settings.addressType" class="mr-1"> Lengkap
                                </label>
                            </div>
                            <div x-show="settings.addressType === 'full'">
                                <textarea name="full_address" x-model="settings.fullAddress" rows="2"
                                          class="w-full border rounded text-xs p-1" placeholder="Jalan..."></textarea>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-600">Posisi Tanggal</label>
                            <select name="date_position" x-model="settings.datePosition"
                                    class="input-sm w-full border rounded text-xs">
                                <option value="top_right">Kanan Atas (Bawah Kop)</option>
                                <option value="bottom_right">Kanan Bawah (Atas TTD)</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-gray-600">Lampiran</label>
                            <input name="attachment_text" x-model="settings.attachmentText"
                                   class="input-sm w-full border rounded text-xs" placeholder="-">
                        </div>
                    </div>
                </div>

                {{-- Kop Surat --}}
                <div class="mb-6 space-y-3 bg-gray-50 p-3 rounded border">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="use_letterhead" value="1"
                               x-model="settings.useLetterhead"
                               class="rounded text-blue-600">
                        <span class="text-xs font-bold">Gunakan Kop Surat</span>
                    </label>
                    <div x-show="settings.useLetterhead" class="pl-5 space-y-1">
                        <label class="flex items-center gap-1 text-[10px]">
                            <input type="radio" name="logo_mode" value="single_left"
                                   x-model="settings.logoMode">
                            Logo Kiri Saja
                        </label>
                        <label class="flex items-center gap-1 text-[10px]">
                            <input type="radio" name="logo_mode" value="dual"
                                   x-model="settings.logoMode"
                                   :disabled="!hasRightLogo">
                            Dua Logo
                        </label>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="pt-4 space-y-2 pb-20">
                    <button type="button" @click="submitForm('submit')"
                            class="w-full btn bg-blue-600 text-white hover:bg-blue-700 py-2 rounded text-sm font-bold shadow">
                        Simpan & Ajukan
                    </button>
                    <button type="button" @click="submitForm('draft')"
                            class="w-full btn bg-gray-600 text-white hover:bg-gray-700 py-2 rounded text-sm font-semibold">
                        Simpan Draft
                    </button>
                    <a href="{{ route('surat.index') }}"
                       class="w-full block text-center border border-gray-300 text-gray-600 bg-white hover:bg-gray-50 py-2 rounded text-sm">
                        Batal
                    </a>
                    <button type="button" @click="resetDraft()"
                            class="w-full mt-2 text-xs text-red-400 hover:text-red-600 underline">
                        Reset Formulir
                    </button>
                </div>

                <input type="hidden" name="body_html" id="final_body_html">
                <input type="hidden" name="page_settings" id="final_page_settings">
                <input type="hidden" name="action" x-model="actionType">
                <input type="hidden" name="city_name" x-model="settings.cityName">
            </form>

             {{-- Lampiran (tetap di dalam panel) --}}
            <div class="mt-4">
                <div class="text-xs font-semibold mb-1">Lampiran Saat Ini</div>
                @if($letter->attachments->count())
                    <ul class="text-sm space-y-1">
                        @foreach($letter->attachments as $att)
                            <li class="flex items-center justify-between">
                                <a href="{{ Storage::url($att->path) }}" target="_blank" class="underline">
                                    {{ $att->original_name }}
                                </a>
                                <form action="{{ route('surat.attachment.delete', $att) }}"
                                      method="post"
                                      onsubmit="return confirm('Hapus lampiran?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-xs text-red-500">Hapus</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-xs text-gray-500">Belum ada lampiran.</div>
                @endif
                <div class="mt-3">
                    <label class="text-xs font-semibold">Tambahkan Lampiran</label>
                    <input type="file" name="attachments[]" multiple class="w-full mt-1">
                </div>
            </div>
        </div>
    </div>

    {{-- TOMBOL TAB DI TEPI KANVAS UNTUK BUKA/TUTUP --}}
    <button type="button"
            @click="sidebarOpen = !sidebarOpen"
            class="hidden lg:flex items-center justify-center absolute top-1/2 -right-3 transform -translate-y-1/2 w-6 h-16 rounded-r-full border border-gray-300 bg-white shadow z-30"
            :class="sidebarOpen ? '' : 'border-l-0'"
            title="Tampilkan/sembunyikan panel pengaturan">
        <svg class="w-4 h-4 text-gray-600 transform transition-transform duration-150"
             :class="sidebarOpen ? '' : 'rotate-180'"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 19l-7-7 7-7" />
        </svg>
    </button>
</div>

        {{-- KANVAS HALAMAN --}}
        <div class="flex-1 bg-gray-100 relative h-full flex flex-col">
            <div class="sticky top-0 z-40 w-full bg-white border-b border-gray-300 shadow-sm flex flex-col transition-all">
                <div id="sticky-toolbar-container" class="w-full min-h-[40px] bg-white z-50"></div>
                <div class="flex items-center gap-2 px-4 py-2 bg-gray-100 border-t border-gray-200 overflow-x-auto">
                    {{-- Tombol toggle panel pengaturan --}}
                    <button type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-gray-300 bg-white text-gray-600 hover:bg-gray-200"
                            title="Tampilkan / sembunyikan panel pengaturan">
                        <svg class="w-4 h-4 transform transition-transform duration-150"
                             :class="sidebarOpen ? '' : 'rotate-180'"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 12h16M11 5l-7 7 7 7" />
                        </svg>
                    </button>

                    <span class="text-[10px] font-bold text-gray-500 uppercase mr-1">Halaman:</span>
                    <div class="flex gap-1">
                        <template x-for="(page, index) in pages" :key="page.id">
                            <button @click="scrollToPage(page.id)" type="button"
                                    class="w-8 h-8 rounded flex items-center justify-center text-xs font-bold border shadow-sm transition-all"
                                    :class="activePageId === page.id
                                        ? 'bg-blue-600 text-white border-blue-700 ring-2 ring-blue-200'
                                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'">
                                <span x-text="index + 1"></span>
                            </button>
                        </template>
                        <button @click="addPage()" type="button"
                                class="w-8 h-8 rounded bg-green-600 text-white border border-green-700 hover:bg-green-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105"
                                title="Tambah Halaman">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-auto p-4 pt-16 pb-32 bg-gray-200" id="paper-scroll-container">
                <div class="flex flex-col items-center gap-8 pb-32">

<template x-for="(page, index) in pages" :key="page.id">
    <div class="relative group mb-4">
        {{-- PANEL ATAS HALAMAN --}}
        <div class="absolute bottom-[100%] left-0 w-full bg-gray-800 text-white px-4 py-2 rounded-t-lg shadow-md
                    flex justify-between items-center opacity-0 group-hover:opacity-100
                    transition-all duration-200 z-20 translate-y-2 group-hover:translate-y-0">
            <div class="flex items-center gap-4">
                <span class="font-bold text-sm text-gray-300">
                    Halaman <span x-text="index + 1"></span>
                </span>
                <div class="h-4 w-px bg-gray-600"></div>
                <div class="flex bg-gray-700 rounded p-0.5">
                    <button type="button" @click="page.orientation = 'portrait'"
                            class="p-1 rounded transition-colors"
                            :class="page.orientation === 'portrait'
                                ? 'bg-blue-500 text-white shadow'
                                : 'text-gray-400 hover:text-gray-200'"
                            title="Potrait">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm0 2v16h8V4H8z"/>
                        </svg>
                    </button>
                    <button type="button" @click="page.orientation = 'landscape'"
                            class="p-1 rounded transition-colors"
                            :class="page.orientation === 'landscape'
                                ? 'bg-blue-500 text-white shadow'
                                : 'text-gray-400 hover:text-gray-200'"
                            title="Landscape">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 8v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2zm2 0h12v8H6V8z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-3 text-xs font-bold text-gray-300 mr-2">
                    <label class="flex items-center gap-1.5 cursor-pointer hover:text-white transition-colors">
                        <input type="checkbox" x-model="page.showHeader" @change="onLayoutToggle()"
                               class="rounded bg-gray-600 border-none text-blue-500 focus:ring-0 cursor-pointer">
                        KOP
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer hover:text-white transition-colors">
                        <input type="checkbox" x-model="page.showSignature" @change="onLayoutToggle()"
                               class="rounded bg-gray-600 border-none text-blue-500 focus:ring-0 cursor-pointer">
                        TTD
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer hover:text-white transition-colors">
                        <input type="checkbox" x-model="page.showFooterInfo" @change="onLayoutToggle()"
                               class="rounded bg-gray-600 border-none text-blue-500 focus:ring-0 cursor-pointer">
                        INFO
                    </label>
                </div>
                <button type="button"
                        x-show="pages.length > 1"
                        @click="removePage(page.id)"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold transition-colors flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
            </div>
        </div>

        {{-- HALAMAN --}}
        <div :id="'page-' + page.id"
             class="spr-letter-page bg-white shadow-lg relative flex flex-col text-black font-serif leading-relaxed transition-all duration-300 z-10"
             :class="{'ring-4 ring-red-500': page.isFull}"
             :style="getPageStyle(page)"
             @mouseenter="activePageId = page.id"
             @click="activePageId = page.id">

            {{-- KOP --}}
            <div x-show="settings.useLetterhead && page.showHeader"
                 class="mb-4 border-b-2 border-black pb-4 select-none cursor-default kop-surat-area">
                <div class="flex items-center gap-4">
                    <div class="w-24 flex justify-center items-center">
                        @if($school->logo_kiri)
                            <img src="{{ asset('storage/'.$school->logo_kiri) }}"
                                 class="w-20 h-20 object-contain"
                                 x-show="settings.logoMode !== 'hidden'">
                        @endif
                    </div>
                    <div class="flex-1 text-center">
                        @forelse($school->identityLines as $line)
                            <div>{!! $line->text !!}</div>
                        @empty
                            <div class="font-bold text-lg uppercase">{{ $school->name }}</div>
                            <div class="text-sm">{{ $school->address_line_1 ?? 'Alamat Sekolah' }}</div>
                        @endforelse
                    </div>
                    <div class="w-24 flex justify-center items-center">
                        @if($school->logo_kanan)
                            <img src="{{ asset('storage/'.$school->logo_kanan) }}"
                                 class="w-20 h-20 object-contain"
                                 x-show="settings.logoMode === 'dual'">
                        @endif
                    </div>
                </div>
            </div>

            {{-- BLOK NOMOR / PERIHAL (HALAMAN 1 SAJA) --}}
            <div x-show="index === 0" class="mt-0 mb-2 select-none">
                <div class="flex justify-end mb-2"
                     x-show="settings.datePosition === 'top_right' && settings.layoutType === 'standard'">
                    <p>
                        <span x-text="settings.cityName"></span>,
                        <span x-text="settings.currentDate"></span>
                    </p>
                </div>

                <div x-show="settings.layoutType === 'standard'">
                    <table class="spr-number-table w-full max-w-lg mb-4 text-[11pt]">
                        <tr>
                            <td class="w-24 align-top">Nomor</td>
                            <td class="w-4 align-top">:</td>
                            <td>{{ $letter->number ?? '[Otomatis]' }}</td>
                        </tr>
                        <tr>
                            <td class="align-top">Lampiran</td>
                            <td class="align-top">:</td>
                            <td x-text="settings.attachmentText"></td>
                        </tr>
                        <tr>
                            <td class="align-top">Perihal</td>
                            <td class="align-top">:</td>
                            <td class="font-bold" x-text="settings.subjectText"></td>
                        </tr>
                    </table>

                    <div class="mb-4 text-[11pt]">
                        <p>Kepada Yth,</p>
                        <p class="font-bold" x-text="settings.recipientName"></p>
                        <p x-show="settings.addressType === 'place'">di Tempat</p>
                        <div x-show="settings.addressType === 'full'">
                            <p>di</p>
                            <p x-text="settings.fullAddress"></p>
                        </div>
                    </div>
                </div>

                <div x-show="settings.layoutType === 'centered'"
                     class="text-center mt-4 mb-4">
                    <h2 class="font-bold text-xl uppercase underline decoration-2 mb-1"
                        x-text="settings.subjectText || 'JUDUL SURAT'"></h2>
                    <p>Nomor: [Otomatis]</p>
                </div>
            </div>

            {{-- EDITOR --}}
            <div class="flex-grow relative editor-container">
                <div :id="'editor-' + page.id"
                     class="w-full h-full min-h-[200px] outline-none px-2 pb-4"></div>
            </div>

            {{-- BLOK TTD --}}
            <div x-show="page.showSignature"
                 class="flex justify-end select-none signature-block pr-0"
                 :style="`margin-top: ${getSignatureMarginTopCm()}cm; margin-bottom: ${getSignatureGapCm(page)}cm;`">
                <div class="relative" style="min-width: 250px;">
                    <div x-show="settings.datePosition === 'bottom_right' || settings.layoutType === 'centered'"
                         class="mb-2 text-center font-serif text-[11pt] w-full">
                        <span x-text="settings.cityName"></span>,
                        <span x-text="settings.currentDate"></span>
                    </div>

                    {{-- TTE Lokal --}}
                    <template x-if="settings.signatureType === 'tte' || settings.signatureType === 'local'">
                        <div class="text-center">
                            <p class="mb-1 text-sm">Kepala Sekolah,</p>
                            <div class="flex flex-col items-center justify-center mt-1 mb-1">
                                <div style="width: 80px; height: 80px; border: 1px dashed #999;
                                            display: flex; align-items: center; justify-content: center;
                                            background: #f0f0f0;">
                                    <span class="text-[8px] text-gray-500">[QR]</span>
                                </div>
                                <p class="text-[8pt] text-gray-500 italic leading-tight"
                                   style="margin-top: 0; margin-bottom: -2px; line-height: 1;">
                                    Ditandatangani secara elektronik
                                </p>
                            </div>
                            <p class="font-bold underline mt-0 text-sm"
                               style="margin-top: 0; line-height: 1.05;">
                                {{ $letter->signer_name ?? $school->principal_name ?? '...' }}
                            </p>
                            @php
                                $nip = $letter->signer_nip ?? $school->principal_nip ?? null;
                            @endphp
                            @if(!empty($nip) && $nip !== '-' && $nip !== '0')
                                <p class="text-sm">NIP. {{ $nip }}</p>
                            @endif
                        </div>
                    </template>

                    {{-- TTE Eksternal --}}
                    <template x-if="settings.signatureType === 'external'">
                        <div class="tte-official-box">
                            <div class="tte-official-logo">
                                @if($school->logo)
                                    <img src="{{ asset('storage/'.$school->logo) }}">
                                @elseif($school->logo_kiri)
                                    <img src="{{ asset('storage/'.$school->logo_kiri) }}">
                                @else
                                    <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">
                                        Logo
                                    </div>
                                @endif
                            </div>
                            <div class="text-left flex-1">
                                <div class="tte-blue-title">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                                <div class="tte-black-role">KEPALA SEKOLAH</div>
                                <div style="height: 8px;"></div>
                                <div class="tte-signer-name">
                                    {{ $letter->signer_name ?? $school->principal_name ?? 'Nama Kepala Sekolah' }}
                                </div>
                                @if(!empty($letter->signer_nip ?? $school->principal_nip) &&
                                    ($letter->signer_nip ?? $school->principal_nip) !== '-')
                                    <div class="tte-signer-nip">
                                        NIP. {{ $letter->signer_nip ?? $school->principal_nip }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </template>

                    {{-- Tanda Tangan Basah --}}
                    <template x-if="settings.signatureType === 'wet'">
                        <div class="tte-official-box">
                            <div class="tte-official-logo">
                                @if($school->logo)
                                    <img src="{{ asset('storage/'.$school->logo) }}">
                                @elseif($school->logo_kiri)
                                    <img src="{{ asset('storage/'.$school->logo_kiri) }}">
                                @else
                                    <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">
                                        Logo
                                    </div>
                                @endif
                            </div>
                            <div class="text-left flex-1">
                                <div class="tte-blue-title" style="color: #444;">
                                    DITANDATANGANI SECARA LANGSUNG OLEH :
                                </div>
                                <div class="tte-black-role">KEPALA SEKOLAH</div>
                                <div style="height: 8px;"></div>
                                <div class="tte-signer-name">
                                    {{ $letter->signer_name ?? $school->principal_name ?? 'Nama Kepala Sekolah' }}
                                </div>
                                @if(!empty($letter->signer_nip ?? $school->principal_nip) &&
                                    ($letter->signer_nip ?? $school->principal_nip) !== '-')
                                    <div class="tte-signer-nip">
                                        NIP. {{ $letter->signer_nip ?? $school->principal_nip }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- FOOTER ARSIP / INFORMASI VALIDASI --}}
            <div x-show="page.showFooterInfo" class="archive-footer select-none">
                {{-- TTE Eksternal --}}
                <template x-if="settings.signatureType === 'external'">
                    <div class="flex items-start gap-4 w-full">
                        <div class="archive-qr-wrapper flex-shrink-0"
                             style="width: 70px; height: 70px; background: white;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=PREVIEW_ONLY"
                                 style="width: 70px; height: 70px; object-fit: contain;"
                                 alt="QR Preview">
                        </div>
                        <div class="flex-1">
                            <div class="text-[9pt] text-black leading-snug mt-0">
                                Dokumen ini telah ditandatangani menggunakan
                                <strong>Sertifikat Elektronik</strong>.<br>
                                Scan QR Code di samping untuk melihat arsip digital asli di server sekolah.
                            </div>
                            <div class="text-[8pt] text-gray-500 mt-1 leading-tight">
                                Halaman validasi dokumen ini dapat diakses melalui:<br>
                    <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">
                        {{ url('/validasi/preview-token-surat') }}...
                    </div>
                            </div>
                        </div>
                    </div>
                </template>

{{-- TTE Lokal --}}
<template x-if="settings.signatureType === 'tte' || settings.signatureType === 'local'">
    <div class="flex items-start gap-4 w-full">
        {{-- Slot QR kosong (hanya untuk samakan tinggi & layout) --}}
        <div class="archive-qr-wrapper flex-shrink-0"
             style="width: 70px; height: 70px; background: white; visibility: hidden;">
            {{-- Kosong, hanya spacer --}}
        </div>
        <div class="flex-1">
            <div class="text-[9pt] font-bold text-gray-800">
                Informasi Validasi Dokumen
            </div>
            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                Dokumen ini telah ditandatangani secara elektronik (<strong>TTE Lokal</strong>).
                Untuk memverifikasi keaslian dan integritas dokumen, lakukan pemindaian
                QR Code pada blok tanda tangan atau kunjungi halaman validasi berikut:
            </div>
                    <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">
                        {{ url('/validasi/preview-token-surat') }}...
                    </div>
        </div>
    </div>
</template>


                {{-- Tanda Tangan Basah --}}
                <template x-if="settings.signatureType === 'wet'">
                    <div class="flex items-start gap-4 w-full">
                        <div class="archive-qr-wrapper flex-shrink-0"
                             style="width: 70px; height: 70px; background: white;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=PREVIEW_ONLY"
                                 style="width: 70px; height: 70px; object-fit: contain;"
                                 alt="QR Preview">
                        </div>
                        <div class="flex-1">
                            <div class="text-[9pt] font-bold text-gray-800">
                                Arsip Digital Otentik
                            </div>
                            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                                Surat ini telah ditandatangani secara langsung (basah). QR Code di samping
                                merujuk pada arsip digital di server sekolah yang sesuai dan otentik dengan
                                surat aslinya. Atau dapat diakses melalui link di bawah ini :
                            </div>
                    <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">
                        {{ url('/validasi/preview-token-surat') }}...
                    </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- NOMOR HALAMAN --}}
            <div class="absolute bottom-2 w-full text-center text-[10px] text-gray-400">
                - <span x-text="index + 1"></span> -
            </div>
        </div>
    </div>
</template>

                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('smartDoc', (config) => ({
        pages: @json($initialPages),
        settings: {
            orientation: '{{ $orientationDefault }}',
            paperSize: '{{ $paperSizeDefault }}',
            marginTop: {{ $margins['top'] ?? 1 }},
            marginBottom: {{ $margins['bottom'] ?? 1 }},
            marginLeft: {{ $margins['left'] ?? 1.3 }},
            marginRight: {{ $margins['right'] ?? 1.3 }},
            subjectText: '{{ addslashes($letter->subject ?? '') }}',
            recipientName: '{{ addslashes($letter->recipient ?? '') }}',
            attachmentText: '{{ addslashes($letter->attachment_text ?? '-') }}',
            layoutType: '{{ $letter->template_type ?? 'standard' }}',
            datePosition: '{{ $meta['date_position'] ?? 'top_right' }}',
            addressType: '{{ $meta['address_type'] ?? 'place' }}',
            fullAddress: '{{ addslashes($meta['full_address'] ?? '') }}',
            cityName: '{{ addslashes($meta['city_name'] ?? $defaultCity) }}',
            currentDate: '{{ $defaultDate }}',
            useLetterhead: {{ $letter->use_letterhead ? 'true' : 'false' }},
            logoMode: '{{ $meta['logo_mode'] ?? $defaultLogoMode }}',
            signatureType: '{{ $uiSignatureType }}',
            signerTitle: '{{ $letter->signer_title ?? 'Kepala Sekolah' }}',
            globalLineHeight: '{{ $globalLineHeightDefault }}',
        },
        sidebarOpen: true,
        activePageId: null,
        actionType: 'submit',
        hasRightLogo: config.hasRightLogo,
        hasPrincipalNip: config.hasPrincipalNip,
        storageKey: 'draft_surat_edit_' + "{{ Auth::id() }}" + '_{{ $letter->id }}',
        pxPerCm: 37.795,
        isMigrating: false,

        get activePage() {
            if (!this.activePageId && this.pages.length > 0) return this.pages[0];
            return this.pages.find(p => p.id === this.activePageId) || this.pages[0];
        },

        init() {
            this.loadFromStorage();
            if (this.pages.length === 0) this.addPage();
            this.activePageId = this.pages[0].id;

            this.$nextTick(() => {
                this.pages.forEach(p => this.initEditor(p.id));
                setTimeout(() => this.checkAllPagesForOverflow(), 800);
            });

            this.$watch('settings', () => {
                this.saveToStorage();
                this.checkAllPagesForOverflow();
            }, { deep: true });

            this.$watch('pages', () => {
                this.saveToStorage();
                // setelah perubahan halaman (termasuk orientasi), hitung ulang tinggi area ketik
                this.$nextTick(() => {
                    try {
                        this.checkAllPagesForOverflow();
                    } catch (e) {
                        console.warn('Recalc overflow gagal:', e);
                    }
                });
            }, { deep: true });
        },

        applySelectionLineHeight(e) {
            const value = (e && e.target && e.target.value) ? e.target.value : (e || null);
            if (!value) return;
            const active = this.activePage;
            if (!active) return;
            const ed = tinymce.get('editor-' + active.id);
            if (!ed) return;
            ed.focus();

            const isBlockTag = (node) => {
                if (!node || node.nodeType !== 1) return false;
                const blockTags = ['P','DIV','LI','H1','H2','H3','H4','H5','H6','PRE','BLOCKQUOTE','TABLE','TR','TD','TH','UL','OL'];
                return blockTags.includes(node.nodeName);
            };

            const setLineOnBlock = (node) => {
                try {
                    node.style.lineHeight = value;
                    ed.nodeChanged();
                } catch (err) {}
            };

            const rng = ed.selection.getRng();
            if (!rng) return;

            // caret saja -> ke block terdekat
            if (rng.collapsed) {
                let node = rng.startContainer;
                while (node && node !== ed.getBody() && !isBlockTag(node)) node = node.parentNode;
                if (node && node !== ed.getBody()) {
                    setLineOnBlock(node);
                } else {
                    try { ed.getBody().style.lineHeight = value; } catch (e2) {}
                }
                return;
            }

            try {
                const doc = ed.getDoc();
                const walker = doc.createTreeWalker(
                    rng.commonAncestorContainer,
                    NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT,
                    {
                        acceptNode: function(node) {
                            try {
                                const nodeRange = doc.createRange();
                                nodeRange.selectNodeContents(node);
                                if (rng.compareBoundaryPoints(Range.END_TO_START, nodeRange) >= 0) return NodeFilter.FILTER_REJECT;
                                if (rng.compareBoundaryPoints(Range.START_TO_END, nodeRange) <= 0) return NodeFilter.FILTER_REJECT;
                            } catch (err) {
                                return NodeFilter.FILTER_REJECT;
                            }
                            return NodeFilter.FILTER_ACCEPT;
                        }
                    },
                    false
                );

                const touchedBlocks = new Set();
                let current = walker.currentNode;
                if (!current) current = walker.nextNode();

                while (current) {
                    if (current.nodeType === 1 && isBlockTag(current)) {
                        touchedBlocks.add(current);
                    } else if (current.nodeType === 3) {
                        let anc = current.parentNode;
                        while (anc && anc !== doc.body && !isBlockTag(anc)) anc = anc.parentNode;
                        if (anc && anc !== doc.body && isBlockTag(anc)) touchedBlocks.add(anc);
                    } else if (current.nodeType === 1) {
                        let anc = current;
                        while (anc && anc !== doc.body && !isBlockTag(anc)) anc = anc.parentNode;
                        if (anc && anc !== doc.body && isBlockTag(anc)) touchedBlocks.add(anc);
                    }
                    current = walker.nextNode();
                }

                if (touchedBlocks.size > 0) {
                    touchedBlocks.forEach(node => setLineOnBlock(node));
                    return;
                }
            } catch (err) {}

            try {
                const selHtml = ed.selection.getContent({ format: 'html' }) || '';
                const wrapped = '<span style="line-height:' + value + '; display:inline;">' + selHtml + '</span>';
                ed.selection.setContent(wrapped);
                ed.nodeChanged();
            } catch (err) {
                try {
                    const node = ed.selection.getNode();
                    let block = node;
                    while (block && block !== ed.getBody() && !isBlockTag(block)) block = block.parentNode;
                    if (block && block !== ed.getBody()) setLineOnBlock(block);
                } catch (e2) {}
            }
        },

        applyGlobalLineHeight() {
            const val = this.settings.globalLineHeight;
            try {
                const editors = tinymce.editors || [];
                editors.forEach(ed => {
                    try {
                        const body = ed.getBody();
                        if (body) body.style.setProperty('--page-line-height', val);
                        const nodes = ed.dom.select('p,div,li,td,blockquote');
                        nodes.forEach(n => {
                            try { ed.dom.setStyle(n, 'line-height', val); } catch (e2) {}
                        });
                        // jika format lineheight terdaftar, pastikan selection tidak dibutuhkan:
                        const name = 'lineheight_' + String(val).replace('.', '_');
                        try { ed.formatter.apply(name); } catch (e3) {}
                        // simpan perubahan ke page model jika ada
                        const pageId = ed.id?.replace('editor-', '') || null;
                        if (pageId) {
                            const page = this.pages.find(p => p.id === pageId);
                            if (page) page.lineHeight = val;
                        }
                    } catch (e) {}
                });
            } catch (e) {}
            this.pages.forEach(p => { p.lineHeight = val; });
            this.saveToStorage();
            // perbarui tampilan page container yang memakai --page-line-height
            try {
                this.pages.forEach((p, idx) => {
                    const el = document.getElementById('page-' + p.id);
                    if (el) el.style.setProperty('--page-line-height', val);
                });
            } catch (e) {}
        },

        getSignatureMarginTopCm() {
            return 0.3;
        },
        getSignatureReserveCm() {
            const type = this.settings.signatureType;
            const nipExtra = this.hasPrincipalNip ? 0.4 : 0;
            if (type === 'external' || type === 'wet') return 1.4 + nipExtra; // blok resmi lebih tinggi
            return 1.2 + nipExtra; // lokal (QR + teks)
        },
        getSignatureGapCm(page = null) {
            const type = this.settings.signatureType;
            const hasFooter = page ? !!page.showFooterInfo : true;
            if (type === 'external' || type === 'wet') return hasFooter ? 2.6 : 0.5;
            return hasFooter ? 2.8 : 0.9;
        },

        calculateSafeHeight(page, index) {
            const orient = page.orientation || this.settings.orientation || 'portrait';
            const isPortrait = orient === 'portrait';
            const isF4 = this.settings.paperSize === 'F4';
            const paperHeightCm = isPortrait ? (isF4 ? 33 : 29.7) : 21.0;
            const mt = parseFloat(this.settings.marginTop) || 0;
            const mb = parseFloat(this.settings.marginBottom) || 0;
            let usedHeightCm = 0;
            if (this.settings.useLetterhead && page.showHeader) usedHeightCm += 3.8;
            // Ruang meta (nomor/perihal/titimangsa) halaman pertama, disesuaikan posisi tanggal
            if (index === 0) {
                const datePos = this.settings.datePosition || 'top_right';
                const metaReserve = (datePos === 'bottom_right') ? 3 : 3.7;
                usedHeightCm += metaReserve;
                if (this.settings.layoutType === 'centered') usedHeightCm += 0.5;
            }
            if (page.showSignature) {
                usedHeightCm += this.getSignatureMarginTopCm();
                usedHeightCm += this.getSignatureReserveCm();
                usedHeightCm += this.getSignatureGapCm(page);
            }
            if (page.showFooterInfo) usedHeightCm += 1.5;
            const remainingCm = paperHeightCm - mt - mb - usedHeightCm - 0.2;
            return Math.max(100, remainingCm * this.pxPerCm);
        },

        async handleOverflow(pageId) {
            if (this.isMigrating) return;
            const pageIndex = this.pages.findIndex(p => p.id === pageId);
            if (pageIndex === -1) return;

            const page = this.pages[pageIndex];
            const editor = tinymce.get('editor-' + pageId);
            if (!editor) return;

            const safeHeight = this.calculateSafeHeight(page, pageIndex);
            const body = editor.getBody();
            if (body.scrollHeight <= (safeHeight + 4)) return;

            this.isMigrating = true;

            const tempDiv = document.createElement('div');
            let movedHtml = '';

            while (body.scrollHeight > safeHeight && body.lastChild) {
                const lastNode = body.lastChild;

                if (lastNode.nodeType === Node.TEXT_NODE) {
                    const txt = lastNode.textContent || '';
                    if (txt.length > 80) {
                        const take = Math.min(Math.ceil(txt.length / 3), 200);
                        const takenText = txt.slice(-take);
                        lastNode.textContent = txt.slice(0, txt.length - takenText.length);
                        tempDiv.innerHTML = takenText + tempDiv.innerHTML;
                        movedHtml = tempDiv.innerHTML;
                        continue;
                    } else {
                        tempDiv.innerHTML = lastNode.textContent + tempDiv.innerHTML;
                        lastNode.remove();
                        continue;
                    }
                } else {
                    tempDiv.innerHTML = lastNode.outerHTML + tempDiv.innerHTML;
                    lastNode.remove();
                }
            }

            movedHtml = tempDiv.innerHTML;
            if (movedHtml.trim() !== '') {
                const nextIdx = pageIndex + 1;
                if (nextIdx < this.pages.length) {
                    const nextPage = this.pages[nextIdx];
                    const nextEditor = tinymce.get('editor-' + nextPage.id);
                    if (nextEditor) {
                        const currentNextContent = nextEditor.getContent() || '';
                        nextEditor.setContent(movedHtml + currentNextContent);
                        nextPage.content = nextEditor.getContent();
                        page.content = editor.getContent();
                        nextEditor.focus();
                        this.setCaretToStartOfContent(nextEditor, movedHtml);
                        setTimeout(() => this.handleOverflow(nextPage.id), 80);
                    }
                } else {
                    await this.addPage(movedHtml);
                }
            }

            page.content = editor.getContent();
            this.isMigrating = false;
        },

        setCaretToStartOfContent(editor, movedHtml) {
            try {
                const body = editor.getBody();
                const firstNode = Array.from(body.childNodes).find(n => {
                    if (n.nodeType === Node.TEXT_NODE) return n.textContent.trim().length > 0;
                    return true;
                });
                if (firstNode) editor.selection.setCursorLocation(firstNode, 0);
                else editor.selection.setCursorLocation(body, 0);
                editor.focus();
            } catch (e) {
                try { editor.focus(); } catch (e2) {}
            }
        },

        setCaretToEnd(editor) {
            try {
                const body = editor.getBody();
                const last = body.lastChild;
                if (!last) {
                    editor.selection.setCursorLocation(body, 0);
                    return;
                }
                if (last.nodeType === Node.TEXT_NODE) {
                    editor.selection.setCursorLocation(last, last.textContent.length);
                } else {
                    let node = last;
                    while (node && node.lastChild) node = node.lastChild;
                    if (node && node.nodeType === Node.TEXT_NODE) {
                        editor.selection.setCursorLocation(node, node.textContent.length);
                    } else {
                        editor.selection.setCursorLocation(last, last.childNodes.length);
                    }
                }
                editor.focus();
            } catch (e) {
                try { editor.focus(); } catch (e2) {}
            }
        },

        checkAllPagesForOverflow() {
            this.pages.forEach((p, idx) => {
                const ed = tinymce.get('editor-' + p.id);
                if (ed) {
                    const h = this.calculateSafeHeight(p, idx);
                    ed.getBody().style.minHeight = h + 'px';
                    ed.getBody().style.height = h + 'px';
                    ed.getBody().style.overflowY = 'hidden';
                    setTimeout(() => this.handleOverflow(p.id), 120);
                }
            });
        },

        onLayoutToggle() {
            this.$nextTick(() => {
                try { this.checkAllPagesForOverflow(); } catch (e) {}
            });
        },

initEditor(id) {
    // hapus editor lama kalau ada
    if (tinymce.get('editor-' + id)) {
        tinymce.remove('#editor-' + id);
    }

    const self = this;

    const safeInsertCaret = function(editorInstance) {
        try {
            if (typeof self.insertCaretMarker === 'function') {
                return self.insertCaretMarker(editorInstance);
            }
        } catch (e) {}
        return null;
    };

    tinymce.init({
        selector: '#editor-' + id,
        menubar: false,
        inline: true,
        fixed_toolbar_container: '#sticky-toolbar-container',

        plugins: 'lists table link charmap autoresize',
        toolbar: 'undo redo | fontfamily fontsize | bold italic underline | ' +
                 'alignleft aligncenter alignright alignjustify | ' +
                 'outdent indent | bullist numlist | table | sprhr',
        table_toolbar: 'tableprops tabledelete | ' +
                       'tableinsertrowbefore tableinsertrowafter tabledeleterow | ' +
                       'tableinsertcolbefore tableinsertcolafter tabledeletecol',

        // ⬇️ resize seluruh tabel (tarik garis luar)
        object_resizing: 'table',

        // ⬇️ JANGAN pakai resizer kolom bawaan (bikin bentrok)
        //   kalau di config lama masih ada:
        //   - table_resize_bars
        //   - table_column_resizing
        //   hapus saja dari konfigurasi lain
        // (di sini kita tidak set keduanya)

        content_style: `
            .mce-content-body {
                font-family: 'Times New Roman', serif;
                font-size: 12pt;
                margin: 0;
                padding: 5px;
                overflow: hidden !important;
                border: 1px solid #e2e8f0;
                box-sizing: border-box;
                line-height: 1;
            }
            p { margin: 0 0 0.5em 0; line-height: 1; }
            table {
                border-collapse: collapse;
                margin-left: auto;
                margin-right: auto;
            }
            td, th { position: relative; }
        `,

        setup: (editor) => {
            // --- util: tambah handle & drag kolom ---
            const startColumnDrag = (table, colIndex, startEvent) => {
                startEvent.preventDefault();
                startEvent.stopPropagation();

                const doc = editor.getDoc ? editor.getDoc() : table.ownerDocument;
                const firstRow = table.rows[0];
                if (!firstRow) return;

                const cells = Array.from(firstRow.cells);
                if (colIndex >= cells.length - 1) return;

                const startX = startEvent.clientX;
                const widths = cells.map(c => c.getBoundingClientRect().width);
                const minWidth = 30; // px

                const onMove = (e) => {
                    const delta = e.clientX - startX;
                    let left = widths[colIndex] + delta;
                    let right = widths[colIndex + 1] - delta;

                    if (left < minWidth || right < minWidth) return;

                    cells[colIndex].style.width = left + 'px';
                    cells[colIndex + 1].style.width = right + 'px';
                };

                const onUp = () => {
                    doc.removeEventListener('mousemove', onMove);
                    doc.removeEventListener('mouseup', onUp);
                    editor.nodeChanged();
                };

                doc.addEventListener('mousemove', onMove);
                doc.addEventListener('mouseup', onUp);
            };

            const ensureInitialCellWidths = (table) => {
                const firstRow = table.rows[0];
                if (!firstRow) return;

                const tableRect = table.getBoundingClientRect();
                const totalWidth = tableRect.width || 1;
                const colCount = firstRow.cells.length || 1;

                // kalau sel belum punya width explicit, distribute rata
                Array.from(firstRow.cells).forEach((cell) => {
                    if (!cell.style.width) {
                        const w = totalWidth / colCount;
                        cell.style.width = w + 'px';
                    }
                });
            };

            const bindTableResizers = () => {
                const body = editor.getBody();
                if (!body) return;

                body.querySelectorAll('table').forEach((table) => {
                    const firstRow = table.rows[0];
                    if (!firstRow) return;

                    // biar stabil
                    table.style.tableLayout = 'fixed';
                    if (!table.style.width) table.style.width = '100%';

                    ensureInitialCellWidths(table);

                    Array.from(firstRow.cells).forEach((cell, idx) => {
                        // kolom terakhir tidak perlu handle di kanan
                        if (idx === firstRow.cells.length - 1) return;

                        cell.style.position = 'relative';

                        let handle = cell.querySelector('.spr-col-resizer');
                        if (!handle) {
                            handle = (editor.getDoc() || document).createElement('span');
                            handle.className = 'spr-col-resizer';
                            handle.contentEditable = 'false';
                            cell.appendChild(handle);
                        }

                        handle.onmousedown = (ev) => startColumnDrag(table, idx, ev);
                    });
                });
            };

            // tombol garis horizontal
            editor.ui.registry.addButton('sprhr', {
                icon: 'horizontal-rule',
                tooltip: 'Garis',
                onAction: function () {
                    editor.insertContent('<hr />');
                }
            });

            editor.on('init', () => {
                const page = self.pages.find(p => p.id === id);
                const idx = self.pages.findIndex(p => p.id === id);

                if (page) editor.setContent(page.content);

                const h = self.calculateSafeHeight(page || {}, idx);
                try {
                    const body = editor.getBody();
                    body.style.minHeight = h + 'px';
                    body.style.height = h + 'px';
                    body.style.overflowY = 'hidden';
                } catch (e) {}

                bindTableResizers();
            });

            // setiap konten berubah (tambah tabel, edit, dsb) – rebind handle
            editor.on('SetContent', () => setTimeout(bindTableResizers, 30));
            editor.on('NodeChange', () => setTimeout(bindTableResizers, 60));

            // === LOGIKA TAB / ENTER / BACKSPACE (seperti sebelumnya) ===
            editor.on('keydown', (e) => {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    const indentSize = 4;
                    const nbspChunk = '\u00a0'.repeat(indentSize);
                    const rng = editor.selection.getRng();
                    if (!rng) return;

                    // Shift+Tab -> kurangi spasi di depan
                    if (e.shiftKey && rng.collapsed) {
                        const node = rng.startContainer;
                        const offset = rng.startOffset;
                        if (node && node.nodeType === Node.TEXT_NODE) {
                            const text = node.data;
                            const start = Math.max(0, offset - indentSize);
                            const before = text.slice(start, offset);
                            const trimmedBefore = before.replace(/[\u00a0 ]+$/, '');
                            const removeCount = before.length - trimmedBefore.length;
                            if (removeCount > 0) {
                                node.data = text.slice(0, offset - removeCount) + text.slice(offset);
                                const newOffset = offset - removeCount;
                                const newRng = document.createRange();
                                newRng.setStart(node, newOffset);
                                newRng.collapse(true);
                                editor.selection.setRng(newRng);
                            }
                        }
                        return;
                    }

                    // Tab biasa -> tambah indent
                    if (rng.collapsed) {
                        editor.insertContent(nbspChunk);
                    } else {
                        const content = editor.selection.getContent({ format: 'html' }) || '';
                        editor.selection.setContent(nbspChunk + content.replace(/^\s*/, ''));
                    }
                    return;
                }

                if (e.key === 'Enter') {
                    const markerId = safeInsertCaret(editor);
                    const pageObj = self.pages.find(p => p.id === id);
                    if (pageObj && markerId) pageObj._lastMarkerId = markerId;
                    return true;
                }

                if (e.key === 'Backspace') {
                    const rng = editor.selection.getRng();
                    if (rng && rng.collapsed) {
                        const startContainer = rng.startContainer;
                        const startOffset = rng.startOffset;
                        const body = editor.getBody();
                        let atStart = false;

                        if (startContainer === body && startOffset === 0) {
                            atStart = true;
                        } else {
                            const first = body.firstChild;
                            if (first) {
                                let tmp = startContainer;
                                if (tmp.nodeType === Node.TEXT_NODE) {
                                    if (tmp === first || (first.nodeType === Node.ELEMENT_NODE && first.contains(tmp))) {
                                        if (startOffset === 0) atStart = true;
                                    }
                                } else {
                                    if (tmp === first && startOffset === 0) atStart = true;
                                }
                            } else {
                                atStart = true;
                            }
                        }

                        if (atStart) {
                            const pageIndex = self.pages.findIndex(p => p.id === id);
                            if (pageIndex > 0) {
                                e.preventDefault();
                                const prevPage = self.pages[pageIndex - 1];
                                const prevEditor = tinymce.get('editor-' + prevPage.id);
                                if (prevEditor) {
                                    self.setCaretToEnd(prevEditor);
                                    setTimeout(() => {
                                        prevEditor.focus();
                                        const ev = new KeyboardEvent('keydown', {
                                            key: 'Backspace',
                                            bubbles: true,
                                            cancelable: true
                                        });
                                        prevEditor.dom.doc.dispatchEvent(ev);
                                    }, 8);
                                }
                            }
                        }
                    }
                }
            });

            let debounceTimer;
            editor.on('keyup change input paste', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const page = self.pages.find(p => p.id === id);
                    if (page) {
                        page.content = editor.getContent();
                        self.saveToStorage();
                        const markerId = page._lastMarkerId || null;
                        if (markerId) {
                            self.handleOverflow(id, { markerId: markerId }).then(() => {
                                delete page._lastMarkerId;
                            });
                        } else {
                            self.handleOverflow(id);
                        }
                    }
                }, 180);
            });

            editor.on('focus', () => {
                self.activePageId = id;
            });
        }
    });
},


        async addPage(initialContent = '<p>Ketik di sini...</p>') {
            const newId = 'p' + Date.now();
            if (!initialContent) initialContent = '<p>Ketik di sini...</p>';
            this.pages.push({
                id: newId,
                content: initialContent,
                orientation: this.settings.orientation || 'portrait',
                showHeader: false, showSignature: false, showFooterInfo: true,
                lineHeight: this.settings.globalLineHeight
            });
            await this.$nextTick();
            this.initEditor(newId);
            this.scrollToPage(newId);
            setTimeout(() => {
                const ed = tinymce.get('editor-' + newId);
                if (ed) {
                    ed.focus();
                    try {
                        const body = ed.getBody();
                        const firstNode = Array.from(body.childNodes).find(n => {
                            if (n.nodeType === Node.TEXT_NODE) return n.textContent.trim().length > 0;
                            return true;
                        });
                        if (firstNode) ed.selection.setCursorLocation(firstNode, 0);
                        else { ed.selection.setCursorLocation(body, 0); }
                    } catch (e) {}
                }
            }, 120);
            this.saveToStorage();
            return new Promise(resolve => setTimeout(resolve, 150));
        },


        removePage(id) {
            if (this.pages.length <= 1) return;
            tinymce.remove('#editor-' + id);
            this.pages = this.pages.filter(p => p.id !== id);
            this.activePageId = this.pages[this.pages.length - 1].id;
            this.saveToStorage();
        },

        scrollToPage(id) {
            this.activePageId = id;
            const el = document.getElementById('page-' + id);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },

        getPageStyle(page) {
            const orientation = page.orientation || 'portrait';
            const isLandscape = orientation === 'landscape';
            const isF4 = this.settings.paperSize === 'F4';

            const width  = isLandscape
                ? (isF4 ? '33cm' : '29.7cm')
                : (this.settings.paperSize === 'A4' ? '21cm' : '21.5cm');

            const height = isLandscape
                ? '21cm'
                : (isF4 ? '33cm' : '29.7cm');

            return `
                width: ${width};
                height: ${height};
                padding-top: ${this.settings.marginTop}cm;
                padding-bottom: ${this.settings.marginBottom}cm;
                padding-left: ${this.settings.marginLeft}cm;
                padding-right: ${this.settings.marginRight}cm;
                --page-line-height: ${this.settings.globalLineHeight};
            `;
        },

        submitForm(action) {
            this.actionType = action;
            this.pages.forEach(p => {
                const ed = tinymce.get('editor-' + p.id);
                if (ed) p.content = ed.getContent();
            });

            const allContent = this.pages.map(p => p.content).join('');
            document.getElementById('final_body_html').value = allContent;

            const form = document.getElementById('letterForm');
            document.querySelectorAll('.dynamic-input').forEach(e => e.remove());

            this.pages.forEach((p, idx) => {
                this.addHidden(form, `pages[${idx}][content]`, p.content);
                this.addHidden(form, `pages[${idx}][with_header]`, p.showHeader ? '1' : '0');
                this.addHidden(form, `pages[${idx}][with_signature]`, p.showSignature ? '1' : '0');
                this.addHidden(form, `pages[${idx}][with_footer_info]`, p.showFooterInfo ? '1' : '0');
                this.addHidden(form, `pages[${idx}][orientation]`, p.orientation);
                this.addHidden(form, `pages[${idx}][line_height]`, p.lineHeight || this.settings.globalLineHeight);
            });

            document.getElementById('final_page_settings').value = JSON.stringify(this.settings);
            document.querySelector('input[name="action"]').value = action;

            setTimeout(() => form.submit(), 120);
        },

        addHidden(form, name, value) {
            const i = document.createElement('input');
            i.type = 'hidden';
            i.name = name;
            i.value = value;
            i.className = 'dynamic-input';
            form.appendChild(i);
        },

        saveToStorage() {
            const pagesToSave = this.pages.map(p => {
                const editor = tinymce.get('editor-' + p.id);
                return { ...p, content: editor ? editor.getContent() : p.content };
            });
            const data = {
                settings: this.settings,
                pages: pagesToSave,
                timestamp: new Date().getTime()
            };
            localStorage.setItem(this.storageKey, JSON.stringify(data));
        },

        loadFromStorage() {
            const saved = localStorage.getItem(this.storageKey);
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    this.settings = { ...this.settings, ...parsed.settings };
                    if (parsed.pages && parsed.pages.length > 0) this.pages = parsed.pages;
                } catch (e) { console.warn('Failed load draft', e); }
            }
        },

        resetDraft() {
            if (confirm('Hapus draft?')) {
                localStorage.removeItem(this.storageKey);
                window.location.reload();
            }
        }
    }));
});
</script>
@endpush

</x-app-layout>
