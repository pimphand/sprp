@php
    $signerTitle = $letter->signer_title ?? 'Kepala Sekolah';
    $signerName  = $letter->signer_name  ?? ($school->principal_name ?? 'Nama Kepala Sekolah');
    $nip         = $letter->signer_nip   ?? ($school->principal_nip ?? null);
@endphp

<div class="mt-3 px-4 pb-3 pt-1 border-t border-gray-200 relative text-[11pt] font-serif">

    {{-- Blok tanda tangan kanan bawah --}}
    <div class="flex justify-end mb-2 signature-block">
        <div class="text-center" style="min-width: 260px;">

            <div class="mb-1" x-show="datePosition === 'bottom_right'">
                <span x-text="cityName"></span>, <span x-text="currentDate"></span>
            </div>

            {{-- TTE Lokal / QR --}}
            <template x-if="signatureType === 'local'">
                <div>
                    <p class="mb-1">{{ $signerTitle }},</p>
                    <div class="flex flex-col items-center justify-center mt-1 mb-1">
                        <div style="width: 80px; height: 80px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; background: #f0f0f0;">
                            {!! $qrCode ?? '<span class="text-[8px] text-gray-500">QR</span>' !!}
                        </div>
                        <p class="text-[8pt] text-gray-500 italic leading-tight mt-1">
                            Ditandatangani secara elektronik
                        </p>
                    </div>
                    <p class="font-bold underline mt-0 text-sm" style="line-height:1.05;">
                        {{ $signerName }}
                    </p>
                    @if(!empty($nip) && $nip !== '-')
                        <p class="text-sm">NIP. {{ $nip }}</p>
                    @endif
                </div>
            </template>

{{-- TTE Tersertifikasi --}}
<template x-if="signatureType === 'certified'">
    <div class="tte-official-box mx-auto">
        <div class="tte-official-logo">
            @if($school->logo)
                <img src="{{ asset('storage/'.$school->logo) }}">
            @elseif($school->logo_kiri)
                <img src="{{ asset('storage/'.$school->logo_kiri) }}">
            @else
                <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">
                    LOGO
                </div>
            @endif
        </div>
        <div class="text-left flex-1">
            <div class="tte-blue-title">
                DITANDATANGANI SECARA ELEKTRONIK OLEH :
            </div>
            <div class="tte-black-role">
                {{ strtoupper($signerTitle) }}
            </div>
            <div style="height: 8px;"></div>
            <div class="tte-signer-name">{{ $signerName }}</div>
            @if(!empty($nip) && $nip !== '-')
                <div class="tte-signer-nip">NIP. {{ $nip }}</div>
            @endif
        </div>
    </div>
</template>


{{-- Tanda tangan basah -> spesimen (preview & validasi) --}}
<template x-if="signatureType === 'wet'">
    <div class="tte-official-box mx-auto">
        <div class="tte-official-logo">
            @if($school->logo)
                <img src="{{ asset('storage/'.$school->logo) }}">
            @elseif($school->logo_kiri)
                <img src="{{ asset('storage/'.$school->logo_kiri) }}">
            @else
                <div class="w-[55px] h-[55px] bg-gray-200 flex items-center justify-center text-[8px] rounded-full">
                    LOGO
                </div>
            @endif
        </div>
        <div class="text-left flex-1">
            <div class="tte-blue-title text-black">
                DITANDATANGANI SECARA MANUAL (BASAH) OLEH :
            </div>
            <div class="tte-black-role">
                {{ strtoupper($signerTitle) }}
            </div>
            <div style="height: 8px;"></div>
            <div class="tte-signer-name">{{ $signerName }}</div>
            @if(!empty($nip) && $nip !== '-')
                <div class="tte-signer-nip">NIP. {{ $nip }}</div>
            @endif
        </div>
    </div>
</template>

        </div>
    </div>

    {{-- Footer info validasi / arsip di bawah --}}
    <div class="archive-footer mt-2 pt-2 border-t border-gray-300 flex gap-3 text-[8.5pt] text-gray-700">
        {{-- TTE Tersertifikasi / Upload External --}}
        <template x-if="signatureType === 'certified'">
            <div class="flex items-start gap-3 w-full">
                <div class="archive-qr-wrapper flex-shrink-0">
                    {!! $qrCode !!}
                </div>
                <div class="flex-1 leading-tight">
                    <div class="font-bold text-gray-800">Dokumen TTE Tersertifikasi</div>
                    <div>
                        Dokumen ini telah ditandatangani menggunakan Sertifikat Elektronik.
                        Scan QR Code untuk melihat arsip digital asli dan status validasinya.
                    </div>
                    <div class="text-[7pt] text-gray-500 mt-1 font-mono break-all">
                        {{ route('public.letter.validate', $letter->validation_token ?? 'preview') }}
                    </div>
                </div>
            </div>
        </template>

        {{-- TTE Lokal --}}
        <template x-if="signatureType === 'local'">
            <div class="flex items-start gap-3 w-full">
                <div class="archive-qr-wrapper flex-shrink-0">
                    {!! $qrCode !!}
                </div>
                <div class="flex-1 leading-tight">
                    <div class="font-bold text-gray-800">Informasi Validasi Dokumen</div>
                    <div>
                        Dokumen ini telah ditandatangani secara elektronik (TTE Lokal).
                        Scan QR pada blok tanda tangan atau akses halaman validasi berikut.
                    </div>
                    <div class="text-[7pt] text-gray-500 mt-1 font-mono break-all">
                        {{ route('public.letter.validate', $letter->validation_token ?? 'preview') }}
                    </div>
                </div>
            </div>
        </template>

        {{-- Tanda tangan basah --}}
        <template x-if="signatureType === 'wet'">
            <div class="flex items-start gap-3 w-full">
                <div class="archive-qr-wrapper flex-shrink-0">
                    {!! $qrCode !!}
                </div>
                <div class="flex-1 leading-tight">
                    <div class="font-bold text-gray-800">Arsip Digital Otentik</div>
                    <div>
                        Surat ini telah ditandatangani secara langsung (basah).
                        QR Code merujuk pada arsip digital di server sekolah yang sesuai
                        dengan surat asli.
                    </div>
                    <div class="text-[7pt] text-gray-500 mt-1 font-mono break-all">
                        {{ route('public.letter.validate', $letter->validation_token ?? 'preview') }}
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
