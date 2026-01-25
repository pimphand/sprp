{{-- resources/views/kepsek/surat/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">
                    Detail Surat Keluar
                </h2>
                <p class="text-sm text-gray-500">
                    {{ $letter->subject }}
                </p>
            </div>

            <a href="{{ route('kepsek.surat.index') }}"
               class="inline-flex items-center gap-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 text-sm">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        <div class="bg-white shadow-sm rounded-lg p-4 space-y-2">
            <div class="flex flex-wrap gap-4">
                <div class="w-full md:w-1/2 space-y-1">
                    <div><span class="font-semibold">Nomor:</span> {{ $letter->number ?? '—' }}</div>
                    <div><span class="font-semibold">Perihal:</span> {{ $letter->subject }}</div>
                    <div><span class="font-semibold">Tujuan:</span> {{ $letter->recipient ?? '-' }}</div>
                    <div><span class="font-semibold">Divisi:</span> {{ $letter->division?->name ?? '-' }}</div>
                </div>
                <div class="w-full md:w-1/2 space-y-1">
                    <div><span class="font-semibold">Dibuat Oleh:</span> {{ $letter->creator?->name ?? '-' }}</div>
                    <div><span class="font-semibold">Dibuat Tanggal:</span> {{ $letter->created_at?->translatedFormat('d F Y H:i') }}</div>
                    <div><span class="font-semibold">Status:</span>
                        <span class="inline-flex px-2 py-0.5 rounded text-xs bg-gray-100">
                            {{ strtoupper($letter->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-4 space-y-3">
            <h3 class="font-semibold text-gray-800 mb-2">Aksi</h3>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('surat.preview', $letter) }}"
                   target="_blank"
                   class="inline-flex items-center rounded px-3 py-2 border border-indigo-500 text-indigo-600 hover:bg-indigo-50 text-sm">
                    Preview Surat (TTE / Draft)
                </a>

                @if($letter->status === 'pending')
                    <a href="{{ route('surat.approval', $letter) }}"
                       class="inline-flex items-center rounded px-3 py-2 bg-blue-600 text-white hover:bg-blue-700 text-sm">
                        Buka Halaman Persetujuan
                    </a>
                @endif

                @if($letter->source_type === \App\Models\Letter::SOURCE_EXTERNAL && $letter->first_scan_url)
                    <a href="{{ $letter->first_scan_url }}"
                       target="_blank"
                       class="inline-flex items-center rounded px-3 py-2 border border-slate-500 text-slate-700 hover:bg-slate-50 text-sm">
                        Lihat Scan
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
