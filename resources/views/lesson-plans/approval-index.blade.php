<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Approval RPP</h2>
            <form method="GET" class="flex items-center gap-2 text-sm">
                <select name="status" class="rounded border-gray-300 text-sm">
                    <option value="">Semua</option>
                    <option value="draft" @selected($status==='draft')>Draft</option>
                    <option value="pending" @selected($status==='pending')>Pending</option>
                    <option value="approved" @selected($status==='approved')>Approved</option>
                    <option value="rejected" @selected($status==='rejected')>Rejected</option>
                </select>
                <button class="rounded bg-indigo-600 px-3 py-2 text-white text-sm">Filter</button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto bg-white rounded-lg border">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Guru</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Mapel/Kelas</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-2 text-right text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($plans as $plan)
                        @php
                            $subjectName = $plan->classSubject?->subject?->name ?? $plan->subject?->name ?? '-';
                            $className = $plan->classSubject?->studentClass?->name ?? ($plan->grade_level ? 'Tingkat ' . $plan->grade_level : '-');
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $plan->employee?->full_name ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $subjectName }} - {{ $className }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ strtoupper($plan->status) }}</td>
                            <td class="px-4 py-2 text-sm text-right space-x-2">
                                <a href="{{ route('lesson-plans.approval.preview', $plan) }}" class="text-indigo-700 text-xs">Preview</a>
                                @if($plan->status === 'pending')
                                    <form method="POST" action="{{ route('lesson-plans.approval.approve', $plan) }}" class="inline">@csrf<button class="text-emerald-700 text-xs">Setujui</button></form>
                                    <form method="POST" action="{{ route('lesson-plans.approval.reject', $plan) }}" class="inline">@csrf<textarea name="review_notes" required class="hidden"></textarea><button class="text-rose-700 text-xs" onclick="return confirm('Tolak RPP ini? Tambahkan catatan di detail.')">Tolak</button></form>
                                @endif
                                @if($plan->status === 'approved')
                                    <a href="{{ route('lesson-plans.approval.pdf', $plan) }}" class="text-indigo-700 text-xs">PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada RPP.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $plans->links() }}</div>
    </div>
</x-app-layout>
