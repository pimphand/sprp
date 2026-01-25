<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-indigo-500 font-bold">Riwayat Revisi</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Versi #{{ $version->version_number }} - {{ \Illuminate\Support\Str::limit($material->title, 60) }}
                </h2>
                <p class="text-xs text-gray-500">
                    Dibuat {{ optional($version->created_at)->diffForHumans() }} oleh {{ $version->creator->name ?? 'Tidak diketahui' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('lesson-plans.material.editor', $material->id) }}" class="text-sm px-3 py-2 rounded-full border border-gray-200 bg-white hover:bg-gray-50 text-gray-700">
                    Kembali ke Editor
                </a>
                <form method="POST" action="{{ route('lesson-plans.material.versions.restore', [$material->id, $version->id]) }}">
                    @csrf
                    <button type="submit" class="text-sm px-3 py-2 rounded-full bg-indigo-600 text-white hover:bg-indigo-700 shadow">
                        Pulihkan Versi Ini
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-2xl border border-gray-100 overflow-hidden">
            <div class="p-4 border-b flex flex-wrap gap-3 justify-between">
                <div class="flex items-center gap-3">
                    @php
                        $badge = match($version->action_type ?? 'MANUAL_EDIT') {
                            'AI_REFINE' => ['AI Refine', 'bg-purple-100 text-purple-700 border-purple-200'],
                            'AI_GENERATE' => ['AI Generate', 'bg-indigo-100 text-indigo-700 border-indigo-200'],
                            default => ['Manual Edit', 'bg-blue-100 text-blue-700 border-blue-200'],
                        };
                    @endphp
                    <span class="text-xs px-3 py-1 rounded-full border {{ $badge[1] }}">{{ $badge[0] }}</span>
                    @if(!empty($version->user_prompt))
                        <span class="text-[11px] text-gray-600 italic">“{{ \Illuminate\Support\Str::limit($version->user_prompt, 120) }}”</span>
                    @endif
                </div>
                <div class="text-xs text-gray-500">
                    Dibuat: {{ optional($version->created_at)->format('d M Y H:i') }}
                </div>
            </div>
            <div class="p-6 prose max-w-none">
                {!! $version->content_snapshot !!}
            </div>
        </div>
    </div>
</x-app-layout>
