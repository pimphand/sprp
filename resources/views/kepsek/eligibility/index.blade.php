<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dispensasi Kelayakan Ujian
        </h2>
    </x-slot>

    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-3 mb-4">
            Pilih Acara Ujian
        </h3>

        <p class="text-sm text-gray-600 mb-6">
            Pilih acara ujian untuk melihat daftar siswa yang memerlukan dispensasi khusus terkait syarat keuangan.
            Ujian yang sudah selesai tetap ditampilkan namun <span class="font-semibold">hanya-baca</span>.
        </p>

        <div class="space-y-3">
            @forelse ($exams as $exam)
                @php
                    $isPast   = $exam->is_past ?? \Carbon\Carbon::parse($exam->end_date)->isPast();
                    $isNow    = $exam->is_now  ?? false;
                    $isFuture = $exam->is_future ?? false;
                @endphp

                <a href="{{ route('principal.eligibility.students', ['exam' => $exam->id, 'ctx' => 'principal']) }}"
                   class="block border rounded-lg p-4 hover:bg-gray-50 focus:bg-gray-50 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold {{ $isPast ? 'text-gray-700' : 'text-indigo-700' }}">
                                {{ $exam->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                T.A. {{ $exam->academicYear->name ?? '-' }} |
                                Pelaksanaan:
                                {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM') }}
                                –
                                {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMMM YYYY') }}
                            </p>
                        </div>

                        <span class="shrink-0 inline-flex items-center text-sm font-semibold
                                     px-2 py-1 rounded-full
                                     {{ $isPast ? 'bg-gray-100 text-gray-700' : ($isFuture ? 'bg-amber-50 text-amber-700' : 'bg-green-50 text-green-700') }}">
                            @if($isPast) Selesai • Baca Saja
                            @elseif($isFuture) Akan Datang
                            @else Berlangsung
                            @endif
                            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="text-center p-6 border-dashed border-2 rounded-lg">
                    <p class="text-gray-500">Tidak ada acara ujian pada tahun ajaran ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
