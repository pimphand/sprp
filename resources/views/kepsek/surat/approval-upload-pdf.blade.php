<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl">
                    Persetujuan Surat (Upload PDF)
                </h2>
                <p class="text-xs text-gray-500">
                    Nomor: {{ $letter->number ?? 'Belum terbit' }} ·
                    Status: {{ strtoupper($letter->status) }}
                </p>
            </div>

            {{-- Kembali ke index kepsek --}}
            <a href="{{ route('kepsek.surat.index') }}"
               class="inline-flex items-center px-3 py-1.5 text-xs rounded border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    @php
        $today = ($letter->approved_at ?? now())->translatedFormat('d F Y');
        // [PERBAIKAN 1] Ambil data halaman tanda tangan dari layout_meta
        $signaturePages = $letter->layout_meta['signature_pages'] ?? [];
    @endphp

    <div class="max-w-[96%] mx-auto py-6"
         x-data="{
            signatureType: '{{ $uiSignatureType }}',
            cityName: @js($cityName),
            currentDate: @js($today),
            datePosition: @js($datePosition),
         }">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                <strong class="font-bold">Gagal!</strong>
                <ul class="list-disc pl-4 mt-1">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- SIDEBAR KEPUTUSAN KEPSEK --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- Rangkuman surat --}}
                <div class="bg-white rounded shadow p-4">
                    <h3 class="font-bold text-gray-700 mb-3 border-b pb-2 text-sm">
                        Rangkuman Surat
                    </h3>

                    <dl class="text-xs text-gray-600 space-y-1">
                        <div>
                            <dt class="font-semibold inline-block w-20">Nomor</dt>
                            <dd class="inline-block">: {{ $letter->number ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold inline-block w-20">Perihal</dt>
                            <dd class="inline-block">: {{ $letter->subject }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold inline-block w-20">Penerima</dt>
                            <dd class="inline-block">: {{ $letter->recipient ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold inline-block w-20">Pembuat</dt>
                            <dd class="inline-block">: {{ $letter->creator->name ?? '-' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 border-t pt-3 text-xs">
                        <div class="font-semibold mb-1">Jenis Tanda Tangan</div>
                        <p class="text-gray-700">
                            <span x-show="signatureType === 'local'">TTE Lokal (QR)</span>
                            <span x-show="signatureType === 'certified'">TTE Tersertifikasi</span>
                            <span x-show="signatureType === 'wet'">Tanda Tangan Basah</span>
                        </p>
                        
                        {{-- Info Halaman Tanda Tangan --}}
                        <div class="mt-2">
                            <span class="font-semibold">Halaman TTD:</span>
                            @if(count($signaturePages) > 0)
                                {{ implode(', ', $signaturePages) }}
                            @else
                                <span class="text-gray-400 italic">Semua / Default</span>
                            @endif
                        </div>

                        <p class="mt-2 text-[11px] text-gray-500">
                            Jenis tanda tangan dan posisi halaman ditentukan oleh operator.
                        </p>
                    </div>
                </div>

                {{-- Tombol Setujui / Kembalikan --}}
                <div class="bg-white rounded shadow p-4 space-y-3">
                    <form method="post" action="{{ route('kepsek.surat.approve', $letter) }}">
                        @csrf
                        <button type="submit"
                                class="w-full px-3 py-2 rounded bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                            Setujui &amp; Terbitkan
                        </button>
                    </form>

                    <form method="post" action="{{ route('kepsek.surat.send-back', $letter) }}">
                        @csrf
                        <textarea name="rejection_note" rows="3"
                                  class="w-full border rounded text-xs p-2 mb-2"
                                  placeholder="Catatan pengembalian (wajib)."></textarea>
                        <button type="submit"
                                class="w-full px-3 py-2 rounded bg-red-600 text-white text-sm font-semibold hover:bg-red-700">
                            Kembalikan untuk Revisi
                        </button>
                    </form>
                </div>
            </div>

            {{-- AREA KANAN: PREVIEW PDF.JS --}}
            <div class="lg:col-span-9">
                <div class="bg-gray-100 rounded-lg border p-3 min-h-[80vh]">
                    @if(!$pdfUrl)
                        <div class="h-full flex items-center justify-center text-gray-400">
                            PDF belum tersedia.
                        </div>
                    @else
                        {{-- Template blok tanda tangan --}}
                        <template id="signature-template">
                            <div id="signature-root" class="w-full">
                                @include('surat.partials.upload-pdf-signature-preview-block', [
                                    'letter' => $letter,
                                    'school' => $school,
                                    'qrCode' => $qrCode,
                                ])
                            </div>
                        </template>

                        <div id="pdf-container"
                             class="space-y-6 overflow-auto max-h-[78vh] bg-gray-100 p-3">
                            {{-- Halaman PDF akan dirender di sini --}}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- PDF.js + rendering --}}
    @if($pdfUrl)
        <script src="{{ asset('pdfjs/build/pdf.min.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const url       = @json($pdfUrl);
                const container = document.getElementById('pdf-container');
                const tmpl      = document.getElementById('signature-template');
                
                // [PERBAIKAN 2] Ambil data halaman dari PHP ke JS
                // Convert ke Number agar pembandingan tipe datanya aman
                const signaturePages = @json($signaturePages).map(Number);

                if (!url || !container || !tmpl) return;

                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    '{{ asset('pdfjs/build/pdf.worker.min.js') }}';

                const sigTemplateNode = tmpl.content.querySelector('#signature-root');

                const loadingTask = pdfjsLib.getDocument(url);

                loadingTask.promise.then(async function (pdf) {
                    for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                        const page     = await pdf.getPage(pageNum);
                        const viewport = page.getViewport({ scale: 1.3 });

                        const pageWrapper = document.createElement('div');
                        pageWrapper.className = 'flex justify-center mb-4';

                        const pageInner = document.createElement('div');
                        pageInner.className =
                            'relative bg-white shadow border rounded overflow-hidden';

                        pageInner.style.width  = viewport.width  + 'px';
                        pageInner.style.height = viewport.height + 'px';

                        const canvas  = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        canvas.width  = viewport.width;
                        canvas.height = viewport.height;
                        canvas.className = 'block w-full h-full';

                        pageInner.appendChild(canvas);

                        // Tempel blok tanda tangan
                        if (sigTemplateNode) {
                            const sigNode = sigTemplateNode.cloneNode(true);
                            sigNode.classList.add(
                                'absolute',
                                'left-0',
                                'right-0',
                                'bottom-0'
                            );

                            // [PERBAIKAN 3] Logika Filter Halaman
                            // Jika user sudah memilih halaman (array tidak kosong),
                            // dan halaman ini TIDAK ada dalam daftar pilihan,
                            // maka sembunyikan blok tanda tangan.
                            if (signaturePages.length > 0 && !signaturePages.includes(pageNum)) {
                                const sigBlock = sigNode.querySelector('.signature-block');
                                if (sigBlock) {
                                    sigBlock.style.display = 'none';
                                }
                                // Catatan: Footer (.archive-footer) tetap tampil atau ikut hilang
                                // tergantung struktur HTML di partials. 
                                // Kode ini hanya menyembunyikan visual tanda tangan.
                            }

                            pageInner.appendChild(sigNode);
                        }

                        pageWrapper.appendChild(pageInner);
                        container.appendChild(pageWrapper);

                        page.render({
                            canvasContext: context,
                            viewport: viewport
                        });

                        if (window.Alpine && Alpine.initTree) {
                            Alpine.initTree(pageWrapper);
                        }
                    }
                }).catch(function (reason) {
                    console.error('Error loading PDF: ', reason);
                    container.innerHTML =
                        '<div class="text-red-500 text-sm">Gagal memuat PDF.</div>';
                });
            });
        </script>
    @endif

    {{-- CSS blok tanda tangan (copy dari upload-pdf-preview) --}}
    @push('styles')
        <style>
            .signature-block p {
                margin-bottom: 0;
                line-height: 1.15 !important;
            }

            .archive-footer {
                position: relative;
                bottom: 0;
                left: 0;
                right: 0;
                border-top: 1px solid #d2cdcd;
                padding-top: 5px;
                display: flex;
                gap: 15px;
                align-items: flex-start;
            }

            .archive-qr-wrapper {
                width: 70px;
                height: 70px;
                border: 1px dashed #ccc;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #f9fafb;
            }

            .archive-qr-wrapper svg,
            .signature-qr svg {
                width: 100% !important;
                height: 100% !important;
                display: block;
            }

            .tte-official-box {
                border: 2px solid #000;
                border-radius: 15px;
                padding: 10px 15px;
                display: flex;
                align-items: center;
                gap: 15px;
                background: #fff;
                min-width: 320px;
                max-width: 380px;
            }

            .tte-official-logo img {
                width: 55px;
                height: 55px;
                object-fit: contain;
            }

            .tte-blue-title {
                color: #0033cc;
                font-size: 7pt;
                font-weight: bold;
                text-transform: uppercase;
                line-height: 1.2;
                margin-bottom: 2px;
            }

            .tte-black-role {
                font-size: 8pt;
                font-weight: bold;
                text-transform: uppercase;
                color: #000;
                line-height: 1.2;
                margin-bottom: 12px;
            }

            .tte-signer-name {
                font-size: 9pt;
                font-weight: bold;
                text-decoration: underline;
                color: #000;
                line-height: 1.2;
            }

            .tte-signer-nip {
                font-size: 9pt;
                color: #000;
                line-height: 1.2;
            }
        </style>
    @endpush
</x-app-layout>