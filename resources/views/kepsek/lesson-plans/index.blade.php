<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Modul Ajar (Kepala Sekolah)</h2>
            <form method="GET" class="flex items-center gap-2 text-sm">
                <select name="status" class="rounded border-gray-300 text-sm">
                    <option value="">Semua</option>
                </select>
                <button class="rounded bg-indigo-600 px-3 py-2 text-white text-sm">Filter</button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded border border-red-200 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="space-y-3 md:hidden">
            @forelse($plans as $plan)
                @php
                    $planTitle = preg_replace('/^master\\s*plan\\s*[-:]*\\s*/i', '', $plan->title ?? '');
                    $materialsTotal = (int) ($plan->materials_count ?? 0);
                    $approvedCount = (int) ($plan->approved_materials_count ?? 0);
                    $pendingCount = (int) ($plan->pending_materials_count ?? 0);
                    $rejectedCount = (int) ($plan->rejected_materials_count ?? 0);
                    $draftCount = (int) ($plan->draft_materials_count ?? 0);
                    $usedCount = (int) ($plan->used_materials_count ?? 0);
                    $approvalPercent = $materialsTotal > 0 ? round(($approvedCount / $materialsTotal) * 100) : 0;
                    $usagePercent = $materialsTotal > 0 ? round(($usedCount / $materialsTotal) * 100) : 0;
                @endphp
                <div class="rounded-lg border bg-white p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold text-gray-800">{{ $planTitle }}</div>
                            <div class="text-xs text-gray-500">Guru: {{ $plan->employee?->full_name ?? '-' }}</div>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            @if($plan->is_master)
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 border border-purple-200">Master Plan</span>
                            @endif
                            <a href="{{ route('kepsek.lesson-plans.show', $plan) }}" class="text-indigo-700 text-xs font-semibold">Detail</a>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px]">
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 border border-gray-200">Draft {{ $draftCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">Pending {{ $pendingCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 border border-green-200">Approved {{ $approvedCount }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 border border-red-200">Rejected {{ $rejectedCount }}</span>
                    </div>
                    <div class="space-y-2 text-xs text-gray-600">
                        <div>
                            <div class="flex items-center justify-between">
                                <span>Progres approval</span>
                                <span>{{ $approvedCount }}/{{ $materialsTotal }} ({{ $approvalPercent }}%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-gray-100">
                                <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $approvalPercent }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between">
                                <span>Progres penggunaan</span>
                                <span>{{ $usedCount }}/{{ $materialsTotal }} ({{ $usagePercent }}%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-gray-100">
                                <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $usagePercent }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-lg border bg-white px-4 py-6 text-center text-sm text-gray-500">Belum ada modul.</div>
            @endforelse
        </div>

        <div class="hidden md:block overflow-x-auto bg-white rounded-lg border">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Guru</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Master Plan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Progres Approval</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Progres Penggunaan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600">Status Modul</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($plans as $plan)
                        @php
                            $planTitle = preg_replace('/^master\\s*plan\\s*[-:]*\\s*/i', '', $plan->title ?? '');
                            $materialsTotal = (int) ($plan->materials_count ?? 0);
                            $approvedCount = (int) ($plan->approved_materials_count ?? 0);
                            $pendingCount = (int) ($plan->pending_materials_count ?? 0);
                            $rejectedCount = (int) ($plan->rejected_materials_count ?? 0);
                            $draftCount = (int) ($plan->draft_materials_count ?? 0);
                            $usedCount = (int) ($plan->used_materials_count ?? 0);
                            $approvalPercent = $materialsTotal > 0 ? round(($approvedCount / $materialsTotal) * 100) : 0;
                            $usagePercent = $materialsTotal > 0 ? round(($usedCount / $materialsTotal) * 100) : 0;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-800">{{ $plan->employee?->full_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800">
                                <div class="flex items-center gap-2">
                                    <span>{{ $planTitle }}</span>
                                    @if($plan->is_master)
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 border border-purple-200">Master Plan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                <div class="flex items-center justify-between">
                                    <span>{{ $approvedCount }}/{{ $materialsTotal }}</span>
                                    <span>{{ $approvalPercent }}%</span>
                                </div>
                                <div class="mt-1 h-2 w-full rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $approvalPercent }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                <div class="flex items-center justify-between">
                                    <span>{{ $usedCount }}/{{ $materialsTotal }}</span>
                                    <span>{{ $usagePercent }}%</span>
                                </div>
                                <div class="mt-1 h-2 w-full rounded-full bg-gray-100">
                                    <div class="h-2 rounded-full bg-indigo-500" style="width: {{ $usagePercent }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 border border-gray-200">Draft {{ $draftCount }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200">Pending {{ $pendingCount }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 border border-green-200">Approved {{ $approvedCount }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 border border-red-200">Rejected {{ $rejectedCount }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-right">
                                <a href="{{ route('kepsek.lesson-plans.show', $plan) }}" class="text-indigo-700 text-xs font-semibold">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada modul.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $plans->links() }}</div>
    </div>
</x-app-layout>
