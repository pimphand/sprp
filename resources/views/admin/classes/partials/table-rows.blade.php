@php
    $no = ($classes->currentPage() - 1) * $classes->perPage() + 1;
    $isActiveYear = $is_active_year ?? false;
    $isMobile = $isMobile ?? false;
@endphp

@forelse($classes as $class)
    @if($isMobile)
        {{-- TAMPILAN KARTU UNTUK MOBILE --}}
        <div class="class-row bg-white rounded-lg border p-4 cursor-pointer" data-id="{{ $class->id }}">
            <div class="flex justify-between items-start">
                <div>
                    <div class="font-bold">{{ $class->name }}</div>
                    <div class="text-sm text-gray-600">{{ $class->major->name ?? 'Umum' }}</div>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    Tingkat {{ $class->grade_level }}
                </span>
            </div>
            
            <div class="mt-3 pt-3 border-t">
                <label class="text-xs font-medium text-gray-500">Wali Kelas</label>
                @if($isActiveYear)
                    <select class="homeroom-teacher-select mt-1" data-class-id="{{ $class->id }}" placeholder="Ketik min 4 huruf...">
                        <option value="">-- Tidak Ada --</option>
                        @if ($class->homeroomTeacher)
                            <option value="{{ $class->homeroomTeacher->id }}" selected>{{ $class->homeroomTeacher->full_name }}</option>
                        @endif
                        @foreach ($availableTeachers as $teacher)
                            @if ($class->homeroom_teacher_id == $teacher->id)
                                @continue
                            @endif
                            @php $isAssigned = $assignedTeacherIds->contains($teacher->id); @endphp
                            <option value="{{ $teacher->id }}" @if($isAssigned) disabled @endif>
                                {{ $teacher->full_name }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <p class="text-sm font-semibold mt-1">{{ $class->homeroomTeacher->full_name ?? '-' }}</p>
                @endif
            </div>
        </div>
    @else
        {{-- TAMPILAN BARIS TABEL UNTUK DESKTOP --}}
        <tr class="class-row hover:bg-gray-50 cursor-pointer" data-id="{{ $class->id }}">
            <td class="py-2 px-4">{{ $no++ }}</td>
            <td class="py-2 px-4">{{ $class->major->name ?? 'Umum' }}</td>
            <td class="py-2 px-4 font-medium">{{ $class->name }}</td>
            <td class="py-2 px-4">{{ $class->grade_level }}</td>
            <td class="py-2 px-4">
                @if($isActiveYear)
                    <select class="homeroom-teacher-select" data-class-id="{{ $class->id }}" placeholder="Ketik min 4 huruf...">
                        <option value="">-- Tidak Ada --</option>
                        @if ($class->homeroomTeacher)
                            <option value="{{ $class->homeroomTeacher->id }}" selected>{{ $class->homeroomTeacher->full_name }}</option>
                        @endif
                        @foreach ($availableTeachers as $teacher)
                            @if ($class->homeroom_teacher_id == $teacher->id)
                                @continue
                            @endif
                            @php $isAssigned = $assignedTeacherIds->contains($teacher->id); @endphp
                            <option value="{{ $teacher->id }}" @if($isAssigned) disabled @endif>
                                {{ $teacher->full_name }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <span class="text-sm font-medium">{{ $class->homeroomTeacher->full_name ?? '-' }}</span>
                @endif
            </td>
        </tr>
    @endif
@empty
    {{-- Tampilan jika tidak ada data --}}
@endforelse