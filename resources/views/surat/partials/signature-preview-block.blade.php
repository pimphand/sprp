@php
    // Pastikan variable tersedia (fallback)
    // Variabel $school, $signerTitle, $signerName, dll diambil dari parent view (upload-pdf.blade.php)
    
    // Kita override signatureType lokal untuk partial ini sesuai parameter include
    $currentType = $signatureType; 
@endphp

{{-- BLOK SESUAI REQUEST OM --}}
<div class="flex justify-end select-none signature-block pr-0"
     style="margin-top: {{ $signatureMarginTop }}cm; margin-bottom: {{ $sigGap }}cm;">
    <div class="relative" style="min-width: 250px;">
        @if($datePosition === 'bottom_right' || $letter->template_type === 'centered')
            <div class="mb-2 text-center font-serif text-[11pt] w-full">
                <span>{{ $cityName }}</span>, <span>{{ $letter->created_at->translatedFormat('d F Y') }}</span>
            </div>
        @endif

        @if($currentType === 'tte' || $currentType === 'local')
            <div class="text-center">
                <p class="mb-1 text-sm">{{ $signerTitle }},</p>
                <div class="flex flex-col items-center justify-center mt-1 mb-1">
                    <div class="signature-qr" style="width: 80px; height: 80px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; background: #f0f0f0; overflow:hidden;">{!! $qrCode !!}</div>
                    <p class="text-[8pt] text-gray-500 italic leading-tight" style="margin-top: 0; margin-bottom: -2px; line-height: 1;">Ditandatangani secara elektronik</p>
                </div>
                <p class="font-bold underline mt-0 text-sm" style="margin-top: 0; line-height: 1.05;">{{ $signerName }}</p>
                @if(!empty($nip)) <p class="text-sm">NIP. {{ $nip }}</p> @endif
            </div>
        @elseif($currentType === 'external')
            <div class="tte-official-box">
                <div class="tte-official-logo">
                    @if($school->logo) <img src="{{ asset('storage/'.$school->logo) }}">
                    @elseif($school->logo_kiri) <img src="{{ asset('storage/'.$school->logo_kiri) }}">
                    @else <div class="w-[55px] h-[55px] bg-gray-200"></div> @endif
                </div>
                <div class="text-left flex-1">
                    <div class="tte-blue-title">DITANDATANGANI SECARA ELEKTRONIK OLEH :</div>
                    <div class="tte-black-role">{{ $signerTitle }}</div>
                    <div style="height: 8px;"></div>
                    <div class="tte-signer-name">{{ $signerName }}</div>
                    @if(!empty($nip)) <div class="tte-signer-nip">NIP. {{ $nip }}</div> @endif
                </div>
            </div>
        @elseif($currentType === 'wet')
            <div class="text-center">
                <p class="mb-1 text-sm">{{ $signerTitle }},</p>
                <div class="flex flex-col items-center justify-center mt-1 mb-1">
                    <div class="signature-qr" style="width: 80px; height: 80px;"></div>
                </div>
                <p class="font-bold underline mt-0 text-sm">{{ $signerName }}</p>
                @if(!empty($nip)) <p class="text-sm">NIP. {{ $nip }}</p> @endif
            </div>
        @endif
    </div>
</div>

{{-- FOOTER INFO (Tampil Selalu di Bawah Blok TTD pada Preview) --}}
<div class="archive-footer select-none mt-4 border-t pt-2" style="position: relative; bottom: auto; left: auto; right: auto;">
    <div class="flex items-start gap-4">
        <div class="archive-qr-wrapper flex-shrink-0" style="background:white; overflow:hidden; width: 70px; height: 70px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center;">{!! $qrCode !!}</div>
        <div class="flex-1">
            @if($currentType === 'external')
            <div class="text-[9pt] text-black leading-snug mt-0">
                Dokumen ini telah ditandatangani menggunakan
                <strong>Sertifikat Elektronik</strong>.<br>
                Scan QR Code di samping untuk melihat arsip digital asli di server sekolah.
            </div>
            <div class="text-[8pt] text-gray-500 mt-1 leading-tight">
                Halaman validasi dokumen ini dapat diakses melalui:<br>
            </div>
            @elseif($currentType === 'tte' || $currentType === 'local')
            <div class="text-[9pt] font-bold text-gray-800">
                Informasi Validasi Dokumen
            </div>
            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                Dokumen ini telah ditandatangani secara elektronik (<strong>TTE Lokal</strong>).
                Untuk memverifikasi keaslian dan integritas dokumen, lakukan pemindaian
                QR Code pada blok tanda tangan atau kunjungi halaman validasi berikut:
            </div>
            @elseif($currentType === 'wet')
            <div class="text-[9pt] font-bold text-gray-800">
                Arsip Digital Otentik
            </div>
            <div class="text-[8pt] text-gray-600 leading-tight mt-1">
                Surat ini telah ditandatangani secara langsung (basah). QR Code di samping
                merujuk pada arsip digital di server sekolah yang sesuai dan otentik dengan
                surat aslinya. Atau dapat diakses melalui link di bawah ini :
            </div>
            @endif
            <div class="text-[7pt] text-gray-400 mt-1 font-mono break-all">{{ route('public.letter.validate', 'preview-token') }}</div>
        </div>
    </div>
</div>