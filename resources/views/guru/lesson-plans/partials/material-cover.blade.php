@php
    $plan = $material->plan;
    $school = $plan?->school;
    $schoolName = $school?->name ?? 'Sekolah';
    $teacherName = $plan?->employee?->full_name ?? $plan?->employee?->user?->name ?? 'Guru';
    $subjectName = $plan?->subject?->name ?? $plan?->classSubject?->subject?->name ?? '-';
    $yearLabel = $plan?->academicYear?->name ?? optional($plan?->created_at)->format('Y');
    $logoLeft = $school?->logoLeftDataUri();
    $logoRight = $school?->logoRightDataUri();
    $npsn = $school?->npsn ?? '-';
    $coverStyle = $material->cover_style ?: 'classic';
    $allowedStyles = ['classic', 'center_logo', 'minimal', 'sunrise', 'ocean'];
    if (!in_array($coverStyle, $allowedStyles, true)) {
        $coverStyle = 'classic';
    }
    $coverStyleClass = str_replace('_', '-', $coverStyle);
    $centerLogo = $logoLeft ?: $logoRight;
@endphp

<div class="module-cover-wrapper">
    <section class="module-cover module-cover--{{ $coverStyleClass }}">
        <div class="cover-orb cover-orb--one" aria-hidden="true"></div>
        <div class="cover-orb cover-orb--two" aria-hidden="true"></div>

        <div class="cover-top">
            <div class="cover-logo cover-logo--side">
                @if($logoLeft)
                    <img src="{{ $logoLeft }}" alt="Logo sekolah">
                @else
                    <div class="cover-logo-placeholder">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($schoolName, 0, 1)) }}
                    </div>
                @endif
            </div>
            <div class="cover-school">
                <div class="cover-school-name">{{ $schoolName }}</div>
                <div class="cover-school-tag">MODUL AJAR</div>
            </div>
            @if($logoRight)
                <div class="cover-logo cover-logo--side">
                    <img src="{{ $logoRight }}" alt="Logo sekolah">
                </div>
            @else
                <div class="cover-logo cover-logo--spacer cover-logo--side" aria-hidden="true"></div>
            @endif
        </div>

        <div class="cover-center-logo" aria-hidden="{{ $coverStyle === 'center_logo' ? 'false' : 'true' }}">
            <div class="cover-logo cover-logo--center">
                @if($centerLogo)
                    <img src="{{ $centerLogo }}" alt="Logo sekolah">
                @else
                    <div class="cover-logo-placeholder">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($schoolName, 0, 1)) }}
                    </div>
                @endif
            </div>
        </div>

        <div class="cover-body">
            <div class="cover-kicker">MODUL AJAR</div>
            <h1 class="cover-title">{{ $material->title }}</h1>
            <p class="cover-subject">{{ $subjectName }}</p>
            <div class="cover-divider"></div>
            <div class="cover-meta">
                <div class="cover-meta-row">
                    <span class="cover-meta-label">Nama Guru</span>
                    <span class="cover-meta-value">{{ $teacherName }}</span>
                </div>
                <div class="cover-meta-row">
                    <span class="cover-meta-label">Nama Mata Pelajaran</span>
                    <span class="cover-meta-value">{{ $subjectName }}</span>
                </div>
                <div class="cover-meta-row">
                    <span class="cover-meta-label">NPSN</span>
                    <span class="cover-meta-value">{{ $npsn ?: '-' }}</span>
                </div>
                <div class="cover-meta-row">
                    <span class="cover-meta-label">Materi Pokok</span>
                    <span class="cover-meta-value">{{ $material->title }}</span>
                </div>
                <div class="cover-meta-row">
                    <span class="cover-meta-label">Tahun Penyusunan</span>
                    <span class="cover-meta-value">{{ $yearLabel }}</span>
                </div>
            </div>
        </div>

        <div class="cover-footer">
            <span>{{ $schoolName }}</span>
            <span class="cover-dot" aria-hidden="true"></span>
            <span>{{ $yearLabel }}</span>
        </div>
    </section>
</div>
