<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Aktivitas</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div id="activity-filter" class="bg-white shadow-sm sm:rounded-lg p-4 sticky top-0 z-30">
                @php
                    $targetLabels = $targetMap ?? [];
                    $today = now()->toDateString();
                    $last7 = now()->subDays(6)->toDateString();
                    $last30 = now()->subDays(29)->toDateString();
                @endphp
                <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs text-gray-500">Cari</label>
                        <input type="text" name="q" value="{{ request('q') }}"
                               class="border-gray-300 rounded text-sm px-2 py-1.5 w-full sm:w-64"
                               placeholder="Aksi atau deskripsi">
                    </div>
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs text-gray-500">User</label>
                        <input type="text" name="user" value="{{ request('user') }}"
                               class="border-gray-300 rounded text-sm px-2 py-1.5 w-full sm:w-48"
                               placeholder="Nama atau email">
                    </div>
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs text-gray-500">Target</label>
                        <input type="text" name="subject" value="{{ request('subject') }}" list="target-options"
                               class="border-gray-300 rounded text-sm px-2 py-1.5 w-full sm:w-44"
                               placeholder="Kalender Pendidikan">
                        <datalist id="target-options">
                            @foreach($targetLabels as $label)
                                <option value="{{ $label }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs text-gray-500">Dari</label>
                        <input type="date" name="from" value="{{ request('from') }}"
                               class="border-gray-300 rounded text-sm px-2 py-1.5 w-full sm:w-auto">
                    </div>
                    <div class="w-full sm:w-auto">
                        <label class="block text-xs text-gray-500">Sampai</label>
                        <input type="date" name="to" value="{{ request('to') }}"
                               class="border-gray-300 rounded text-sm px-2 py-1.5 w-full sm:w-auto">
                    </div>
                    <input type="hidden" name="action" value="{{ request('action') }}">
                    <button type="submit"
                            class="w-full sm:w-auto px-3 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                        Filter
                    </button>
                    <div class="w-full flex flex-wrap items-center gap-2 text-xs text-gray-500">
                        <span>Quick:</span>
                        <a href="{{ request()->fullUrlWithQuery(['from' => $today, 'to' => $today]) }}"
                           class="text-indigo-600 hover:underline">Hari ini</a>
                        <a href="{{ request()->fullUrlWithQuery(['from' => $last7, 'to' => $today]) }}"
                           class="text-indigo-600 hover:underline">7 hari</a>
                        <a href="{{ request()->fullUrlWithQuery(['from' => $last30, 'to' => $today]) }}"
                           class="text-indigo-600 hover:underline">30 hari</a>
                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="text-gray-500 hover:underline">Reset</a>
                    </div>
                </form>

                <div class="hidden md:block mt-4 border-t pt-3">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm table-fixed">
                            <colgroup>
                                <col class="w-36">
                                <col class="w-56">
                                <col class="w-56">
                                <col>
                            </colgroup>
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="text-left px-3 py-2">Waktu</th>
                                    <th class="text-left px-3 py-2">User</th>
                                    <th class="text-left px-3 py-2">Target</th>
                                    <th class="text-left px-3 py-2">Deskripsi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm table-fixed hidden md:table">
                    <colgroup>
                        <col class="w-36">
                        <col class="w-56">
                        <col class="w-56">
                        <col>
                    </colgroup>
                    <thead class="sr-only">
                        <tr>
                            <th class="text-left px-3 py-2">Waktu</th>
                            <th class="text-left px-3 py-2">User</th>
                            <th class="text-left px-3 py-2">Target</th>
                            <th class="text-left px-3 py-2">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                if ($log->subject_type) {
                                    $label = $targetLabels[$log->subject_type] ?? \Illuminate\Support\Str::afterLast($log->subject_type, '\\');
                                    $target = $label . ($log->subject_id ? ' #' . $log->subject_id : '');
                                } else {
                                    $target = '-';
                                }
                            @endphp
                            <tr class="border-t">
                                <td class="px-3 py-2 text-gray-600 whitespace-nowrap">
                                    {{ $log->created_at?->format('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $log->user?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-2 text-gray-600">
                                    {{ $target }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $log->description ?? '-' }}
                                    @if(!empty($log->meta['route'] ?? null))
                                        <div class="text-xs text-gray-500">Route: {{ $log->meta['route'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-gray-500">Belum ada log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="md:hidden divide-y">
                    @forelse($logs as $log)
                        @php
                            if ($log->subject_type) {
                                $label = $targetLabels[$log->subject_type] ?? \Illuminate\Support\Str::afterLast($log->subject_type, '\\');
                                $target = $label . ($log->subject_id ? ' #' . $log->subject_id : '');
                            } else {
                                $target = '-';
                            }
                        @endphp
                        <div class="p-3 space-y-1">
                            <div class="text-xs text-gray-500">{{ $log->created_at?->format('d M Y H:i') ?? '-' }}</div>
                            <div class="text-sm font-semibold">{{ $log->user?->name ?? '-' }}</div>
                            <div class="text-xs text-gray-600">Target: {{ $target }}</div>
                            <div class="text-sm">{{ $log->description ?? '-' }}</div>
                            @if(!empty($log->meta['route'] ?? null))
                                <div class="text-xs text-gray-500">Route: {{ $log->meta['route'] }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-gray-500">Belum ada log.</div>
                    @endforelse
                </div>
            </div>

            <div>
                {{ $logs->links() }}
            </div>
        </div>
    </div>

</x-app-layout>
