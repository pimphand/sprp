<div class="flex items-center gap-3 pt-4">
  <label class="text-sm text-gray-600">Pilih Kelas</label>
  <select x-model="activeClassId" class="rounded border-gray-300 text-sm w-72">
    @forelse ($classes as $cls)
      <option value="{{ $cls->id }}">{{ $cls->name }}</option>
    @empty
      <option value="">(Belum ada kelas)</option>
    @endforelse
  </select>
</div>

<div class="bg-white p-4 shadow-sm sm:rounded-lg mt-4">
  <div id="kepsek-grid-wrapper" class="overflow-x-auto">
    <p class="text-gray-500 text-sm">Memuat jadwal…</p>
  </div>
</div>
