<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center sm:text-left">
            Laporan Tunggakan Siswa<br class="sm:hidden"/> 
            <span class="text-gray-500 text-sm sm:text-base">Kelas {{ $homeroomClass->name }}</span>
        </h2>
    </x-slot>

    <div class="space-y-8 p-3 sm:p-6">
        {{-- Total Kelas --}}
        <div class="bg-red-600 overflow-hidden shadow-sm rounded-lg">
            <div class="p-4 sm:p-6 text-white text-center sm:text-left">
                <h3 class="text-base sm:text-lg font-semibold">Total Tunggakan Kumulatif</h3>
                <p class="text-3xl sm:text-4xl font-bold mt-1">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Rincian --}}
        <div class="bg-white shadow-sm rounded-lg">
            <div class="p-4 sm:p-6 text-gray-900">
                <h3 class="text-base sm:text-lg font-semibold mb-4">Rincian Tunggakan per Siswa</h3>

                {{-- === MOBILE CARD VIEW === --}}
                <div class="md:hidden space-y-3">
                    @forelse ($enrollments as $enrollment)
                        <div class="border rounded-lg p-4 bg-white shadow-sm">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="font-semibold text-gray-900 text-sm">
                                    {{ $enrollment->student->full_name }}
                                </h4>
                                <a href="{{ route('walikelas.reports.arrears.details', $enrollment->student) }}"
                                   class="text-blue-600 text-xs font-medium hover:underline whitespace-nowrap">
                                    Lihat Rincian →
                                </a>
                            </div>
                            <div class="text-xs text-gray-500 mb-1">NIS: {{ $enrollment->student->nis }}</div>
                            <div class="text-sm font-bold text-red-600">
                                Rp {{ number_format($enrollment->student->total_cumulative_arrears, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <div class="border rounded-lg p-4 text-center text-gray-500">
                            Tidak ada siswa dengan tunggakan di kelas ini.
                        </div>
                    @endforelse
                </div>

                {{-- === DESKTOP TABLE VIEW === --}}
                <div class="hidden md:block overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-2 px-4 text-left font-semibold">Nama Siswa</th>
                                <th class="py-2 px-4 text-left font-semibold">NIS</th>
                                <th class="py-2 px-4 text-right font-semibold">Total Tunggakan</th>
                                <th class="py-2 px-4 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($enrollments as $enrollment)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-2 px-4">{{ $enrollment->student->full_name }}</td>
                                    <td class="py-2 px-4">{{ $enrollment->student->nis }}</td>
                                    <td class="py-2 px-4 text-right font-bold text-red-600">
                                        Rp {{ number_format($enrollment->student->total_cumulative_arrears, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2 px-4 text-center">
                                        <a href="{{ route('walikelas.reports.arrears.details', $enrollment->student) }}" 
                                           class="text-blue-600 hover:underline">Lihat Rincian</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">
                                        Tidak ada siswa dengan tunggakan di kelas ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
