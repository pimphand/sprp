<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Preview RPP</h2>
            <div class="space-x-2">
                @if(empty($readonly))
                    <a href="{{ route('lesson-plans.edit', $plan) }}" class="text-sm text-indigo-700">Edit</a>
                @endif
                @if($plan->status === 'approved')
                    <a href="{{ route('lesson-plans.pdf', $plan) }}" class="text-sm text-indigo-700">PDF</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="bg-white border rounded-lg p-4 space-y-3">
        <div class="grid sm:grid-cols-2 gap-3 text-sm">
            <div><span class="font-semibold">Guru:</span> {{ $plan->employee?->full_name ?? '-' }}</div>
            <div><span class="font-semibold">Mapel:</span> {{ $plan->classSubject?->subject?->name }}</div>
            <div><span class="font-semibold">Kelas:</span> {{ $plan->classSubject?->studentClass?->name }}</div>
            <div><span class="font-semibold">Status:</span> {{ strtoupper($plan->status) }}</div>
        </div>
        <div>
            <div class="font-semibold">Judul</div>
            <div class="text-sm text-gray-800">{{ $plan->title }}</div>
        </div>
        <div>
            <div class="font-semibold">Ringkasan</div>
            <div class="text-sm text-gray-700 whitespace-pre-line">{{ $plan->summary }}</div>
        </div>
        <div>
            <div class="font-semibold">Materi & Pertemuan</div>
            <div class="space-y-2 mt-2">
                @foreach($plan->materials as $material)
                    <div class="rounded border px-3 py-2">
                        <div class="font-semibold text-gray-900">{{ $material->title }}</div>
                        <div class="text-xs text-gray-600">{{ $material->description }}</div>
                        <div class="text-xs text-gray-600">Pertemuan: {{ $material->planned_sessions }} + ekstra {{ $material->extra_sessions }}</div>
                        <div class="text-xs text-gray-600">Bobot: Tulis {{ $material->weight_written }}% · Lisan {{ $material->weight_oral }}% · Praktik {{ $material->weight_practice }}% · Tugas {{ $material->weight_assignment }}% · Akhir {{ $material->weight_final }}%</div>
                    </div>
                @endforeach
            </div>
        </div>
        <div>
            <div class="font-semibold">Jadwal Pertemuan (terintegrasi jadwal pelajaran)</div>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach($plan->meetings as $meet)
                    <div class="rounded border px-3 py-2 text-sm">
                        <div class="font-semibold">{{ $meet->meeting_date?->format('d M Y') }} ({{ $meet->start_time }} - {{ $meet->end_time }})</div>
                        <div class="text-xs text-gray-600">Materi: {{ $meet->material?->title ?? '-' }}</div>
                        @if(!$readonly)
                            <a href="{{ route('lesson-plans.meeting', $meet) }}" class="text-xs text-indigo-700">Absensi & Penilaian</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
