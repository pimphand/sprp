<x-app-layout>
  <x-slot name="header"><h2>Pengaturan Jam Masuk/Pulang</h2></x-slot>
  <div class="bg-white p-6 rounded shadow">
    @if(session('success'))<div class="mb-3 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
    <form method="POST" action="{{ route('admin.attendance.policy.update') }}">
      @csrf @method('PUT')
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm mb-1">Mode</label>
          <select name="mode" class="border rounded w-full">
            <option value="fixed" {{ $policy->mode==='fixed'?'selected':'' }}>Tetap (satu jam untuk seluruh sekolah)</option>
            <option value="by_schedule" {{ $policy->mode==='by_schedule'?'selected':'' }}>Ikuti Jadwal Pelajaran</option>
          </select>
        </div>
        <div>
          <label class="block text-sm mb-1">Jam Masuk (HH:MM)</label>
          <input type="time" name="start" value="{{ old('start',$policy->start) }}" class="border rounded w-full">
        </div>
        <div>
          <label class="block text-sm mb-1">Jam Pulang (HH:MM)</label>
          <input type="time" name="end" value="{{ old('end',$policy->end) }}" class="border rounded w-full">
        </div>
        <div>
          <label class="block text-sm mb-1">Toleransi Telat (menit)</label>
          <input type="number" min="0" name="tol_in" value="{{ old('tol_in',$policy->tol_in) }}" class="border rounded w-full">
        </div>
        <div>
          <label class="block text-sm mb-1">Toleransi Pulang Cepat (menit)</label>
          <input type="number" min="0" name="tol_out" value="{{ old('tol_out',$policy->tol_out) }}" class="border rounded w-full">
        </div>
        <div class="flex items-center gap-2">
          <input type="checkbox" name="saturday_is_schoolday" value="1" {{ $policy->saturday_is_schoolday?'checked':'' }}>
          <span>Sabtu hari sekolah</span>
        </div>
      </div>
      <div class="mt-4">
        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
      </div>
    </form>
  </div>
</x-app-layout>
