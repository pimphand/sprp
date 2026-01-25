<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Kelas: {{ $class->name }}
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <div class="border rounded-lg bg-yellow-50 p-6">
                    <h3 class="text-lg font-semibold mb-2">ID Kelas tidak tersedia untuk Tahun Ajaran Terpilih</h3>

                    @if(isset($reason) && $reason === 'no_selected_year')
                        <p class="text-gray-700 mb-4">Tahun ajaran belum dipilih. Silakan pilih tahun ajaran terlebih dahulu.</p>
                    @elseif(isset($reason) && $reason === 'year_not_found')
                        <p class="text-gray-700 mb-4">Tahun ajaran yang dipilih tidak ditemukan. Silakan periksa lagi pilihan tahun ajaran Anda.</p>
                    @else
                        <p class="text-gray-700 mb-4">ID Kelas <strong>{{ $class->name }}</strong> tidak ada pada Tahun Ajaran <strong>{{ $selectedYear->name ?? '–' }}</strong>. Anda sedang melihat detail kelas berdasarkan ID kelas yang berasal dari tahun ajaran lain.</p>
                        <p class="text-gray-700 mb-4">Silahkan ganti kembali ke Tahun Ajaran sebelumnya atau Kembali ke Daftar Tunggakan.</p>
                        @endif

                    <div class="flex flex-col sm:flex-row gap-3 mt-4">
                        <a href="{{ route('arrears.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Kembali ke Daftar Tunggakan
                        </a>

                    </div>

                    <p class="text-xs text-gray-500 mt-4">Catatan: Untuk melihat rincian kelas ini, pilih tahun ajaran di mana kelas tersebut dibuat atau kembali ke daftar tunggakan.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
