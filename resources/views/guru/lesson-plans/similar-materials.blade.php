<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-wide text-indigo-500 font-semibold">Modul Serupa</p>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Modul Mapel Sama: {{ $baseMaterial->plan->subject->name ?? 'Mapel' }}
            </h2>
            <p class="text-xs text-gray-500">Topik Anda: "{{ $baseMaterial->title }}"</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6 space-y-4">
                @if($materials->isEmpty())
                    <div class="text-center text-gray-500 text-sm py-6">
                        Belum ada modul lain untuk mapel ini.
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($materials as $mat)
                            <div class="border border-gray-100 rounded-xl p-4 bg-gray-50 hover:bg-white transition shadow-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ $mat->title }}</p>
                                        <p class="text-[11px] text-gray-500">
                                            Kelas/Tingkat: {{ optional($mat->plan)->grade_level ?? '-' }}
                                            @if(optional(optional($mat->plan)->classSubject?->studentClass)->name)
                                                • {{ optional(optional($mat->plan)->classSubject?->studentClass)->name }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="text-[10px] px-2 py-1 rounded-full bg-indigo-100 text-indigo-700 border border-indigo-200">
                                        {{ optional(optional($mat->plan)->employee?->user)->name ?? 'Guru' }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 mt-2 line-clamp-2">{{ \Illuminate\Support\Str::limit($mat->description, 120) }}</p>
                                <div class="mt-3 flex flex-col gap-2">
                                    <a href="{{ route('lesson-plans.material.preview-copy', [$mat->id, 'target_plan_id' => $targetPlanId]) }}"
                                       class="w-full inline-flex justify-center items-center px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-indigo-700 hover:border-indigo-300 hover:bg-indigo-50">
                                        Lihat Modul
                                    </a>
                                    @if($targetPlanId)
                                        <form action="{{ route('lesson-plans.material.duplicate', $mat->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="target_plan_id" value="{{ $targetPlanId }}">
                                            <button type="submit" class="w-full inline-flex justify-center items-center px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                                Salin ke Plan Saya
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
