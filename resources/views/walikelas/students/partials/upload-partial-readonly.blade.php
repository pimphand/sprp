@php
use Illuminate\Support\Facades\Storage;

// --- Data multi foto (3x4 per tingkat) dan foto profil ---
$multi = is_array($student->multi_photos ?? null) ? $student->multi_photos : [];
$profilePath = $student->profile_photo_path ?? null;
$profileUrl = $profilePath ? Storage::url($profilePath) : asset('images/avatar-placeholder.png');

// --- Dokumen umum ---
$docs = [
    'path_akte'      => 'Akta Kelahiran',
    'path_kk'        => 'Kartu Keluarga',
    'path_kelulusan' => 'Kelulusan / Ijazah',
    'path_ket_sehat' => 'Keterangan Sehat',
    'path_kip'       => 'Kartu Indonesia Pintar (KIP)',
    'path_sktm'      => 'Surat Keterangan Tidak Mampu (SKTM)',
    'path_kis'       => 'Kartu Indonesia Sehat (KIS)',
    'path_bansos'    => 'Bansos Lainnya',
];

function doc_url($path) {
    if (!$path) return null;
    $url = Storage::url($path);
    if (!preg_match('~^https?://~', $url)) {
        $url = asset('storage/' . ltrim($path, '/'));
    }
    return $url;
}

function is_image_ext($path) {
    $ext = strtolower(pathinfo($path ?? '', PATHINFO_EXTENSION));
    return in_array($ext, ['jpg','jpeg','png','webp','gif'], true);
}
@endphp

{{-- ======================================
     BAGIAN FOTO PROFIL & PAS FOTO 3x4
====================================== --}}
<div class="border rounded-xl p-5 bg-white shadow-sm mb-8">
    <h4 class="font-semibold text-gray-800 text-lg mb-4">Pas Foto 3x4</h4>

    {{-- Foto Profil --}}
    <div class="border rounded-xl p-5 bg-white shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-semibold text-gray-800 text-lg">Foto Profil</h4>
            <span class="text-xs text-gray-500">Diunggah oleh siswa</span>
        </div>
        <div class="flex items-center gap-4">
            @php
    $profileUrl = $student->user?->profile_photo_url
        ?? ($student->profile_photo_path ? Storage::url($student->profile_photo_path) : null);

    // Last-resort inline SVG (no 404 ever)
    if (!$profileUrl) {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="112" height="112" viewBox="0 0 112 112">
                  <rect width="112" height="112" fill="#eef2f7"/>
                  <circle cx="56" cy="44" r="20" fill="#cbd5e1"/>
                  <rect x="16" y="72" width="80" height="28" rx="14" fill="#cbd5e1"/>
                </svg>';
        $profileUrl = 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
@endphp

<img src="{{ $profileUrl }}" class="w-28 h-28 object-cover rounded-lg border" alt="Foto Profil">
            <div class="text-sm text-gray-500">
                Foto profil hanya dapat diunggah oleh siswa melalui akun masing-masing.
            </div>
        </div>
    </div>

    {{-- Foto 3x4 per tingkat --}}
    <div class="border rounded-xl p-5 bg-white shadow-sm">
        <h4 class="font-semibold text-gray-800 text-lg mb-4">Pas Foto 3x4 per Tingkat</h4>
        @if(!empty($multi))
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($multi as $idx => $foto)
                    @php
                        $url = $foto['url'] ?? null;
                        $caption = $foto['caption'] ?? 'Tingkat ' . ($idx + 1);
                    @endphp
                    <div class="border rounded-lg p-3 bg-gray-50">
                        <div class="font-medium text-gray-700 mb-2">{{ $caption }}</div>
                        @if($url)
                            <a href="{{ $url }}" target="_blank" class="block group">
                                <img src="{{ $url }}" alt="Pas Foto" class="w-28 h-36 object-cover rounded border group-hover:opacity-90 transition">
                            </a>
                        @else
                            <div class="text-gray-400 text-sm italic">Belum ada foto</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 italic text-sm">Belum ada pas foto yang diunggah.</p>
        @endif
    </div>
</div>

{{-- ======================================
     BAGIAN BERKAS DOKUMEN LAINNYA
====================================== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
  @foreach($docs as $field => $label)
    @php
      $hasFile = !empty($student->$field);
      $url     = $hasFile ? doc_url($student->$field) : null;
      $isImage = $hasFile ? is_image_ext($student->$field) : false;
      $ext     = $hasFile ? strtoupper(pathinfo($student->$field, PATHINFO_EXTENSION)) : null;
    @endphp

    <div class="rounded-lg border bg-white shadow-sm p-4 flex flex-col">
      <div class="flex items-start justify-between gap-2">
        <div>
          <label class="block text-sm font-semibold text-gray-700">{{ $label }}</label>
          @if($hasFile && $ext)
            <span class="ml-1 inline-flex items-center text-[10px] px-1.5 py-0.5 rounded bg-gray-100 text-gray-600 align-middle">{{ $ext }}</span>
          @endif
        </div>

        {{-- Status badge --}}
        @if($hasFile)
          <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">Tersedia</span>
        @else
          <span class="text-[11px] px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Belum ada</span>
        @endif
      </div>

      {{-- Preview (hanya untuk gambar) --}}
      @if($hasFile && $isImage)
        <div class="mt-3">
          <a href="{{ $url }}" target="_blank" class="block group">
            <img src="{{ $url }}" alt="{{ $label }}" class="h-36 w-full object-cover rounded-md border group-hover:opacity-90 transition">
          </a>
        </div>
      @endif

      {{-- Tombol lihat --}}
      <div class="mt-3">
        @if($hasFile)
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $url }}" target="_blank"
               class="inline-flex items-center gap-2 px-3 py-1.5 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13 5.828V20h-2V5.828L7.414 9.414 6 8l6-6 6 6-1.414 1.414L13 5.828z"/></svg>
              Lihat Berkas
            </a>
            <span class="text-xs text-gray-500 truncate max-w-[12rem]" title="{{ $student->$field }}">
              {{ Str::limit($student->$field, 40) }}
            </span>
          </div>
        @else
          <p class="text-gray-400 text-sm italic">Belum ada berkas diunggah.</p>
        @endif
      </div>

      {{-- Catatan --}}
      <p class="mt-2 text-[11px] text-gray-500">
        Format yang didukung: PDF/JPG/PNG. (Mode baca saja untuk wali kelas)
      </p>
    </div>
  @endforeach
</div>
