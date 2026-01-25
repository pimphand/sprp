@php
    // ==== Ambil data jenjang dari controller ====
    $levels = $gradeLevels ?? [];
    if (empty($levels)) $levels = [7,8,9]; // fallback

    // Multi foto dari database (json)
    $multi = is_array($student->multi_photos ?? null) ? $student->multi_photos : [];

    // Cek apakah user admin
    $isAdmin = auth()->user()?->hasRole('admin_sekolah') ?? false;
@endphp

{{-- =============================
     GRUP PAS FOTO 3x4
============================= --}}
<div class="border rounded-xl p-5 bg-white shadow-sm mb-8">
    <h4 class="font-semibold text-gray-800 text-lg mb-4">Pas Foto 3x4</h4>

    {{-- ==== FOTO PROFIL (view only) ==== --}}
    <div class="border rounded-xl p-5 bg-white shadow-sm mb-6">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-semibold text-gray-800 text-lg">Foto Profil</h4>
            <span class="text-xs text-gray-500">Diunggah oleh akun siswa</span>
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
                Foto profil hanya bisa diunggah dari akun siswa. Admin hanya dapat melihat.
            </div>
        </div>
    </div>

    {{-- ==== SLOT PAS FOTO PER TINGKAT ==== --}}
    <div x-data="multiFotoHandler(@js($levels), @js($multi), {{ $isAdmin ? 'true' : 'false' }})"
         class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <template x-for="(kelas, i) in levels" :key="i">
            <div class="border rounded-lg p-4 bg-gray-50">
                <div class="flex items-center justify-between mb-2">
                    <div class="font-medium text-gray-700" x-text="'Kelas ' + kelas"></div>
                    <button type="button" @click="remove(i)"
                            x-show="isAdmin && fotos[i]?.url"
                            class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                </div>

                <template x-if="fotos[i]?.url">
                    <img :src="fotos[i].url" class="w-full aspect-[3/4] object-cover border rounded mb-2">
                </template>

                <template x-if="isAdmin">
                    <div>
                        <input type="file"
                               class="block w-full text-sm border-gray-300 rounded-md file:bg-blue-600 file:text-white file:border-none file:px-3 file:py-1.5"
                               accept="image/*" @change="handleFile($event, i)">
                        <button type="button" @click="upload(i)"
                                class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm transition w-full"
                                :disabled="fotos[i].loading">
                            <span x-show="!fotos[i].loading">Unggah</span>
                            <span x-show="fotos[i].loading" class="animate-pulse">Mengunggah...</span>
                        </button>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>

{{-- =============================
     GRUP DOKUMEN LAINNYA
============================= --}}
@php
$docs_kiri = [
    'path_akte'      => 'Akta Kelahiran',
    'path_kk'        => 'Kartu Keluarga',
    'path_kelulusan' => 'Kelulusan/Ijazah',
    'path_ket_sehat' => 'Keterangan Sehat',
];
$docs_kanan = [
    'path_kip'       => 'Kartu Indonesia Pintar (KIP)',
    'path_sktm'      => 'SKTM',
    'path_kis'       => 'Kartu Indonesia Sehat (KIS)',
    'path_bansos'    => 'Bansos Lain',
];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- KOLOM KIRI --}}
    <div class="space-y-5">
        @foreach($docs_kiri as $field => $label)
            @php $url = $student->$field ? Storage::url($student->$field) : null; @endphp
            <div x-data="up('{{ $field }}','{{ $url }}')" class="border rounded-xl p-4 bg-white shadow-sm flex flex-wrap justify-between items-center gap-4">
                <div class="flex-1">
                    <div class="font-medium text-gray-700">{{ $label }}</div>
                    <input type="file" x-ref="f" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 text-sm w-full border-gray-300 rounded-md">
                    <div class="text-xs text-gray-500">PDF/JPG/PNG maks 2MB</div>
                    <div class="h-2 bg-gray-100 rounded mt-2 overflow-hidden" x-show="p>0&&p<100">
                        <div class="h-2 bg-indigo-600" :style="`width:${p}%`"></div>
                    </div>
                    <template x-if="err"><div class="text-xs text-red-600 mt-1" x-text="err"></div></template>
                </div>
                <div class="shrink-0 flex gap-2">
                    <button type="button" @click="upload" :disabled="loading"
                        class="px-3 py-1.5 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Unggah</button>
                    <template x-if="url">
                        <div class="flex items-center gap-1">
                            <a :href="url" target="_blank" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-l text-sm">Lihat</a>
                            <button type="button" @click="hapus" class="px-3 py-1.5 bg-red-50 text-red-700 rounded-r text-sm">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        @endforeach
    </div>

    {{-- KOLOM KANAN --}}
    <div class="space-y-5">
        @foreach($docs_kanan as $field => $label)
            @php $url = $student->$field ? Storage::url($student->$field) : null; @endphp
            <div x-data="up('{{ $field }}','{{ $url }}')" class="border rounded-xl p-4 bg-white shadow-sm flex flex-wrap justify-between items-center gap-4">
                <div class="flex-1">
                    <div class="font-medium text-gray-700">{{ $label }}</div>
                    <input type="file" x-ref="f" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 text-sm w-full border-gray-300 rounded-md">
                    <div class="text-xs text-gray-500">PDF/JPG/PNG maks 2MB</div>
                    <div class="h-2 bg-gray-100 rounded mt-2 overflow-hidden" x-show="p>0&&p<100">
                        <div class="h-2 bg-indigo-600" :style="`width:${p}%`"></div>
                    </div>
                    <template x-if="err"><div class="text-xs text-red-600 mt-1" x-text="err"></div></template>
                </div>
                <div class="shrink-0 flex gap-2">
                    <button type="button" @click="upload" :disabled="loading"
                        class="px-3 py-1.5 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Unggah</button>
                    <template x-if="url">
                        <div class="flex items-center gap-1">
                            <a :href="url" target="_blank" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-l text-sm">Lihat</a>
                            <button type="button" @click="hapus" class="px-3 py-1.5 bg-red-50 text-red-700 rounded-r text-sm">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- =============================
     SCRIPT UPLOAD
============================= --}}
@once
@push('scripts')
<script>
document.addEventListener('alpine:init', () => {

  // === Multi Foto (3x4) ===
  Alpine.data('multiFotoHandler', (levels, initial = [], isAdmin = false) => ({
      levels,
      isAdmin,
      fotos: levels.map((_, i) => {
          const p = initial[i] || {};
          return { file: null, url: p.url || '', progress: 0, loading: false };
      }),

      handleFile(e, i) {
          const file = e.target.files[0];
          if (!file) return;
          if (!file.type.startsWith('image/')) return alert('File harus berupa gambar.');
          if (file.size > 2 * 1024 * 1024) return alert('Ukuran maks 2MB.');
          this.fotos[i].file = file;
          this.fotos[i].url  = URL.createObjectURL(file);
      },

      upload(i) {
          const f = this.fotos[i];
          if (!f.file) return alert('Pilih file foto terlebih dahulu.');
          f.loading = true;
          const fd = new FormData();
          fd.append('index', i);
          fd.append('file', f.file);
          fd.append('caption', this.levels[i]);
          fd.append('_token', '{{ csrf_token() }}');

          fetch(@json(route('admin.students.document.upload.multi', $student)), {
              method: 'POST',
              body: fd,
              credentials: 'include',
              headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
          .then(async r => {
              if (r.redirected) throw new Error('Session / CSRF tidak valid.');
              const res = await r.json();
              if (!res.success) throw new Error('Upload gagal.');
              this.fotos[i].url = res.url;
              alert('✅ Upload berhasil.');
          })
          .catch(e => alert('❌ ' + e.message))
          .finally(() => { f.loading = false; f.progress = 0; });
      },

      remove(i) {
          if (!confirm('Hapus foto ini?')) return;
          fetch(@json(route('admin.students.document.delete.multi', $student)), {
              method: 'DELETE',
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'X-Requested-With': 'XMLHttpRequest',
                  'Content-Type': 'application/json'
              },
              credentials: 'include',
              body: JSON.stringify({ index: i })
          })
          .then(r => { if (!r.ok) throw new Error(); this.fotos[i].url = ''; })
          .catch(() => alert('Gagal hapus foto.'));
      }
  }));

  // === Dokumen Umum ===
  Alpine.data('up', (field, initialUrl) => ({
      field, url: initialUrl || '', loading: false, err: '', p: 0,
      upload() {
          const f = this.$refs.f?.files?.[0];
          if (!f) return this.err = 'Pilih file.';
          if (f.size > 2 * 1024 * 1024) return this.err = 'Maksimal 2MB.';
          this.err = ''; this.loading = true;
          const fd = new FormData();
          fd.append('field', this.field);
          fd.append('file', f);
          fd.append('_token', '{{ csrf_token() }}');

          fetch(@json(route('admin.students.document.upload', $student)), {
              method: 'POST',
              body: fd,
              credentials: 'include',
              headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
          .then(async r => {
              if (r.redirected) throw new Error('Session / CSRF tidak valid.');
              const res = await r.json();
              if (res.url) {
                  this.url = res.url;
                  this.$refs.f.value = '';
              } else throw new Error('Gagal upload.');
          })
          .catch(e => this.err = e.message)
          .finally(() => { this.loading = false; this.p = 0; });
      },
      hapus() {
          if (!confirm('Yakin hapus berkas ini?')) return;
          fetch(@json(route('admin.students.document.delete', $student)), {
              method: 'DELETE',
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                  'X-Requested-With': 'XMLHttpRequest',
                  'Content-Type': 'application/json'
              },
              credentials: 'include',
              body: JSON.stringify({ field: this.field })
          })
          .then(r => {
              if (!r.ok) throw new Error();
              this.url = '';
          })
          .catch(() => this.err = 'Gagal menghapus berkas.');
      }
  }));
});
</script>
@endpush
@endonce
