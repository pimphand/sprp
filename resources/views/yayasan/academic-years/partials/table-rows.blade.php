@php use Carbon\Carbon; @endphp

@forelse ($academicYears as $year)
    @php
        $isActive = $year->is_active;
    @endphp
    <tr
        class="year-row border-b hover:bg-blue-50 cursor-pointer"
        data-id="{{ $year->id }}"
        data-is-active="{{ $isActive ? 'true' : 'false' }}"
    >
        <td class="py-2 px-4 font-semibold">
            {{ $year->name }}
        </td>
        <td class="py-2 px-4">
            {{ Carbon::parse($year->start_date)->format('d M Y') }}
        </td>
        <td class="py-2 px-4">
            {{ Carbon::parse($year->end_date)->format('d M Y') }}
        </td>
        <td class="py-2 px-4 text-center">
            @if($isActive)
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    Aktif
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
