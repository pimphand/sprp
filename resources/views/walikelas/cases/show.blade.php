<x-app-layout>
    @php
        $caseRoutePrefix = $caseRoutePrefix ?? 'walikelas.cases';
        $scopeLabel = $scopeLabel ?? ($homeroomClass->name ?? 'Kelas');
        $classLabel = $classLabel ?? ($homeroomClass->name ?? '-');
    @endphp
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Catatan Kasus Siswa: {{ $student->full_name }} ({{ $student->nis }}) - Kelas {{ $classLabel }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        {{-- Notifikasi --}}
        @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

        {{-- Form Tambah Kasus Baru --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Tambah Catatan Kasus Baru</h3>

            <form action="{{ route($caseRoutePrefix . '.store', $student) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('walikelas.cases._form', ['case' => new \App\Models\StudentCase()]) 

                <div class="mt-4 text-right">
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Simpan Catatan Baru
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Kasus --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Riwayat Kasus</h3>

            @if($student->cases->isEmpty())
                <p class="text-gray-500 text-center">Belum ada catatan kasus untuk siswa ini.</p>
            @else
                <div class="space-y-4">
                    @foreach($student->cases as $case)
                        <div class="border rounded-md p-4 {{ $loop->odd ? 'bg-gray-50' : '' }}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="font-semibold">
                                        {{ $case->case_date->isoFormat('dddd, D MMMM YYYY') }}
                                    </span>
                                    <span class="text-sm text-gray-600 ml-2">
                                        (Dicatat oleh: {{ $case->recorder->full_name ?? 'N/A' }})
                                    </span>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route($caseRoutePrefix . '.edit', $case) }}" 
                                       class="text-sm text-yellow-600 hover:underline">Edit</a>

                                    <form action="{{ route($caseRoutePrefix . '.destroy', $case) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Anda yakin ingin menghapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-sm text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="space-y-2 text-sm leading-relaxed">
                                <div>
                                    <strong>Deskripsi Masalah:</strong><br>
                                    {{ nl2br(e($case->description)) }}
                                </div>

                                @if($case->handling_steps)
                                    <div>
                                        <strong>Penanganan:</strong><br>
                                        {{ nl2br(e($case->handling_steps)) }}
                                    </div>
                                @endif

                                @if($case->decision)
                                    <div>
                                        <strong>Keputusan/Hasil:</strong><br>
                                        {{ nl2br(e($case->decision)) }}
                                    </div>
                                @endif
                            </div>

                            @if($case->agreement_letter_path)
                                <div class="mt-3 text-sm">
                                    <strong>Surat Perjanjian:</strong> 
                                    <a href="{{ route($caseRoutePrefix . '.download.agreement', $case->id) }}" 
                                       class="text-blue-600 hover:underline ml-1">
                                        Download File
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mt-6 border-t pt-4">
                <a href="{{ $backUrl ?? route($caseRoutePrefix . '.index') }}" 
                   class="text-blue-600 hover:underline">
                    &larr; Kembali ke Daftar Siswa
                </a>
            </div>
        </div>
    </div>

    {{-- Restore Scroll Posisi Ketika Kembali ke Daftar --}}
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const pos = sessionStorage.getItem('scrollPos');
        if (pos) {
            window.scrollTo(0, parseInt(pos));
            sessionStorage.removeItem('scrollPos');
        }
    });
    </script>
    @endpush
</x-app-layout>
