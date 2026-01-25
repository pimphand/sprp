{{-- resources/views/admin/academic-years/partials/table-rows.blade.php --}}
@php
    use Carbon\Carbon;
@endphp

@forelse ($academicYears as $year)
    @php
        $isLocked = isset($lockedIds) && in_array($year->id, $lockedIds ?? []);
        $meta = $ppdbMeta[$year->id] ?? null;

        $now = Carbon::now('Asia/Jakarta')->startOfDay();

        // $activeYear di-passing dari controller sebagai "tahun berjalan" (currentYear)
        $isCurrent = $activeYear
            && $activeYear->id === $year->id
            && Carbon::parse($year->start_date)->lte($now)
            && Carbon::parse($year->end_date)->gte($now);

        // Tahun sebelum tahun berjalan
        $isBeforeCurrent = $activeYear
            ? Carbon::parse($year->end_date)->lt(Carbon::parse($activeYear->start_date))
            : false;

        // Tahun SETELAH tahun berjalan → ini yang boleh atur PPDB window
        $isAfterCurrent = $activeYear
            ? Carbon::parse($year->start_date)->gt(Carbon::parse($activeYear->end_date))
            : false;
    @endphp

    <tr
        class="year-row border-b hover:bg-blue-50 cursor-pointer"
        data-id="{{ $year->id }}"
        data-locked="{{ $isLocked ? 'true' : 'false' }}"
        data-ppdb-window="{{ ($meta && $meta['in_window']) ? 'true' : 'false' }}"
        data-ppdb-open="{{ ($meta && $meta['is_open']) ? 'true' : 'false' }}"
        data-ppdb-window-from="{{ $meta['window_from'] ?? '' }}"
        data-ppdb-window-to="{{ $meta['window_to'] ?? '' }}"
        data-before-active="{{ $isBeforeCurrent ? 'true' : 'false' }}"
        data-after-current="{{ $isAfterCurrent ? 'true' : 'false' }}"
        data-is-current="{{ $isCurrent ? 'true' : 'false' }}"
    >
        <td class="py-2 px-4 font-semibold">
            {{ $year->name }}

            @if($isLocked)
                <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-gray-200 text-gray-700 align-middle">
                    TERKUNCI
                </span>
            @endif

            @if($isBeforeCurrent)
                <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-gray-100 text-gray-600 align-middle">
                    SEBELUM TAHUN SAAT INI
                </span>
            @endif

            @if($isAfterCurrent)
                <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-sky-100 text-sky-700 align-middle">
                    TAHUN MENDATANG
                </span>
            @endif

            @if($meta && $meta['is_open'])
                <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 align-middle">
                    PPDB TERBUKA
                </span>
            @else
                <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-gray-100 text-gray-600 align-middle">
                    PPDB TERTUTUP
                </span>
            @endif
        </td>
        <td class="py-2 px-4">{{ Carbon::parse($year->start_date)->format('d M Y') }}</td>
        <td class="py-2 px-4">{{ Carbon::parse($year->end_date)->format('d M Y') }}</td>
        <td class="py-2 px-4 text-center">
            @if($isCurrent)
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    Aktif (Saat Ini)
                </span>
            @else
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                    Tidak Aktif
                </span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="text-center py-4 text-gray-500">
            Belum ada data tahun ajaran.
        </td>
    </tr>
@endforelse
