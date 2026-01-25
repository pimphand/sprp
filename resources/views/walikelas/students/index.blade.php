<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Siswa Kelas Anda</h2>
</x-slot>

<div class="space-y-8">
  <div class="bg-white shadow-sm sm:rounded-lg">
    <div class="pt-0 px-4 sm:px-6 pb-6 text-gray-900">
      {{-- Flash Message --}}
      @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded my-4 text-sm">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded my-4 text-sm">{{ session('error') }}</div>
      @endif

      {{-- Filter + Actions --}}
      <div class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-gray-200 py-3 mb-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
          <form id="filterForm" method="GET" action="{{ route('walikelas.students.index') }}" class="flex w-full md:w-auto items-center gap-2">
            <input id="searchInput" type="text" name="search" value="{{ request('search') }}"
              placeholder="Cari NIS atau Nama..." class="flex-1 rounded-md border-gray-300 shadow-sm text-sm w-full md:w-64">
          </form>

          <div class="flex flex-wrap items-center gap-2">
            <a id="btnDownload" href="{{ route('walikelas.students.export.excel', request()->query()) }}" target="_blank"
              class="px-3 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700">Download Excel</a>

            <a id="btnShow" href="#"
              class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 opacity-50 pointer-events-none"
              aria-disabled="true">Lihat Data</a>
          </div>
        </div>
      </div>

      {{-- Tabel/Desktop --}}
      <div class="hidden md:block mt-2 overflow-x-auto border rounded-lg">
        <table class="min-w-full bg-white text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="py-2 px-4 text-left">NIS</th>
              <th class="py-2 px-4 text-left">Nama Lengkap</th>
              <th class="py-2 px-4 text-left">Tempat, Tgl Lahir</th>
              <th class="py-2 px-4 text-left">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @forelse ($enrollments as $enrollment)
              @if ($enrollment->student)
              <tr class="student-row hover:bg-blue-50 cursor-pointer"
                  data-show-url="{{ route('walikelas.students.show', $enrollment->student) }}">
                <td class="py-2 px-4">{{ $enrollment->student->nis }}</td>
                <td class="py-2 px-4">
                  <div class="font-medium">{{ $enrollment->student->full_name }}</div>
                  <div class="text-xs text-gray-500">{{ $enrollment->student->gender=='L'?'Laki-laki':'Perempuan' }}</div>
                </td>
                <td class="py-2 px-4">
                  {{ $enrollment->student->birth_place }},
                  {{ \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') }}
                </td>
                <td class="py-2 px-4">
                  <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                </td>
              </tr>
              @endif
            @empty
              <tr><td colspan="4" class="text-center py-4">Tidak ada data siswa di kelas Anda.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Mobile Card View --}}
      <div class="md:hidden mt-3 space-y-3">
        @forelse ($enrollments as $enrollment)
          @if ($enrollment->student)
          <div class="student-row border rounded-lg p-3 bg-white shadow-sm cursor-pointer hover:ring-2 hover:ring-blue-500"
               data-show-url="{{ route('walikelas.students.show', $enrollment->student) }}">
            <div class="flex justify-between items-center">
              <div>
                <div class="font-semibold text-gray-800">{{ $enrollment->student->full_name }}</div>
                <div class="text-xs text-gray-500">{{ $enrollment->student->nis }}</div>
              </div>
              <span class="text-[10px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full font-semibold">Aktif</span>
            </div>
            <div class="mt-1 text-sm text-gray-700">
              {{ $enrollment->student->gender=='L'?'Laki-laki':'Perempuan' }}<br>
              {{ $enrollment->student->birth_place }},
              {{ \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') }}
            </div>
          </div>
          @endif
        @empty
          <div class="text-center text-gray-500 py-4 text-sm">Tidak ada data siswa di kelas Anda.</div>
        @endforelse
      </div>

      <div class="mt-4">{{ $enrollments->links() }}</div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const btnShow = document.getElementById('btnShow');
  const rows = document.querySelectorAll('.student-row');
  let selectedRow = null;

  const filterForm = document.getElementById('filterForm');
  const searchInput = document.getElementById('searchInput');
  let debounceTimer;

  function resetButtons() {
    btnShow.setAttribute('aria-disabled', 'true');
    btnShow.classList.add('pointer-events-none','opacity-50');
    btnShow.href = '#';
  }

  rows.forEach(row => {
    row.addEventListener('click', () => {
      if (selectedRow) selectedRow.classList.remove('bg-blue-100','ring-2','ring-blue-500');
      if (selectedRow === row) {
        selectedRow = null; resetButtons();
      } else {
        selectedRow = row;
        selectedRow.classList.add('bg-blue-100','ring-2','ring-blue-500');
        btnShow.removeAttribute('aria-disabled');
        btnShow.classList.remove('pointer-events-none','opacity-50');
        btnShow.href = selectedRow.dataset.showUrl;
      }
    });
  });

  if (filterForm) {
    searchInput.addEventListener('keyup', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => filterForm.submit(), 500);
    });
  }

  resetButtons();
});
</script>
@endpush
</x-app-layout>
