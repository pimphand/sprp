@props(['group', 'subjects', 'class'])

@php
    $currentGroup = $group ?? null;
    $subjectsInGroup = $currentGroup?->subjects ?? ($subjects ?? collect());
    $groupId = $currentGroup->id ?? 0;
@endphp

<div class="bg-white p-4 sm:p-6 shadow sm:rounded-lg mb-6">
    {{-- Header Grup --}}
    <h3 class="text-base sm:text-lg font-semibold mb-4 border-b pb-2">
        {{ $currentGroup?->name ?? 'Tanpa Kelompok' }}
        @if($currentGroup?->major_id)
            <span class="block sm:inline text-sm font-normal text-gray-500 mt-1 sm:mt-0">
                (Jurusan: {{ $currentGroup->major?->name ?? $class->major?->name }})
            </span>
        @endif
    </h3>

    {{-- Tabel Mapel --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-sm">
            <thead class="text-gray-600 border-b bg-gray-100">
                <tr>
                    <th class="w-6 text-center px-2 py-2 hidden sm:table-cell">#</th>
                    <th class="text-left px-2 py-2">Nama Mapel</th>
                    <th class="w-20 text-center px-2 py-2 hidden sm:table-cell">Total Jam</th>
                    <th class="w-48 text-left px-2 py-2">Guru Pengampu</th>
                    <th class="w-24 text-center px-2 py-2 hidden sm:table-cell">Jam Guru</th>
                    <th class="w-16 text-center px-2 py-2">Aksi</th>
                </tr>
            </thead>

            @forelse ($subjectsInGroup as $subject)
                @php
                    // --- Normalisasi data untuk Alpine ---
                    $normalizedAdditional = collect($subject->additionalTeachers ?? [])->map(function ($at) {
                        if (is_array($at)) {
                            return [
                                'teacher_id'   => $at['teacher_id']   ?? null,
                                'teacher_name' => $at['teacher_name'] ?? null,
                                'hours'        => (int)($at['hours']  ?? 0),
                            ];
                        }
                        return [
                            'teacher_id'   => $at->teacher_id ?? null,
                            'teacher_name' => $at->teacher->full_name ?? ($at->teacher_name ?? null),
                            'hours'        => (int)($at->hours ?? 0),
                        ];
                    })->values();

                    $initData = [
                        'total_hours'   => $subject->total_hours,
                        'teacher_id'    => $subject->teacher_id,
                        'teacher_name'  => $subject->teacher_name,
                        'teacher_hours' => $subject->teacher_hours,
                        'additionalTeachers' => $normalizedAdditional,
                    ];
                @endphp

<tbody
    id="subject-row-{{ $subject->class_subject_id }}"
    class="subject-block border-b border-gray-200"
    x-data='subjectRow({{ $subject->class_subject_id }}, @json($initData))'
    x-cloak
>
                    {{-- Baris Utama --}}
                    <tr class="hover:bg-gray-50 main-row">
                        <td class="text-center text-gray-400 px-2 py-1 align-top hidden sm:table-cell">•</td>
                        <td class="px-2 py-2 align-top">
                            <div class="font-medium text-gray-800">{{ $subject->subject_name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5 sm:hidden">
                                <span>JJM: <span x-text="totalHours"></span></span>
                                <span class="ml-1">| Jam: <span x-text="mainTeacherHours || 0"></span></span>
                            </div>
                            <div class="text-xs mt-0.5">
                                @if(!$subject->is_template)
                                    <span class="text-blue-600">(Manual)</span>
                                @else
                                    <span class="text-gray-400">(Template)</span>
                                @endif
                            </div>
                            <div x-show="remainingHours > 0" class="text-xs italic text-blue-600 mt-1" x-text="`Sisa ${remainingHours} jam`"></div>
                            <div x-show="remainingHours < 0" class="text-xs font-bold text-red-600 mt-1" x-text="`Kelebihan ${Math.abs(remainingHours)} jam!`"></div>
                        </td>

                        <td class="text-center px-2 py-1 align-top hidden sm:table-cell">
                            <input type="number"
                                   x-model.number="totalHours"
                                   disabled
                                   class="w-16 border rounded-md px-1 py-0.5 h-7 text-center text-sm bg-gray-100 text-gray-500 cursor-not-allowed">
                        </td>

                        <td class="px-2 py-1 align-top">
                            {{-- TomSelect Guru Utama --}}
                            <select class="tom-select-teacher-main w-full text-sm"
                                    x-ref="mainTeacherSelect"
                                    data-initial-value="{{ $subject->teacher_id }}"
                                    data-initial-text="{{ $subject->teacher_name }}"
                                    placeholder="Cari guru...">
                                @if($subject->teacher_id)
                                    <option value="{{ $subject->teacher_id }}" selected>{{ $subject->teacher_name }}</option>
                                @endif
                                <option value="">-- Belum Diatur --</option>
                            </select>

                            <div class="mt-2" x-show="showAddButton">
                                <button type="button"
                                        @click="addTeacher()"
                                        class="text-xs px-2 py-1 bg-green-100 hover:bg-green-200 text-green-700 rounded">
                                    + Tambah Guru
                                </button>
                            </div>

                            <div class="mt-2 sm:hidden">
                                <label class="block text-xs text-gray-600 mb-0.5">Jam Guru (Utama)</label>
                                <input type="number"
                                       x-model.number="mainTeacherHours"
                                       @input="validateMainHours()" @change="save()"
                                       :max="totalHours > 0 ? totalHours : 999"
                                       class="w-full border rounded-md px-1 py-1 h-8 text-center text-sm">
                            </div>
                        </td>

                        <td class="text-center px-2 py-1 align-top hidden sm:table-cell">
                            <input type="number"
                                   x-model.number="mainTeacherHours"
                                   @input="validateMainHours()" @change="save()"
                                   :max="totalHours > 0 ? totalHours : 999"
                                   class="w-16 border rounded-md px-1 py-0.5 h-7 text-center text-sm">
                        </td>

                        <td class="text-center px-2 py-1 align-top">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-center gap-1 sm:gap-2">
                                <span x-show="status === 'saving'" class="text-xs text-yellow-600 animate-pulse">...</span>
                                <span x-show="status === 'saved'" class="text-xs text-green-600">✔</span>
                                <span x-show="status === 'error'" class="text-xs text-red-600">❌</span>
<button type="button"
        @click.stop.prevent="destroy({{ $subject->class_subject_id }})"
        class="bg-red-500 hover:bg-red-600 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold"
        title="Hapus Mapel">−</button>
                            </div>
                        </td>
                    </tr>

                    {{-- Baris Guru Tambahan --}}
                    <template x-for="(teacher, index) in additionalTeachers" :key="teacher._tempId || index">
                      <tr class="hover:bg-gray-50 bg-gray-50/50 additional-row">
                        <td class="hidden sm:table-cell"></td>
                        <td class="px-2 py-2 align-top text-left text-gray-500 text-xs">└ Guru Tambahan</td>
                        <td class="hidden sm:table-cell"></td>

                        <td class="px-2 py-1 align-top">
                          {{-- Select biasa --}}
<select
  class="tom-select-teacher-add w-full text-sm"
  x-model.number="teacher.teacher_id"
  @change="save()"
  :data-initial-value="teacher.teacher_id"
  :data-initial-text="teacher.teacher_name"
  placeholder="Cari guru..."
>
  <option value="">-- Pilih Guru --</option>
</select>

                        </td>

                        <td class="text-center px-2 py-1 align-top hidden sm:table-cell">
                          <input type="number"
                                 x-model.number="teacher.hours"
                                 @input="validateAdditionalHours(index)" @change="save()"
                                 :max="totalHours > 0 ? totalHours : 999"
                                 class="w-16 border rounded-md px-1 py-0.5 h-7 text-center text-sm">
                        </td>

                        <td class="text-center px-2 py-1 align-top">
                          <button type="button"
                                  @click="removeTeacher(index)"
                                  class="bg-gray-400 hover:bg-gray-500 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold"
                                  title="Hapus Guru Tambahan">−</button>
                        </td>
                      </tr>
                    </template>
                </tbody>
            @empty
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4 italic">
                            Tidak ada mapel di kelompok ini…
                        </td>
                    </tr>
                </tbody>
            @endforelse
        </table>
    </div>

    {{-- Form Tambah Mapel Manual --}}
    @if($currentGroup)
        <div class="mt-4 pt-4 border-t">
            <h4 class="text-md font-semibold mb-2">Tambah Mapel Manual ke "{{ $currentGroup->name }}"</h4>
            <form action="{{ route('admin.class-subjects.store', $class->id) }}" method="POST"
                  class="flex flex-col sm:flex-row sm:flex-wrap sm:items-end gap-3">
                @csrf
                <input type="hidden" name="subject_group_id" value="{{ $currentGroup->id }}">

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm text-gray-700 mb-1">Nama Mapel <span class="text-red-600">*</span></label>
                    <input type="text" name="subject_name" required
                           class="w-full border rounded-md px-2 py-1 h-9 text-sm"
                           placeholder="Ketik nama mapel...">
                </div>

                <div class="min-w-[200px]">
                    <label class="block text-sm text-gray-700 mb-1">Guru (Opsional)</label>
                    <select name="teacher_id" class="tom-select-teacher-add w-full" placeholder="Cari guru...">
                        <option value="">-- Belum Diatur --</option>
                    </select>
                </div>

                <div class="w-full sm:w-20">
                    <label class="block text-sm text-gray-700 mb-1">Jam Guru</label>
                    <input type="number" name="teacher_hours" min="0"
                           class="w-full border rounded-md px-1 py-1 h-9 text-center text-sm" placeholder="-">
                </div>

                <div class="w-full sm:w-20">
                    <label class="block text-sm text-gray-700 mb-1">Total Jam <span class="text-red-600">*</span></label>
                    <input type="number" name="total_hours" required min="1"
                           class="w-full border rounded-md px-1 py-1 h-9 text-center text-sm" placeholder="JJM">
                </div>

                <button type="submit"
                        class="px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm h-9 w-full sm:w-auto">
                    + Tambah
                </button>
            </form>
            <p class="text-xs text-gray-500 mt-1">Mapel manual hanya berlaku untuk kelas ini.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const url = '{{ route("admin.api.teachers.search") }}';

  document.querySelectorAll('.tom-select-teacher-main, .tom-select-teacher-add').forEach(el => {
    if (!el._ts_init) {
      const ts = initSingleTomSelect(el, url, 2);
      if (ts) el._ts_init = true;
    }
  });

  const observer = new MutationObserver(() => {
    document.querySelectorAll('.additional-row .tom-select-teacher-add').forEach(el => {
      if (!el._ts_init) {
        const ts = initSingleTomSelect(el, url, 2);
        if (ts) el._ts_init = true;
      }
    });
  });

  observer.observe(document.body, { childList: true, subtree: true });
});

function initSingleTomSelect(el, ajaxUrl = null, minQueryLength = 2) {
  if (!el || typeof TomSelect === 'undefined') return null;
  const config = {
    valueField: 'id',
    labelField: 'text',
    searchField: ['text'],
    create: false,
    allowEmptyOption: true,
    placeholder: el.getAttribute('placeholder') || 'Ketik nama guru...',
    maxOptions: 20,
    loadThrottle: 250, // supaya tidak terlalu sering fetch
    shouldLoad: function(query) {
      return query.length >= minQueryLength;
    },
    load: function(query, callback) {
      if (!ajaxUrl || query.length < minQueryLength) return callback();
      fetch(`${ajaxUrl}?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(json => callback(json.results || []))
        .catch(() => callback());
    },
    render: {
      option: function(item, escape) {
        return `<div class="py-1 px-2 text-sm">${escape(item.text)}</div>`;
      },
      no_results: function(data, escape) {
        return `<div class="px-2 py-1 text-gray-500 text-sm">Tidak ditemukan</div>`;
      }
    },
    preload: false, // ⛔ jangan load semua data di awal
  };
  return new TomSelect(el, config);
}

</script>
@endpush
