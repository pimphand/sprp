{{-- resources/views/exam-committee/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel Panitia Ujian
        </h2>
    </x-slot>

    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-3 mb-4">
            Pilih Acara Ujian
        </h3>

        <p class="text-sm text-gray-600 mb-6">
            Silakan pilih acara ujian yang ingin Anda verifikasi kelayakan pesertanya.
        </p>

        <div class="space-y-3">
            @forelse ($exams as $exam)
    @php
        $isEnded = $exam->is_ended ?? \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($exam->end_date));
    @endphp

    <a href="{{ route('exam-committee.students', ['exam' => $exam->id, 'ctx' => 'committee']) }}"
       class="block border rounded-lg p-4 transition group focus:outline-none focus:ring-2 focus:ring-indigo-500
              hover:bg-gray-50 hover:shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="font-semibold text-indigo-700 group-hover:text-indigo-800">
                    {{ $exam->name }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                    T.A. {{ $exam->academicYear->name }}
                    <span class="mx-1">•</span>
                    Pelaksanaan:
                    {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM') }}
                    –
                    {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMMM YYYY') }}
                </p>

                @if($isEnded)
                    <div class="mt-2 inline-flex items-center gap-2">
                        <span class="px-2 py-0.5 text-[11px] rounded-full bg-gray-100 text-gray-700 border border-gray-300">
                            Selesai / Read-only
                        </span>
                        <span class="text-[11px] text-gray-500">Data tetap dapat dilihat, tanpa perubahan.</span>
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-2 text-indigo-600 shrink-0">
                <span class="text-sm hidden sm:inline group-hover:underline">
                    {{ $isEnded ? 'Lihat' : 'Buka' }}
                </span>
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 transition-transform group-hover:translate-x-0.5"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </div>
    </a>
@empty
    <div class="text-center p-6 border-dashed border-2 rounded-lg">
        <p class="text-gray-500">Belum ada data acara ujian untuk sekolah Anda.</p>
    </div>
@endforelse
        </div>
    </div>
</x-app-layout>
