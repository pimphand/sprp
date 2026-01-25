<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Rencana Pembelajaran</h2>
            <div class="text-sm text-gray-600">TA: {{ $activeYear->name ?? '-' }} @if(!($activeYear->is_active ?? false))<span class="text-rose-700">(Non-aktif)</span>@endif</div>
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
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Kelas</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Mapel</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-2 text-right text-xs font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($plans as $plan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $plan->classSubject?->studentClass?->name ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">{{ $plan->classSubject?->subject?->name ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm text-gray-800">
                                <span class="rounded px-2 py-1 text-xs font-semibold
                                    {{ $plan->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($plan->status === 'pending' ? 'bg-amber-100 text-amber-700' : ($plan->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-gray-100 text-gray-700')) }}">
                                    {{ strtoupper($plan->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-sm text-right space-x-2">
                                <a href="{{ route('lesson-plans.preview', $plan) }}" class="text-indigo-700 text-xs">Preview</a>
                                @if($plan->academicYear?->is_active)
                                    <a href="{{ route('lesson-plans.edit', $plan) }}" class="text-indigo-700 text-xs">Edit</a>
                                @endif
                                @if($plan->status === 'approved')
                                    <a href="{{ route('lesson-plans.pdf', $plan) }}" class="text-indigo-700 text-xs">PDF</a>
                                @endif
                                @if($plan->academicYear?->is_active && ($plan->status === 'draft' || $plan->status === 'rejected'))
                                    <form method="POST" action="{{ route('lesson-plans.submit', $plan) }}" class="inline">
                                        @csrf
                                        <button class="text-emerald-700 text-xs">Kirim Approval</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada mapel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
