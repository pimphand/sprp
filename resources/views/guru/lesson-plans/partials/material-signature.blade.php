@php
    $plan = $material->plan;
    $school = $plan?->school;
    $teacher = $plan?->employee;

    $formatName = function ($prefix, $name, $suffix) {
        $parts = array_filter([
            trim((string) $prefix),
            trim((string) $name),
            trim((string) $suffix),
        ], fn ($value) => $value !== '');
        return trim(implode(' ', $parts));
    };

    $teacherName = $formatName(
        $teacher?->title_prefix,
        $teacher?->full_name ?? $teacher?->user?->name,
        $teacher?->title_suffix
    );
    $teacherName = $teacherName !== '' ? $teacherName : ($teacher?->user?->name ?? 'Guru');
    $resolveId = function ($nipRaw, $nuptkRaw) {
        $nip = trim((string) $nipRaw);
        if (in_array($nip, ['-', '0', ''], true)) {
            $nip = '';
        }

        $nuptk = trim((string) $nuptkRaw);
        if (in_array($nuptk, ['-', '0', ''], true)) {
            $nuptk = '';
        }

        if ($nip !== '') {
            return ['NIP', $nip];
        }
        if ($nuptk !== '') {
            return ['NUPTK', $nuptk];
        }
        return [null, null];
    };

    [$teacherIdLabel, $teacherIdValue] = $resolveId(
        $teacher?->nip ?? null,
        $teacher?->nuptk ?? null
    );

    $principalEmployee = $school?->currentPrincipal();
    $principalName = $formatName(
        $principalEmployee?->title_prefix,
        $principalEmployee?->full_name,
        $principalEmployee?->title_suffix
    );
    $principalName = $principalName !== '' ? $principalName : ($school?->principal_name ?? 'Kepala Sekolah');
    [$principalIdLabel, $principalIdValue] = $resolveId(
        $school?->principal_nip ?? $principalEmployee?->nip ?? null,
        $principalEmployee?->nuptk ?? null
    );

    $cityName = $school?->address_line_2 ?? $school?->name ?? 'Kota';
    $dateSource = ($material->status ?? null) === 'approved'
        ? ($plan?->approved_at ?? $material->updated_at ?? now())
        : ($material->updated_at ?? now());
    $signatureDate = $dateSource?->locale('id')->translatedFormat('d F Y') ?? now()->locale('id')->translatedFormat('d F Y');

    $isApproved = ($material->status ?? null) === 'approved';
    $validationUrl = $isApproved ? route('public.lesson-plans.validate', $material->id) : null;
    $qrCodeSvg = null;
    if ($isApproved && empty($pdfQrPng)) {
        $qrCodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->margin(0)->generate($validationUrl);
    }
    $logoSpesimen = $school?->logo ?? $school?->logo_kiri ?? $school?->logo_kanan ?? null;
    $logoSpesimenUri = $pdfLogoUri ?? null;
    if (!$logoSpesimenUri && $logoSpesimen) {
        $logoSpesimenUri = asset('storage/'.$logoSpesimen);
    }
    $signatureMode = $signatureMode ?? 'specimen';
@endphp

<div class="module-signature">
    <div class="module-signature-date">
        {{ $cityName }}, {{ $signatureDate }}
    </div>
    @if($signatureMode === 'blank')
        <div class="module-signature-grid module-signature-grid--blank">
            <div class="module-signature-card">
                <div class="module-signature-blank">
                    <div class="module-signature-role">Kepala Sekolah</div>
                    <div class="module-signature-box"></div>
                    <div class="module-signature-name">{{ $principalName }}</div>
                    @if($principalIdValue)
                        <div class="module-signature-nip">{{ $principalIdLabel }}. {{ $principalIdValue }}</div>
                    @endif
                </div>
            </div>
            <div class="module-signature-card">
                <div class="module-signature-blank">
                    <div class="module-signature-role">Guru Mata Pelajaran</div>
                    <div class="module-signature-box"></div>
                    <div class="module-signature-name">{{ $teacherName }}</div>
                    @if($teacherIdValue)
                        <div class="module-signature-nip">{{ $teacherIdLabel }}. {{ $teacherIdValue }}</div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="module-signature-grid">
            <div class="module-signature-card">
                <div class="module-signature-specimen">
                    <div class="module-signature-logo">
                        @if($logoSpesimenUri)
                            <img src="{{ $logoSpesimenUri }}" alt="Logo Sekolah">
                        @else
                            <div class="module-signature-logo-placeholder">S</div>
                        @endif
                    </div>
                    <div class="module-signature-info">
                        <div class="module-signature-title">DITANDATANGANI SECARA LANGSUNG OLEH:</div>
                        <div class="module-signature-role">Kepala Sekolah</div>
                        <div class="module-signature-note">Tanda tangan basah (spesimen)</div>
                        <div class="module-signature-name">{{ $principalName }}</div>
                        @if($principalIdValue)
                            <div class="module-signature-nip">{{ $principalIdLabel }}. {{ $principalIdValue }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="module-signature-card">
                <div class="module-signature-specimen">
                    <div class="module-signature-logo">
                        @if($logoSpesimenUri)
                            <img src="{{ $logoSpesimenUri }}" alt="Logo Sekolah">
                        @else
                            <div class="module-signature-logo-placeholder">S</div>
                        @endif
                    </div>
                    <div class="module-signature-info">
                        <div class="module-signature-title">DITANDATANGANI SECARA LANGSUNG OLEH:</div>
                        <div class="module-signature-role">Guru Mata Pelajaran</div>
                        <div class="module-signature-note">Tanda tangan basah (spesimen)</div>
                        <div class="module-signature-name">{{ $teacherName }}</div>
                        @if($teacherIdValue)
                            <div class="module-signature-nip">{{ $teacherIdLabel }}. {{ $teacherIdValue }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@if($isApproved)
    <div class="module-validation-footer">
        <div class="archive-qr-wrapper">
            @if(!empty($pdfQrPng))
                <img src="{{ $pdfQrPng }}" alt="QR Validasi">
            @else
                {!! $qrCodeSvg !!}
            @endif
        </div>
        <div class="module-validation-info">
            <div class="module-validation-title">Validasi Modul</div>
            <div class="module-validation-text">
                Modul ini sudah disetujui kepala sekolah dan dapat diverifikasi secara publik.
            </div>
            <div class="module-validation-link">
                Link validasi: <a href="{{ $validationUrl }}" target="_blank" rel="noopener noreferrer">{{ $validationUrl }}</a>
            </div>
            <div class="module-validation-note">
                Pindai QR code atau buka link untuk melihat profil sekolah dan metadata modul.
            </div>
        </div>
    </div>
@endif
