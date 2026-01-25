@extends('portal.layout')

@section('content')
@php
    $subjects = $subjects ?? collect();
    $formatScore = function ($value) {
        if ($value === null || $value === '') {
            return '-';
        }
        $formatted = number_format((float) $value, 1, '.', '');
        return rtrim(rtrim($formatted, '0'), '.');
    };
    $hasScores = $subjects->pluck('average_score')->filter(fn($score) => $score !== null)->isNotEmpty();
    $hasFeedbacks = $subjects->pluck('feedbacks')->flatten(1)->filter(fn($item) => !empty($item['description']))->isNotEmpty();
@endphp

<div class="space-y-3">
    <div>
        <h3 class="font-semibold text-lg">Rekap Presensi & Penilaian</h3>
        <p class="text-xs text-gray-500">
            Tahun Ajaran: {{ $activeYear->name ?? '-' }}
            @if (!empty($enrollment?->studentClass?->name))
                <span class="mx-2 text-gray-300">|</span>
                Kelas: {{ $enrollment->studentClass->name }}
            @endif
        </p>
    </div>

    @if (!empty($message))
        <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
            {{ $message }}
        </div>
    @else
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div class="rounded-xl border border-emerald-100 bg-emerald-50 px-3 py-3 text-center">
                <div class="text-[11px] uppercase text-emerald-600">Hadir</div>
                <div class="text-lg font-semibold text-emerald-700">{{ $overallAttendance['hadir'] ?? 0 }}</div>
            </div>
            <div class="rounded-xl border border-amber-100 bg-amber-50 px-3 py-3 text-center">
                <div class="text-[11px] uppercase text-amber-600">Sakit</div>
                <div class="text-lg font-semibold text-amber-700">{{ $overallAttendance['sakit'] ?? 0 }}</div>
            </div>
            <div class="rounded-xl border border-sky-100 bg-sky-50 px-3 py-3 text-center">
                <div class="text-[11px] uppercase text-sky-600">Izin</div>
                <div class="text-lg font-semibold text-sky-700">{{ $overallAttendance['izin'] ?? 0 }}</div>
            </div>
            <div class="rounded-xl border border-rose-100 bg-rose-50 px-3 py-3 text-center">
                <div class="text-[11px] uppercase text-rose-600">Alpa</div>
                <div class="text-lg font-semibold text-rose-700">{{ $overallAttendance['alpa'] ?? 0 }}</div>
            </div>
        </div>

        <div class="rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
            Nilai rata-rata: <span class="font-semibold">{{ $formatScore($overallAverage ?? null) }}</span>
        </div>

        <div class="mt-4" x-data="{ tab: 'attendance' }">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="tab = 'attendance'"
                        :class="tab === 'attendance' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition">
                    Presensi
                </button>
                <button type="button"
                        @click="tab = 'scores'"
                        :class="tab === 'scores' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition">
                    Nilai
                </button>
                <button type="button"
                        @click="tab = 'notes'"
                        :class="tab === 'notes' ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-600 border border-gray-200'"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition">
                    Catatan
                </button>
            </div>

            <div x-show="tab === 'attendance'" x-cloak class="mt-4 rounded-2xl border border-gray-200 bg-white p-4">
                @if ($subjects->isEmpty())
                    <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                        Belum ada data presensi.
                    </div>
                @else
                    <div class="space-y-3 md:hidden">
                        @foreach ($subjects as $subject)
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                                <div class="text-sm font-semibold text-gray-700">{{ $subject['name'] ?? '-' }}</div>
                                <div class="text-[11px] text-gray-500">{{ $subject['teacher'] ?? '-' }}</div>
                                <div class="mt-3 grid grid-cols-4 gap-2 text-center text-xs">
                                    <div class="rounded-lg bg-emerald-50 py-2">H {{ $subject['attendance']['hadir'] ?? 0 }}</div>
                                    <div class="rounded-lg bg-amber-50 py-2">S {{ $subject['attendance']['sakit'] ?? 0 }}</div>
                                    <div class="rounded-lg bg-sky-50 py-2">I {{ $subject['attendance']['izin'] ?? 0 }}</div>
                                    <div class="rounded-lg bg-rose-50 py-2">A {{ $subject['attendance']['alpa'] ?? 0 }}</div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">Total pertemuan: {{ $subject['sessions_count'] ?? 0 }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full text-xs">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-3 py-3 text-left">Mapel</th>
                                    <th class="px-3 py-3 text-left">Guru</th>
                                    <th class="px-3 py-3 text-center">H</th>
                                    <th class="px-3 py-3 text-center">S</th>
                                    <th class="px-3 py-3 text-center">I</th>
                                    <th class="px-3 py-3 text-center">A</th>
                                    <th class="px-3 py-3 text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($subjects as $subject)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 font-semibold text-gray-700">{{ $subject['name'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-gray-600">{{ $subject['teacher'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center">{{ $subject['attendance']['hadir'] ?? 0 }}</td>
                                        <td class="px-3 py-2 text-center">{{ $subject['attendance']['sakit'] ?? 0 }}</td>
                                        <td class="px-3 py-2 text-center">{{ $subject['attendance']['izin'] ?? 0 }}</td>
                                        <td class="px-3 py-2 text-center">{{ $subject['attendance']['alpa'] ?? 0 }}</td>
                                        <td class="px-3 py-2 text-center">{{ $subject['sessions_count'] ?? 0 }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div x-show="tab === 'scores'" x-cloak class="mt-4 rounded-2xl border border-gray-200 bg-white p-4">
                @if (!$hasScores)
                    <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                        Belum ada penilaian sumatif untuk ditampilkan.
                    </div>
                @else
                    <div class="space-y-3 md:hidden">
                        @foreach ($subjects as $subject)
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                                <div class="text-sm font-semibold text-gray-700">{{ $subject['name'] ?? '-' }}</div>
                                <div class="text-[11px] text-gray-500">{{ $subject['teacher'] ?? '-' }}</div>
                                <div class="mt-2 text-xs text-gray-500">Nilai rata-rata</div>
                                <div class="text-lg font-semibold text-indigo-600">{{ $formatScore($subject['average_score'] ?? null) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full text-xs">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-3 py-3 text-left">Mapel</th>
                                    <th class="px-3 py-3 text-left">Guru</th>
                                    <th class="px-3 py-3 text-center">Nilai Rata-rata</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($subjects as $subject)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 font-semibold text-gray-700">{{ $subject['name'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-gray-600">{{ $subject['teacher'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center font-semibold text-indigo-600">{{ $formatScore($subject['average_score'] ?? null) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div x-show="tab === 'notes'" x-cloak class="mt-4 rounded-2xl border border-gray-200 bg-white p-4">
                @if (!$hasFeedbacks)
                    <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500 text-center">
                        Belum ada catatan pembelajaran untuk ditampilkan.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($subjects as $subject)
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <div class="text-sm font-semibold text-gray-700">{{ $subject['name'] ?? '-' }}</div>
                                <div class="text-[11px] text-gray-500">{{ $subject['teacher'] ?? '-' }}</div>
                                <div class="mt-3 space-y-2 text-sm text-gray-700">
                                    @if (empty($subject['feedbacks']))
                                        <div class="text-xs text-gray-500">Belum ada catatan.</div>
                                    @else
                                        @foreach ($subject['feedbacks'] as $item)
                                            <div class="rounded-lg border border-gray-200 bg-white px-3 py-2">
                                                <div class="text-[11px] text-gray-500">{{ $item['title'] ?? '-' }} @if (!empty($item['updated_at'])) - {{ $item['updated_at'] }} @endif</div>
                                                <div class="mt-1 text-xs text-gray-700">{{ $item['description'] ?? '-' }}</div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
