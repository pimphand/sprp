<x-app-layout>
  @php
    $caseRoutePrefix = $caseRoutePrefix ?? 'walikelas.cases';
    $scopeLabel = $scopeLabel ?? ($homeroomClass->name ?? 'Kelas');
    $showVisits = $showVisits ?? true;
    $showClassColumn = $showClassColumn ?? false;
    $classMap = $classMap ?? [];
  @endphp
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Catatan Kasus Siswa: {{ $scopeLabel }}
    </h2>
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

        {{-- Sticky Filter + Actions --}}
        <div class="sticky top-0 z-10 bg-white/95 backdrop-blur border-b border-gray-200 py-3 mb-4">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

            {{-- Pencarian --}}
            <form id="filterForm" method="GET" action="{{ route($caseRoutePrefix . '.index') }}" 
                  class="flex w-full md:w-auto items-center gap-2">
              <input id="searchInput" type="text" name="q" value="{{ request('q') }}"
                placeholder="Cari Nama / NIS..." 
                class="flex-1 rounded-md border-gray-300 shadow-sm text-sm w-full md:w-64">
            </form>

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap items-center gap-2">
              <a id="btnKasus" href="#"
                class="px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 opacity-50 pointer-events-none"
                aria-disabled="true">Kasus</a>

              @if($showVisits)
                <a id="btnKunjungan" href="#"
                  class="px-3 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 opacity-50 pointer-events-none"
                  aria-disabled="true">Kunjungan</a>
              @endif
            </div>
          </div>
        </div>

        {{-- Tabel/Desktop --}}
        <div class="hidden md:block mt-2 overflow-x-auto border rounded-lg">
          <table class="min-w-full bg-white text-sm">
            <thead class="bg-gray-100">
              <tr>
                <th class="py-2 px-4 text-left">No</th>
                <th class="py-2 px-4 text-left">Nama Siswa</th>
                <th class="py-2 px-4 text-left">NIS</th>
                @if($showClassColumn)
                  <th class="py-2 px-4 text-left">Kelas</th>
                @endif
                <th class="py-2 px-4 text-center">Jml. Kasus</th>
                <th class="py-2 px-4 text-center">Jml. Kunjungan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              @forelse ($students as $student)
                <tr class="student-row hover:bg-blue-50 cursor-pointer"
                    data-kasus-url="{{ route($caseRoutePrefix . '.show', $student) }}"
                    @if($showVisits) data-kunjungan-url="{{ route('walikelas.students.visits.show', $student) }}" @endif>
                  <td class="py-2 px-4">{{ $loop->iteration + $students->firstItem() - 1 }}</td>
                  <td class="py-2 px-4">{{ $student->full_name }}</td>
                  <td class="py-2 px-4">{{ $student->nis }}</td>
                  @if($showClassColumn)
                    <td class="py-2 px-4">{{ $classMap[$student->id] ?? '-' }}</td>
                  @endif
                  <td class="py-2 px-4 text-center">{{ $student->cases_count }}</td>
                  <td class="py-2 px-4 text-center">{{ $student->home_visits_count }}</td>
                </tr>
              @empty
                <tr><td colspan="{{ $showClassColumn ? 6 : 5 }}" class="text-center py-4">Tidak ada data siswa.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Mobile Card View --}}
        <div class="md:hidden mt-3 space-y-3">
          @forelse ($students as $student)
            <div class="student-row border rounded-lg p-3 bg-white shadow-sm cursor-pointer hover:ring-2 hover:ring-blue-500"
                 data-kasus-url="{{ route($caseRoutePrefix . '.show', $student) }}"
                 @if($showVisits) data-kunjungan-url="{{ route('walikelas.students.visits.show', $student) }}" @endif>
              <div class="flex justify-between items-center">
                <div>
                  <div class="font-semibold text-gray-800">{{ $student->full_name }}</div>
                  <div class="text-xs text-gray-500">{{ $student->nis }}</div>
                  @if($showClassColumn)
                    <div class="text-xs text-gray-500">Kelas: {{ $classMap[$student->id] ?? '-' }}</div>
                  @endif
                </div>
                <span class="text-[10px] px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full font-semibold">Kasus: {{ $student->cases_count }}</span>
              </div>
              <div class="mt-1 text-sm text-gray-700">
                Kunjungan: {{ $student->home_visits_count }}
              </div>
            </div>
          @empty
            <div class="text-center text-gray-500 py-4 text-sm">Tidak ada siswa ditemukan.</div>
          @endforelse
        </div>

        <div class="mt-4">{{ $students->links() }}</div>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const btnKasus = document.getElementById('btnKasus');
    const btnKunjungan = document.getElementById('btnKunjungan');
    const rows = document.querySelectorAll('.student-row');
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    let selectedRow = null, debounceTimer;

    function resetButtons() {
      [btnKasus, btnKunjungan].filter(Boolean).forEach(btn => {
        btn.setAttribute('aria-disabled', 'true');
        btn.classList.add('pointer-events-none','opacity-50');
        btn.href = '#';
      });
    }

    rows.forEach(row => {
      row.addEventListener('click', () => {
        if (selectedRow) selectedRow.classList.remove('bg-blue-100','ring-2','ring-blue-500');
        if (selectedRow === row) {
          selectedRow = null; resetButtons();
        } else {
          selectedRow = row;
          selectedRow.classList.add('bg-blue-100','ring-2','ring-blue-500');
          [btnKasus, btnKunjungan].filter(Boolean).forEach(btn => {
            btn.removeAttribute('aria-disabled');
            btn.classList.remove('pointer-events-none','opacity-50');
          });
          btnKasus.href = row.dataset.kasusUrl;
          if (btnKunjungan && row.dataset.kunjunganUrl) {
            btnKunjungan.href = row.dataset.kunjunganUrl;
          }
        }
      });
    });

    if (filterForm && searchInput) {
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
