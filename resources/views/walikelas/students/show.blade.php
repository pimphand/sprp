@php
$periodics = $periodics ?? collect();
$educations = ['Tidak Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','D1','D2','D3','D4','S1','S2','S3'];
$residence_options = ['Dengan Orang Tua','Dengan Wali','Pesantren','Panti Asuhan','Lainnya'];
$transport_options = ['Jalan Kaki','Ojek','Angkutan Umum','Sepeda Motor','Sepeda','Ikut Teman','Lainnya'];
@endphp

<x-app-layout>
<x-slot name="header">
  <h2 class="font-semibold text-xl text-gray-800">Detail Data Siswa</h2>
</x-slot>

<div x-data="{ tab: 'bio' }" class="space-y-6">

  {{-- NAV TAB (sticky & scrollable) --}}
  <div class="bg-white shadow sm:rounded-lg">
    <div class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-gray-200">
      <nav class="-mb-px flex overflow-x-auto no-scrollbar text-sm font-medium">
        <button @click="tab='bio'"      :class="tab==='bio'?'text-indigo-700 border-indigo-600':'text-gray-600'"      class="flex-shrink-0 px-4 py-3 border-b-2 whitespace-nowrap">Biodata</button>
        <button @click="tab='parents'"  :class="tab==='parents'?'text-indigo-700 border-indigo-600':'text-gray-600'"  class="flex-shrink-0 px-4 py-3 border-b-2 whitespace-nowrap">Data Orang Tua</button>
        <button @click="tab='school'"   :class="tab==='school'?'text-indigo-700 border-indigo-600':'text-gray-600'"   class="flex-shrink-0 px-4 py-3 border-b-2 whitespace-nowrap">Sekolah Asal</button>
        <button @click="tab='upload'"   :class="tab==='upload'?'text-indigo-700 border-indigo-600':'text-gray-600'"   class="flex-shrink-0 px-4 py-3 border-b-2 whitespace-nowrap">Berkas</button>
        <button @click="tab='periodic'" :class="tab==='periodic'?'text-indigo-700 border-indigo-600':'text-gray-600'" class="flex-shrink-0 px-4 py-3 border-b-2 whitespace-nowrap">Data Periodik</button>
      </nav>
    </div>

    <div class="p-4 sm:p-6">

    {{-- ==================== BIODATA ==================== --}}
    <div x-show="tab==='bio'" x-transition class="space-y-5">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-6 gap-y-4">

        {{-- Baris 1 --}}
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">
              Kelas (TA {{ $activeYear?->name ?? '-' }})
          </label>
          <input type="text" value="{{ $className }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">NIS</label>
          <input value="{{ $student->nis }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">NISN</label>
          <input value="{{ $student->nisn }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">No Akte</label>
          <input value="{{ $student->no_akte }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>

        {{-- Baris 2 --}}
        <div class="lg:col-span-6">
          <label class="block text-xs font-semibold text-gray-600">Nama Lengkap</label>
          <input value="{{ $student->full_name }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">NIK</label>
          <input value="{{ $student->nik }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">No KK</label>
          <input value="{{ $student->kk_number }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>

        {{-- Baris 3 --}}
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">Tempat Lahir</label>
          <input value="{{ $student->birth_place }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">Tanggal Lahir</label>
          <input value="{{ optional($student->birth_date)->format('d-m-Y') }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">Agama</label>
          <input value="{{ $student->religion }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-3">
          <label class="block text-xs font-semibold text-gray-600">Jenis Kelamin</label>
          <input value="{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>

        {{-- Baris 4: Alamat lengkap --}}
        <div class="lg:col-span-12 mt-2 pt-3 border-t">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Lengkap</label>
          <textarea rows="2" class="w-full rounded-md border-gray-200 bg-gray-50 whitespace-normal break-words" disabled>{{ trim($student->address) }}, RT {{ $student->rt }} / RW {{ $student->rw }}, {{ optional($student->village)->name }}, {{ optional($student->district)->name }}, {{ optional($student->regency)->name }}, {{ optional($student->province)->name }} ({{ $student->postal_code }})</textarea>

          {{-- Peta Lokasi tanpa API key --}}
          @if($student->lat && $student->lng)
            <div class="mt-3 space-y-1">
              <iframe
                width="100%" height="200"
                style="border:0;"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q={{ $student->lat }},{{ $student->lng }}&z=16&output=embed">
              </iframe>
              <a href="https://maps.google.com/?q={{ $student->lat }},{{ $student->lng }}"
                target="_blank"
                class="inline-flex items-center text-sm text-indigo-600 hover:underline">
                <span class="mr-1">📍</span> Lihat di Google Maps ({{ $student->lat }}, {{ $student->lng }})
              </a>
            </div>
          @else
            <p class="text-xs text-gray-500 italic mt-1">Koordinat belum tersedia.</p>
          @endif
        </div>

        {{-- Baris 5 --}}
        <div class="lg:col-span-4">
          <label class="block text-xs font-semibold text-gray-600">Jenis Tinggal</label>
          <input type="text" value="{{ $residence }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-4">
          <label class="block text-xs font-semibold text-gray-600">Transportasi</label>
          <input value="{{ $student->transport_mode ?? '-' }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-4">
          <label class="block text-xs font-semibold text-gray-600">Anak Ke</label>
          <input value="{{ $student->birth_order ?? '-' }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>

        {{-- Baris 6 --}}
        <div class="lg:col-span-6">
          <label class="block text-xs font-semibold text-gray-600">Email</label>
          <input value="{{ $student->email }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>
        <div class="lg:col-span-6">
          <label class="block text-xs font-semibold text-gray-600">Nomor HP</label>
          <input value="{{ $student->phone_number }}" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>
        </div>

      </div>
    </div>


      {{-- ==================== DATA ORANG TUA ==================== --}}
      <div x-show="tab==='parents'" x-transition class="space-y-6">
        {{-- Ayah --}}
        <div>
          <h3 class="font-semibold text-gray-700 border-b pb-2">Data Ayah</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
            <div>
              <label class="block text-xs font-semibold text-gray-600">Nama Ayah</label>
              <input value="{{ $student->father_name }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">NIK Ayah</label>
              <input value="{{ $student->father_nik }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Tahun Lahir Ayah</label>
              <input value="{{ $student->father_birth_year }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Pendidikan Ayah</label>
              <input value="{{ $student->father_education }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Pekerjaan Ayah</label>
              <input value="{{ $student->father_occupation }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Penghasilan Ayah</label>
              <input value="{{ $student->father_income }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">No HP Ayah</label>
              <input value="{{ $student->father_phone }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
          </div>
        </div>

        {{-- Ibu --}}
        <div>
          <h3 class="font-semibold text-gray-700 border-b pb-2">Data Ibu</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
            <div>
              <label class="block text-xs font-semibold text-gray-600">Nama Ibu</label>
              <input value="{{ $student->mother_name }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">NIK Ibu</label>
              <input value="{{ $student->mother_nik }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Tahun Lahir Ibu</label>
              <input value="{{ $student->mother_birth_year }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Pendidikan Ibu</label>
              <input value="{{ $student->mother_education }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Pekerjaan Ibu</label>
              <input value="{{ $student->mother_occupation }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Penghasilan Ibu</label>
              <input value="{{ $student->mother_income }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">No HP Ibu</label>
              <input value="{{ $student->mother_phone }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
          </div>
        </div>

        {{-- Wali (opsional) --}}
        @if($student->guardian_name)
        <div>
          <h3 class="font-semibold text-gray-700 border-b pb-2">Data Wali</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-3">
            <div>
              <label class="block text-xs font-semibold text-gray-600">Nama Wali</label>
              <input value="{{ $student->guardian_name }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Hubungan dengan Wali</label>
              <input value="{{ $student->guardian_relation }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Pekerjaan Wali</label>
              <input value="{{ $student->guardian_occupation }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">Penghasilan Wali</label>
              <input value="{{ $student->guardian_income }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-600">No HP Wali</label>
              <input value="{{ $student->guardian_phone }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
            </div>
          </div>
        </div>
        @endif
        {{-- =======================
            Alamat Orang Tua
        ======================= --}}
        @if(!$student->parent_address_same_as_student)
        <div class="mt-4 space-y-3">
            <label class="block text-xs font-semibold text-gray-700">Alamat Orang Tua</label>

            <textarea rows="2" class="w-full rounded-md border-gray-200 bg-gray-50" disabled>{{ 
                trim(
                    ($student->parent_address ?? '-') .
                    ' RT ' . ($student->parent_rt ?? '-') .
                    ' / RW ' . ($student->parent_rw ?? '-') . ', ' .
                    ($student->parentVillage?->name ?? '') . ', ' .
                    ($student->parentDistrict?->name ?? '') . ', ' .
                    ($student->parentRegency?->name ?? '') . ', ' .
                    ($student->parentProvince?->name ?? '')
                )
            }}</textarea>
        </div>
        @else
        <p class="text-sm text-gray-600 italic mt-2">
            Alamat orang tua sama dengan alamat siswa.
        </p>
        @endif

      </div>

      {{-- ==================== SEKOLAH ASAL ==================== --}}
      <div x-show="tab==='school'" x-transition class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-gray-600">Nama Sekolah</label>
            <input value="{{ $student->source_school_name }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
          </div>
          <div>
            <label class="block text-xs font-semibold text-gray-600">NPSN</label>
            <input value="{{ $student->source_school_npsn }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
          </div>
          <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-600">Nomor Ijazah</label>
            <input value="{{ $student->no_ijazah }}" class="border-gray-200 rounded-md bg-gray-50 w-full" disabled>
          </div>
        </div>
      </div>

      {{-- ==================== BERKAS ==================== --}}
      <div x-show="tab==='upload'" x-transition>
        {{-- partial ini biasanya sudah tampilkan label masing-masing; biarkan readonly via script di bawah --}}
        @include('walikelas.students.partials.upload-partial-readonly', ['student' => $student])
      </div>

      {{-- ==================== DATA PERIODIK ==================== --}}
      <div x-show="tab==='periodic'" x-transition class="space-y-3">
        <div class="overflow-x-auto">
          <table class="min-w-full text-xs sm:text-sm border rounded">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-3 py-2 text-left">TA</th>
                <th class="px-3 py-2">Smt</th>
                <th class="px-3 py-2">Tanggal</th>
                <th class="px-3 py-2">Tinggi</th>
                <th class="px-3 py-2">Berat</th>
                <th class="px-3 py-2">Lingkar</th>
                <th class="px-3 py-2">Saudara</th>
                <th class="px-3 py-2">Jarak</th>
                <th class="px-3 py-2">Hobi</th>
                <th class="px-3 py-2">Cita-cita</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              @forelse($periodics as $p)
              <tr>
                <td class="px-3 py-1">{{ $p->academicYear->name }}</td>
                <td class="px-3 py-1 text-center">{{ $p->semester }}</td>
                <td class="px-3 py-1">{{ \Carbon\Carbon::parse($p->fill_date)->format('d/m/Y') }}</td>
                <td class="px-3 py-1 text-center">{{ $p->height }}</td>
                <td class="px-3 py-1 text-center">{{ $p->weight }}</td>
                <td class="px-3 py-1 text-center">{{ $p->head_circumference }}</td>
                <td class="px-3 py-1 text-center">{{ $p->siblings_count }}</td>
                <td class="px-3 py-1">{{ $p->distance_to_school }}</td>
                <td class="px-3 py-1">{{ $p->hobby }}</td>
                <td class="px-3 py-1">{{ $p->ambition }}</td>
              </tr>
              @empty
              <tr><td colspan="10" class="text-center text-gray-500 py-3">Belum ada data periodik.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Tombol Kembali --}}
      <div class="mt-6 border-t pt-4">
        <a href="{{ route('walikelas.students.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md text-sm">← Kembali ke Daftar Siswa</a>
      </div>
    </div>
  </div>
</div>

{{-- Auto-readonly untuk semua input/select/textarea --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input, select, textarea').forEach(el => {
    el.setAttribute('disabled', true);
    el.classList.add('bg-gray-50');
  });
  // Jika di partial upload ada tombol aksi, nonaktifkan
  document.querySelectorAll('button[type="submit"], form button').forEach(b => b.setAttribute('disabled', true));
});
</script>

<style>
/* sembunyikan scroll bar tab di HP tapi tetap bisa geser */
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</x-app-layout>
