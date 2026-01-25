<x-app-layout>
  <x-slot name="header"><h2>Kalender Pendidikan</h2></x-slot>
  <div class="mb-4"><a href="{{ route('admin.attendance.calendar.create') }}" class="px-3 py-2 bg-emerald-600 text-white rounded">Tambah Event</a></div>
  @if(session('success'))<div class="mb-3 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full">
      <thead><tr class="bg-gray-50">
        <th class="px-3 py-2 text-left text-sm">Tanggal</th>
        <th class="px-3 py-2 text-left text-sm">Judul</th>
        <th class="px-3 py-2 text-left text-sm">Tipe</th>
        <th class="px-3 py-2 text-left text-sm">Libur?</th>
        <th class="px-3 py-2 text-left text-sm">Aksi</th>
      </tr></thead>
      <tbody class="divide-y">
      @forelse($events as $e)
        <tr>
          <td class="px-3 py-2 text-sm">{{ $e->start_date->format('d M Y') }}{{ $e->end_date ? ' - '.$e->end_date->format('d M Y') : '' }}</td>
          <td class="px-3 py-2 text-sm">{{ $e->title }}</td>
          <td class="px-3 py-2 text-sm">{{ $e->type }}</td>
          <td class="px-3 py-2 text-sm">{{ $e->is_day_off ? 'Ya' : 'Tidak' }}</td>
          <td class="px-3 py-2 text-sm">
            <a href="{{ route('admin.attendance.calendar.edit',$e) }}" class="text-indigo-600">Edit</a>
            <form method="POST" action="{{ route('admin.attendance.calendar.destroy',$e) }}" class="inline" onsubmit="return confirm('Hapus event?')">
              @csrf @method('DELETE')
              <button class="text-red-600 ml-2">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td class="px-3 py-3 text-sm text-gray-500" colspan="5">Belum ada event.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>
