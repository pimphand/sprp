{{-- resources/views/curriculum/exams/check.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Verifikasi Kelayakan (Lihat Saja): {{ $student->full_name }}
        </h2>
        <p class="text-sm text-gray-600">Ujian: {{ $exam->name }}</p>
    </x-slot>

    @php
        /** @var \App\Models\User $u */
        $u = auth()->user();
        $readonly = true; // ★ RO SELALU untuk kurikulum & admin saat pakai prefix curriculum
        // Back:
        $backUrl = $u && $u->hasRole('admin_sekolah')
            ? route('admin.exams.index')
            : route('curriculum.exams.students.ro', $exam);
        $nonFinanceReqs = $requirements->where('type', '!=', 'finance');
    @endphp

    <div class="space-y-6">

        {{-- Flash messages (kalau ada) --}}
        @if(session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded-lg shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- KOLOM KIRI: FORM (dibuat non-editable) --}}
            <div class="lg:col-span-2 bg-white p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold border-b pb-2 mb-4">Syarat Non-Keuangan</h3>

                @forelse($nonFinanceReqs as $req)
                    @php
                        $checked = (bool) ($existingChecks->get($req->id) ?? false);
                        $notesVal = optional($existingChecks->firstWhere('requirement_id', $req->id))->notes ?? '';
                    @endphp
                    <div class="p-4 border rounded-md mb-3 bg-gray-50">
                        <label class="font-medium text-gray-800">{{ $req->description }}</label>

                        <div class="mt-2 flex items-center gap-3">
                            <span class="px-2 py-0.5 rounded-full text-xs border
                                {{ $checked ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }}">
                                {{ $checked ? 'Terpenuhi' : 'Tidak Terpenuhi' }}
                            </span>
                        </div>

                        @if($notesVal !== '')
                            <div class="mt-2 text-xs text-gray-600">
                                <span class="font-medium">Catatan:</span> {{ $notesVal }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Tidak ada syarat non-keuangan untuk ujian ini.</p>
                @endforelse

                <div class="mt-8 pt-6 border-t flex justify-between items-center">
                    <a id="btnBack"
                    href="{{ route('curriculum.exams.students.ro', $exam) }}"
                    class="text-sm text-gray-600 hover:underline">
                        &larr; Kembali
                    </a>
                </div>

                @push('scripts')
                <script>
                (function(){
                    const storageKey = 'ec_state_{{ $exam->id }}';
                    let st=null;
                    try { st = JSON.parse(sessionStorage.getItem(storageKey) || 'null'); } catch(e){}

                    const backA = document.getElementById('btnBack');
                    if (!backA) return;

                    // Base: halaman daftar siswa RO kurikulum
                    const url = new URL(@json(route('curriculum.exams.students.ro', $exam)), window.location.origin);

                    if (st && typeof st === 'object') {
                        if (st.q)        url.searchParams.set('q', st.q);
                        if (st.class_id) url.searchParams.set('class_id', st.class_id);
                        if (st.status)   url.searchParams.set('status', st.status);
                        // optional: kalau mau kembali menyorot baris yg terakhir dipilih
                        if (st.selected_id) url.searchParams.set('selected_id', st.selected_id);
                    }

                    backA.href = url.toString();
                })();
                </script>
                @endpush

                {{-- Keuangan (status saja; tanpa tombol aksi) --}}
                <div class="mt-8">
                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Syarat Keuangan</h3>
                    @php
                        $eligibilityService = app(\App\Services\ExamEligibilityService::class);
                        $financeResult = $eligibilityService->evaluate($student, $exam);
                        $isFinanceOk = $financeResult['details']['finance_ok'] ?? true;

                        $override = \App\Models\ExamEligibilityOverride::where('student_id', $student->id)
                            ->where('exam_type_id', $exam->id)
                            ->first();
                    @endphp

                    @if($isFinanceOk || ($override && $override->type === 'perjanjian_dibuat'))
                        <div class="p-4 bg-green-50 border border-green-200 rounded-md">
                            <p class="font-bold text-green-800">Syarat Keuangan Terpenuhi</p>
                            @if($override && $override->type === 'perjanjian_dibuat')
                                <p class="text-sm mt-1 text-green-700">
                                    <strong>Status:</strong>
                                    @if($override->from_dispensation ?? false)
                                        Perjanjian (Dispensasi Kepsek)
                                    @else
                                        Perjanjian (Langsung Panitia)
                                    @endif
                                    @if(!empty($override->agreement_date))
                                        — Tgl: {{ \Illuminate\Support\Carbon::parse($override->agreement_date)->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            @endif
                        </div>

                    @elseif($override && $override->type === 'dispensasi_disetujui')
                        <div class="mt-4 p-4 border-l-4 border-blue-400 bg-blue-50 rounded">
                            <p class="font-semibold text-blue-800">Tindak Lanjut Dispensasi</p>
                            <p class="text-sm text-blue-700">
                                (Informasi) Dispensasi telah disetujui oleh Kepala Sekolah.
                                Pembuatan perjanjian hanya dapat dilakukan oleh Panitia.
                            </p>
                        </div>

                    @else
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                            <p class="font-bold text-yellow-800 mb-1">
                                @if($override && $override->type === 'rujukan')
                                    Telah Dirujuk ke Kepala Sekolah
                                @else
                                    Syarat Keuangan Belum Terpenuhi
                                @endif
                            </p>
                            <p class="text-sm text-yellow-700">
                                Aksi (Buat Perjanjian / Rujuk) hanya dapat dilakukan oleh Panitia Ujian.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- KOLOM KANAN: RIWAYAT KEUANGAN --}}
            <div class="space-y-4">
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2">Referensi: Riwayat Keuangan Siswa</h3>
                    <div class="space-y-3 max-h-[70vh] overflow-y-auto pr-2">
                        @forelse($financialHistory as $bill)
                            <div class="text-sm">
                                <div class="flex justify-between">
                                    <span class="font-medium">{{ $bill->feeType->name }}</span>
                                    <span class="font-semibold">Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>Jatuh Tempo: {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</span>
                                    @if($bill->status === 'lunas')
                                        <span class="font-bold text-green-600">LUNAS</span>
                                    @else
                                        <span class="font-bold text-red-600">
                                            Sisa: Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500">Tidak ada riwayat keuangan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
