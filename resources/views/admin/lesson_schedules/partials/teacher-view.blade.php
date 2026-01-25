<!-- Toolbar atas -->
<div class="bg-white p-4 shadow-sm sm:rounded-lg">
  <div class="flex flex-wrap items-center gap-3">
    <label class="text-sm text-gray-600">Pilih Guru</label>
    <select x-model="activeTeacherId" class="rounded border-gray-300 text-sm w-72">
      @foreach ($teachers as $t)
        <option value="{{ $t->id }}">{{ $t->full_name }}</option>
      @endforeach
    </select>
    {{-- Info Tanggal Efektif Jadwal --}}
@if(!empty($scheduleSet->effective_start_date))
  <div class="text-center text-sm text-gray-600 font-medium mt-1 mb-2">
    Jadwal mulai efektif tanggal
    <span class="font-semibold text-gray-800">
      {{ \Carbon\Carbon::parse($scheduleSet->effective_start_date)->isoFormat('dddd, D MMMM Y') }}
    </span>
  </div>
@else
  <div class="text-center text-sm text-gray-500 italic mt-1 mb-2">
    Jadwal belum dipublikasikan.
  </div>
@endif



<p class="text-sm text-gray-600 ml-auto">Tampilan jadwal guru (baca saja)</p>
  </div>
</div>

<!-- KONTEN: 2 kolom; otomatis menumpuk di mobile -->
<div class="bg-white shadow-sm sm:rounded-lg p-4 mt-4">
  <div class="grid grid-cols-12 gap-4">
    <!-- KIRI -->
    <aside class="col-span-12 lg:col-span-3 lg:sticky lg:top-4 self-start">
      <h3 class="text-sm font-semibold mb-2">Mapel & Kelas Guru</h3>
      <div id="teacher-panel" class="space-y-2 text-sm"></div>
    </aside>

    <!-- KANAN -->
    <section class="col-span-12 lg:col-span-9 overflow-x-auto">
      <div id="teacher-schedule-grid">
        <p class="text-gray-500 text-sm">Memuat jadwal guru…</p>
      </div>
    </section>
  </div>
</div>
 