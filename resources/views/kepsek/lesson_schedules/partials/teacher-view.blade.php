<div class="bg-white p-4 shadow-sm sm:rounded-lg">
  <div class="flex flex-wrap items-center gap-3">
    <label class="text-sm text-gray-600">Pilih Guru</label>
    <select x-model="activeTeacherId" class="rounded border-gray-300 text-sm w-72">
      @forelse ($teachers as $t)
        <option value="{{ $t->id }}">{{ $t->full_name }}</option>
      @empty
        <option value="">(Belum ada guru)</option>
      @endforelse
    </select>
    <p class="text-sm text-gray-600 ml-auto">Tampilan jadwal guru (readonly)</p>
  </div>
</div>

<div class="bg-white shadow-sm sm:rounded-lg p-4 mt-4">
  <div class="grid grid-cols-12 gap-4">
    <aside class="col-span-12 lg:col-span-3 lg:sticky lg:top-4 self-start">
      <h3 class="text-sm font-semibold mb-2">Mapel & Kelas Guru</h3>
      <div id="kepsek-teacher-panel" class="space-y-2 text-sm"></div>
    </aside>
    <section class="col-span-12 lg:col-span-9 overflow-x-auto">
      <div id="kepsek-teacher-grid">
        <p class="text-gray-500 text-sm">Memuat jadwal guru…</p>
      </div>
    </section>
  </div>
</div>
