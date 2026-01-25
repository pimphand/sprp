<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-semibold">Detail Modul</p>
                <h2 class="text-xl font-semibold text-gray-800">{{ $lessonPlan->title }}</h2>
            </div>
            <a href="{{ route('kepsek.lesson-plans.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-200 text-xs font-semibold rounded-md text-gray-600 bg-white hover:text-gray-800 hover:border-gray-300 transition">
                Kembali
            </a>
        </div>
    </x-slot>

    @php
        $subjectName = $lessonPlan->classSubject?->subject?->name ?? $lessonPlan->subject?->name ?? '-';
        $className = $lessonPlan->classSubject?->studentClass?->name ?? ($lessonPlan->grade_level ? 'Tingkat ' . $lessonPlan->grade_level : '-');
        $status = strtoupper($lessonPlan->status);
        $ownerUserId = $lessonPlan->employee?->user_id;
        $materials = $lessonPlan->materials;
        $materialsTotal = $materials->count();
        $approvedCount = $materials->where('status', 'approved')->count();
        $pendingCount = $materials->where('status', 'pending')->count();
        $rejectedCount = $materials->where('status', 'rejected')->count();
        $draftCount = $materials->filter(function ($material) {
            return empty($material->status) || $material->status === 'draft';
        })->count();
        $usedCount = $materials->filter(function ($material) {
            return (int) ($material->class_sessions_count ?? 0) > 0;
        })->count();
        $approvalPercent = $materialsTotal > 0 ? round(($approvedCount / $materialsTotal) * 100) : 0;
        $usagePercent = $materialsTotal > 0 ? round(($usedCount / $materialsTotal) * 100) : 0;
    @endphp

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="bg-white border rounded-lg p-4">
            <div class="grid sm:grid-cols-2 gap-3 text-sm text-gray-700">
                <div><span class="font-semibold">Guru:</span> {{ $lessonPlan->employee?->full_name ?? '-' }}</div>
                <div><span class="font-semibold">Mapel:</span> {{ $subjectName }}</div>
                <div><span class="font-semibold">Kelas:</span> {{ $className }}</div>
                <div><span class="font-semibold">Status:</span> {{ $status }}</div>
            </div>
        </div>

        <div class="bg-white border rounded-lg p-4">
            <div class="grid gap-4 sm:grid-cols-3 text-sm text-gray-700">
                <div>
                    <p class="text-xs uppercase text-gray-500 font-semibold">Progres Approval</p>
                    <div class="flex items-center justify-between text-sm font-semibold text-gray-800">
                        <span>{{ $approvedCount }}/{{ $materialsTotal }} modul</span>
                        <span>{{ $approvalPercent }}%</span>
                    </div>
                    <div class="mt-2 h-2 w-full rounded-full bg-gray-100">
                        <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $approvalPercent }}%"></div>
                    </div>
                </div>
                <div>
                    <p class="text-xs uppercase text-gray-500 font-semibold">Progres Penggunaan</p>
                    <div class="flex items-center justify-between text-sm font-semibold text-gray-800">
                        <span>{{ $usedCount }}/{{ $materialsTotal }} modul</span>
                        <span>{{ $usagePercent }}%</span>
                    </div>
                    <div class="mt-2 h-2 w-full rounded-full bg-gray-100">
                        <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $usagePercent }}%"></div>
                    </div>
                </div>
                <div>
                    <p class="text-xs uppercase text-gray-500 font-semibold">Status Modul</p>
                    <div class="mt-2 flex flex-wrap gap-2 text-[11px]">
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 border border-gray-200">Draft {{ $draftCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">Pending {{ $pendingCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 border border-green-200">Approved {{ $approvedCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 border border-red-200">Rejected {{ $rejectedCount }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-12">
            <div class="lg:col-span-12">
                <div class="bg-white border rounded-lg">
                    <div class="px-4 py-3 border-b text-sm font-semibold text-gray-700">Daftar Materi</div>
                    <div class="divide-y divide-gray-100">
                        @forelse($lessonPlan->materials as $material)
                            @php
                                $currentVersion = $material->currentVersion;
                                $hasContent = !empty($material->content_html) || !empty($currentVersion?->content_snapshot);
                                $contentLabel = $hasContent ? 'Ada Konten' : 'Belum Ada Konten';
                                $generatedByOwner = $hasContent;
                                if ($hasContent && $currentVersion && $ownerUserId && $currentVersion->created_by && $currentVersion->created_by != $ownerUserId) {
                                    $generatedByOwner = false;
                                }
                                $statusKey = strtolower($material->status ?? 'draft');
                                $statusMap = [
                                    'draft' => ['label' => 'Draft', 'class' => 'bg-gray-100 text-gray-700 border-gray-200'],
                                    'pending' => ['label' => 'Pending', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                                    'approved' => ['label' => 'Approved', 'class' => 'bg-green-100 text-green-700 border-green-200'],
                                    'rejected' => ['label' => 'Rejected', 'class' => 'bg-red-100 text-red-700 border-red-200'],
                                ];
                                $statusBadge = $statusMap[$statusKey] ?? ['label' => strtoupper($statusKey), 'class' => 'bg-gray-100 text-gray-700 border-gray-200'];
                                $usageCount = (int) ($material->class_sessions_count ?? 0);
                                $usageBadge = $usageCount > 0
                                    ? ['label' => 'Digunakan (' . $usageCount . 'x)', 'class' => 'bg-blue-100 text-blue-700 border-blue-200']
                                    : ['label' => 'Belum digunakan', 'class' => 'bg-gray-100 text-gray-600 border-gray-200'];
                            @endphp
                            <div class="px-4 py-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-semibold text-gray-800">{{ $material->title }}</p>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full border {{ $statusBadge['class'] }}">{{ $statusBadge['label'] }}</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full border {{ $usageBadge['class'] }}">{{ $usageBadge['label'] }}</span>
                                </div>
                                <p class="text-xs text-gray-500">{{ $material->description }}</p>
                                <p class="text-xs text-gray-500">{{ $contentLabel }}</p>
                            </div>
                                <div class="flex items-center gap-2">
                                    @if($generatedByOwner)
                                        <a href="{{ route('kepsek.lesson-plans.materials.review', $material->id) }}" class="inline-flex items-center px-3 py-1.5 border border-indigo-200 text-xs font-semibold rounded-md text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                                            Review Materi
                                        </a>
                                    @else
                                        <button type="button" disabled class="inline-flex items-center px-3 py-1.5 border border-gray-200 text-xs font-semibold rounded-md text-gray-400 bg-gray-100 cursor-not-allowed">
                                            Review Materi
                                        </button>
                                        <span class="text-[11px] text-gray-400">Belum dibuat.</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="px-4 py-4 text-sm text-gray-500">Belum ada materi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
