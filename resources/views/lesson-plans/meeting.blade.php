<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Absensi & Penilaian</h2>
            <a href="{{ route('lesson-plans.preview', $plan) }}" class="text-sm text-indigo-700">Kembali</a>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        <div class="rounded border bg-white px-4 py-3 text-sm">
            <div class="font-semibold">{{ $plan->classSubject?->subject?->name }} - {{ $plan->classSubject?->studentClass?->name }}</div>
            <div>{{ $meeting->meeting_date?->format('d M Y') }} ({{ $meeting->start_time }} - {{ $meeting->end_time }})</div>
            <div>Materi: {{ $material?->title }}</div>
        </div>

        <form method="POST" action="{{ route('lesson-plans.meeting.save', $meeting) }}" class="space-y-3">
            @csrf
            <div class="overflow-x-auto rounded border bg-white">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 py-2 text-left">Siswa</th>
                            <th class="px-2 py-2 text-left">Absensi</th>
                            <th class="px-2 py-2 text-left">Tulis</th>
                            <th class="px-2 py-2 text-left">Lisan</th>
                            <th class="px-2 py-2 text-left">Praktik</th>
                            <th class="px-2 py-2 text-left">Tugas</th>
                            <th class="px-2 py-2 text-left">Nilai Akhir</th>
                            <th class="px-2 py-2 text-left">Remedial</th>
                            <th class="px-2 py-2 text-left">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($students as $student)
                            @php
                                $att = $attendances->get($student->id);
                                $ass = $assessments->get($student->id);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-2 py-2">{{ $student->full_name }}</td>
                                <td class="px-2 py-2">
                                    <select name="attendance[{{ $student->id }}]" class="rounded border-gray-300 text-xs">
                                        @foreach(['hadir'=>'Hadir','izin'=>'Izin','sakit'=>'Sakit','alpa'=>'Alpa'] as $key=>$label)
                                            <option value="{{ $key }}" @selected(($att->status ?? 'hadir') === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-2 py-2"><input type="number" step="0.01" name="scores[{{ $student->id }}][score_written]" value="{{ $ass->score_written ?? '' }}" class="w-16 rounded border-gray-300 text-xs"></td>
                                <td class="px-2 py-2"><input type="number" step="0.01" name="scores[{{ $student->id }}][score_oral]" value="{{ $ass->score_oral ?? '' }}" class="w-16 rounded border-gray-300 text-xs"></td>
                                <td class="px-2 py-2"><input type="number" step="0.01" name="scores[{{ $student->id }}][score_practice]" value="{{ $ass->score_practice ?? '' }}" class="w-16 rounded border-gray-300 text-xs"></td>
                                <td class="px-2 py-2"><input type="number" step="0.01" name="scores[{{ $student->id }}][score_assignment]" value="{{ $ass->score_assignment ?? '' }}" class="w-16 rounded border-gray-300 text-xs"></td>
                                <td class="px-2 py-2"><input type="number" step="0.01" name="scores[{{ $student->id }}][score_final]" value="{{ $ass->score_final ?? '' }}" class="w-16 rounded border-gray-300 text-xs"></td>
                                <td class="px-2 py-2">
                                    <input type="number" step="0.01" name="scores[{{ $student->id }}][remedial_score]" value="{{ $ass->remedial_score ?? '' }}" class="w-16 rounded border-gray-300 text-xs mb-1">
                                    <select name="scores[{{ $student->id }}][remedial_strategy]" class="rounded border-gray-300 text-xs">
                                        <option value="replace" @selected(($ass->remedial_strategy ?? 'replace')==='replace')>Ganti</option>
                                        <option value="average" @selected(($ass->remedial_strategy ?? '')==='average')>Rata-rata</option>
                                    </select>
                                </td>
                                <td class="px-2 py-2"><input type="text" name="scores[{{ $student->id }}][notes]" value="{{ $ass->notes ?? '' }}" class="w-32 rounded border-gray-300 text-xs"></td>
                                <input type="hidden" name="scores[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end">
                <button class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Absensi & Nilai</button>
            </div>
        </form>
    </div>
</x-app-layout>
