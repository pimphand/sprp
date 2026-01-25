{{-- resources/views/surat/approval.blade.php --}}
<x-app-layout>
    @php
        /** @var \App\Models\Letter $letter */
        $user   = Auth::user();
        $school = $letter->school ?? $user->school;

        $meta      = $letter->layout_meta ?? [];
        $margins   = $meta['margins'] ?? [];
        $paperSize = $meta['paper_size'] ?? 'A4';

        $datePosition = $meta['date_position'] ?? 'top_right';
        $addressType  = $meta['address_type'] ?? 'place';
        $fullAddress  = $meta['full_address'] ?? null;
        $cityNameMeta = $meta['city_name'] ?? null;

        $cityName = $cityNameMeta ?: str_replace(['Kab. ', 'Kota '], '', $school->address_line_2 ?? 'Tempat');

        $marginTop    = $margins['top']    ?? 1.5;
        $marginBottom = $margins['bottom'] ?? 1.3;
        $marginLeft   = $margins['left']   ?? 1.8;
        $marginRight  = $margins['right']  ?? 1.8;

        $hasRightLogo  = (bool)($school->logo_kanan ?? null);
        $logoMode      = $meta['logo_mode'] ?? ($hasRightLogo ? 'dual' : 'single_left');
        $useLetterhead = (bool)$letter->use_letterhead;

        $hasTte = (bool) $letter->validation_token && in_array($letter->status, ['approved','archived']);

        // Route kembali: kalau di area kepsek pakai kepsek.surat.index, selain itu pakai surat.index
        $backUrl = request()->routeIs('kepsek.*')
            ? route('kepsek.surat.index')
            : route('surat.index');

        $statusBadgeClass = match($letter->status) {
            'draft'    => 'bg-yellow-100 text-yellow-800',
            'booked'   => 'bg-blue-100 text-blue-800',
            'pending'  => 'bg-orange-100 text-orange-800',
            'revision' => 'bg-red-100 text-red-800',
            'approved' => 'bg-emerald-100 text-emerald-800',
            'archived' => 'bg-green-100 text-green-800',
            default    => 'bg-gray-100 text-gray-800',
        };
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ $backUrl }}"
                   class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    ← Kembali
                </a>
                <h2 class="font-semibold text-xl">
                    Persetujuan Surat
                </h2>
            </div>

            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadgeClass }}">
                Status: {{ strtoupper($letter->status) }}
            </span>
        </div>
    </x-slot>

    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- PANEL KIRI: Detail & Tindakan --}}
            <div class="space-y-4 lg:col-span-1">
                <div class="bg-white rounded shadow p-4 space-y-3">
                    <h3 class="font-semibold text-sm mb-2">Detail Pengajuan</h3>
                    <dl class="text-xs space-y-1">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Pembuat</dt>
                            <dd class="font-medium text-gray-900">
                                {{ $letter->creator?->name ?? '-' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Divisi</dt>
                            <dd class="font-medium text-gray-900">
                                {{ $letter->division?->name ?? 'Umum' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Tanggal Diajukan</dt>
                            <dd class="font-medium text-gray-900">
                                {{ optional($letter->created_at)->format('d M Y, H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded shadow p-4 space-y-3">
                    <h3 class="font-semibold text-sm">Tindakan</h3>

                    <form method="POST" action="{{ route('surat.approval.process', $letter) }}" class="space-y-3">
                        @csrf

                        <button type="submit" name="action" value="approve"
                                class="w-full inline-flex justify-center items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            ✓ Setujui & Terbitkan
                        </button>

                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Catatan Revisi (Jika ditolak)
                            </label>
                            <textarea
                                name="rejection_note"
                                rows="4"
                                class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300"
                                placeholder="Tulis alasan penolakan atau bagian yang perlu direvisi..."
                            >{{ old('rejection_note') }}</textarea>

                            @error('rejection_note')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" name="action" value="revision"
                                class="w-full inline-flex justify-center items-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Kembalikan untuk Revisi
                        </button>
                    </form>
                </div>
            </div>

            {{-- PANEL KANAN: PREVIEW SURAT (layout penuh seperti preview) --}}
            <div class="lg:col-span-2">
                <div class="bg-gray-500 p-6 rounded shadow-inner overflow-auto flex flex-col items-center gap-4">


                    {{-- Kertas --}}
                    <div
                        class="bg-white shadow-2xl relative flex flex-col text-black font-serif leading-relaxed transition-all duration-300 group"
                        style="
                            width: {{ $paperSize === 'A4' ? '21cm' : '21.5cm' }};
                            min-height: {{ $paperSize === 'A4' ? '29.7cm' : '33cm' }};
                            padding-top: {{ $marginTop }}cm;
                            padding-bottom: {{ $marginBottom }}cm;
                            padding-left: {{ $marginLeft }}cm;
                            padding-right: {{ $marginRight }}cm;
                        "
                    >
                        {{-- KOP SURAT --}}
                        @if($useLetterhead)
                            <div class="mb-4 border-b-2 border-black pb-2 select-none">
                                <div class="flex items-center gap-4">
                                    {{-- Logo kiri --}}
                                    <div class="w-24 flex justify-center">
                                        @if($school->logo_kiri ?? false)
                                            <div class="w-20 h-20 flex items-center justify-center">
                                                <img src="{{ asset('storage/'.$school->logo_kiri) }}"
                                                     class="w-full h-full object-contain">
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Teks identitas --}}
                                    <div class="flex-1 text-center leading-tight">
                                        @php
                                            $identityLines = \App\Models\SchoolIdentityLine::where('school_id', $school->id)
                                                ->orderBy('sort_order')
                                                ->get();
                                        @endphp

                                        @forelse($identityLines as $line)
                                            @php
                                                $fontPt = $loop->last
                                                    ? 10
                                                    : ($line->font_size ?? 11);
                                            @endphp
                                            <div style="font-size: {{ $fontPt }}pt; {{ $line->is_bold ? 'font-weight:700;' : '' }}">
                                                {!! $line->text !!}
                                            </div>
                                        @empty
                                            <div class="font-bold text-lg uppercase">{{ $school->name }}</div>
                                            <div class="text-[10px]">{{ $school->address_line_1 }}</div>
                                        @endforelse
                                    </div>

                                    {{-- Logo kanan / dummy --}}
                                    <div class="w-24 flex justify-center">
                                        @if($school->logo_kanan ?? false)
                                            <div class="w-20 h-20 flex items-center justify-center"
                                                 @if($logoMode !== 'dual') style="opacity:0;" @endif>
                                                <img src="{{ asset('storage/'.$school->logo_kanan) }}"
                                                     class="w-full h-full object-contain">
                                            </div>
                                        @elseif($school->logo_kiri ?? false)
                                            {{-- dummy supaya teks tetap center --}}
                                            <div class="w-20 h-20 flex items-center justify-center opacity-0">
                                                <img src="{{ asset('storage/'.$school->logo_kiri) }}"
                                                     class="w-full h-full object-contain">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Titimangsa atas --}}
                        @if($letter->template_type === 'standard' && $datePosition === 'top_right')
                            <div class="flex justify-end mb-2">
                                <p>{{ $cityName }}, {{ now()->translatedFormat('d F Y') }}</p>
                            </div>
                        @endif

                        {{-- Bagian nomor / lampiran / perihal --}}
                        @if($letter->template_type === 'standard')
                            <table class="w-full max-w-lg mb-6">
                                <tr>
                                    <td class="w-24 align-top">Nomor</td>
                                    <td class="w-4 align-top">:</td>
                                    <td class="align-top">{{ $letter->number ?? '[Otomatis]' }}</td>
                                </tr>
                                <tr>
                                    <td class="align-top">Lampiran</td>
                                    <td class="align-top">:</td>
                                    <td class="align-top">{{ $letter->attachment_text ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="align-top">Perihal</td>
                                    <td class="align-top">:</td>
                                    <td class="font-bold align-top">{{ $letter->subject }}</td>
                                </tr>
                            </table>

                            <div class="mb-6">
                                <p>Kepada Yth,</p>
                                <p class="font-bold">
                                    {{ $letter->recipient ?: '................................' }}
                                </p>
                                @if($addressType === 'place')
                                    <p>di Tempat</p>
                                @else
                                    <p>di</p>
                                    <p>{{ $fullAddress ?: '................................' }}</p>
                                @endif
                            </div>
                        @else
                            {{-- Layout centered (SK) --}}
                            <div class="text-center mt-4 mb-8">
                                <h2 class="font-bold text-xl uppercase underline decoration-2 mb-1">
                                    {{ $letter->subject ?: 'JUDUL SURAT' }}
                                </h2>
                                <p>Nomor: {{ $letter->number ?? '[Otomatis]' }}</p>
                            </div>
                        @endif

                        {{-- ISI SURAT --}}
                        <div class="flex-grow text-[12pt] leading-relaxed">
                            {!! $letter->body_html !!}
                        </div>

                        {{-- Tanda tangan --}}
                        <div class="mt-8 flex justify-end">
                            <div class="text-center min-w-[200px] relative">
                                @if($letter->template_type === 'centered' || $datePosition === 'bottom_right')
                                    <div class="mb-1">
                                        {{ $cityName }}, {{ now()->translatedFormat('d F Y') }}
                                    </div>
                                @endif

                                <p class="font-bold mb-4">Kepala Sekolah</p>

                                <div class="h-24 w-full flex items-center justify-center relative my-2">
                                    @if($hasTte)
                                        <span class="text-[10px] text-gray-600 font-sans border border-dashed border-gray-400 px-2 py-1 rounded bg-white/80">
                                            TTE terbit – lihat versi resmi dengan QR Code.
                                        </span>
                                    @else
                                        <span class="text-[10px] text-gray-400 font-sans border border-dashed border-gray-300 px-2 py-1 rounded bg-white/80">
                                            TTE akan muncul setelah surat disetujui & diarsipkan.
                                        </span>
                                    @endif
                                </div>

                                <p class="font-bold underline relative z-10">
                                    {{ $school->principal_name ?? '(Nama Kepala Sekolah)' }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
