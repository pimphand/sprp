{{-- resources/views/yayasan/monitoring/daily_income.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Monitoring Pemasukan per Sekolah
        </h2>
    </x-slot>

    <div class="space-y-8"
         x-data="reportPage('{{ $initialRange }}', '{{ $initialKeyword }}', {{ (int)($selectedSchoolId ?? 0) }})"
         x-init="init()">

        {{-- REKAPITULASI --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">

                    {{-- Kiri: title + pilih sekolah --}}
                    <div class="flex items-center gap-3">
                        <button @click="openSummary = !openSummary" class="flex items-center text-left">
                            <h3 class="text-lg font-semibold">Rekapitulasi per Jenis Biaya</h3>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                                 :class="{'rotate-180': openSummary}" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Pilih sekolah --}}
                        <div class="flex items-center gap-2">
                            <select x-model="schoolId" class="rounded-md border-gray-300 text-sm shadow-sm">
                                @foreach($schools as $sch)
                                    <option value="{{ $sch->id }}">{{ $sch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Kanan: tombol range --}}
                    <div class="flex items-center border border-gray-200 rounded-lg p-1 space-x-1">
                        <button @click="setRange('daily')"
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'daily'}"
                                class="px-3 py-1 text-sm rounded-md">
                            Hari Ini
                        </button>
                        <button @click="setRange('weekly')"
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'weekly'}"
                                class="px-3 py-1 text-sm rounded-md">
                            7 Hari
                        </button>
                        <button @click="setRange('monthly')"
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'monthly'}"
                                class="px-3 py-1 text-sm rounded-md">
                            Bulan Ini
                        </button>
                        <button @click="setRange('six_months')"
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'six_months'}"
                                class="px-3 py-1 text-sm rounded-md">
                            6 Bulan
                        </button>
                        <button @click="setRange('yearly')"
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'yearly'}"
                                class="px-3 py-1 text-sm rounded-md">
                            Tahun Ini
                        </button>
                    </div>
                </div>

                <div x-show="openSummary" x-collapse x-transition.opacity.duration.300ms>
                    {{-- Pesan error jika koneksi / parsing gagal --}}
                    <template x-if="summaryError">
                        <div class="mb-3 rounded-md border-l-4 border-red-500 bg-red-50 p-3 text-sm text-red-700"
                             x-text="summaryError">
                        </div>
                    </template>

                    <div x-show="summaryLoading" class="text-sm text-gray-500">
                        Memuat rekap dari sekolah…
                    </div>

                    <div id="summary-container" x-show="!summaryLoading">
                        {{-- awalnya: data lokal, nanti diganti oleh hasil AJAX --}}
                        @include('reports.partials._summary_table', [
                            'summary'      => $initialSummary,
                            'grandTotals'  => $initialGrandTotals,
                        ])
                    </div>

                    <div class="mt-4 text-xs text-gray-500">
                        * Pembayaran Historis adalah data pembayaran manual dari sebelum sistem ini digunakan.
                    </div>
                </div>
            </div>
        </div>

        {{-- RINCIAN TRANSAKSI --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{ open: false }">
            <div class="p-6">
                <div class="flex flex-wrap gap-4 justify-between items-center">
                    <button @click="open = !open" class="flex items-center text-left flex-grow">
                        <h3 class="text-lg font-semibold">Rincian Transaksi (Default Tersembunyi)</h3>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                             :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="w-full sm:w-auto sm:max-w-xs">
                        <input type="text"
                               x-model.debounce.400ms="keyword"
                               placeholder="Cari Nama / NIS / No. Kwitansi…"
                               class="w-full form-input rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                </div>

                <div x-show="open" x-collapse x-transition.opacity.duration.300ms class="mt-4">
                    <template x-if="transactionsError">
                        <div class="mb-3 rounded-md border-l-4 border-red-500 bg-red-50 p-3 text-sm text-red-700"
                             x-text="transactionsError">
                        </div>
                    </template>

                    <div x-show="transactionsLoading" class="text-sm text-gray-500">
                        Memuat transaksi dari sekolah…
                    </div>

                    <div id="transactions-container" x-show="!transactionsLoading">
                        @include('reports.partials._transactions_table', [
                            'payments'             => $initialPayments,
                            'showActions'          => false,
                            'activeAcademicYearId' => $activeAcademicYearId,
                        ])
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- /space-y-8 --}}

    @push('scripts')
        <script>
            function reportPage(initialRange, initialKeyword, initialSchoolId) {
                return {
                    openSummary: true,
                    activeRange: initialRange,
                    keyword: initialKeyword,
                    schoolId: initialSchoolId, // jangan diganti null/nullish, biar id=1 tetap kebaca
                    summaryLoading: false,
                    transactionsLoading: false,
                    summaryError: '',
                    transactionsError: '',

                    init() {
                        if (!this.schoolId) {
                            return;
                        }

                        this.fetchSummary(false);
                        this.fetchTransactions(1, false);

                        this.$watch('keyword', () => this.fetchTransactions(1));
                        this.$watch('schoolId', () => {
                            if (!this.schoolId) return;
                            this.fetchSummary(false);
                            this.fetchTransactions(1, false);
                        });

                        // pagination AJAX
                        document.addEventListener('click', (e) => {
                            const link = e.target.closest('#transactions-container nav[role="navigation"] a, #transactions-pagination a');
                            if (!link) return;

                            e.preventDefault();
                            e.stopPropagation();

                            const page = new URL(link.href, window.location.origin).searchParams.get('page') || 1;
                            this.fetchTransactions(page, false);
                        });
                    },

                    setRange(range) {
                        if (this.activeRange === range) return;
                        this.activeRange = range;
                        if (!this.schoolId) return;
                        this.fetchSummary();
                    },

                    // --- HELPER: parse respon yang bisa berupa HTML langsung atau JSON { html: '...' } ---
                    _extractHtmlFromRaw(raw, errorTarget) {
                        let html = raw;

                        try {
                            const data = JSON.parse(raw);

                            // Jika server mengirim { html: '...' }
                            if (data && typeof data === 'object') {
                                if (data.html) {
                                    html = data.html;
                                } else if (data.message && !data.html) {
                                    // JSON error dari server sekolah
                                    this[errorTarget] = data.message;
                                    html = '';
                                }
                            }
                        } catch (e) {
                            // raw bukan JSON, biarkan apa adanya (HTML biasa)
                        }

                        return html;
                    },

                    async fetchSummary(showLoading = true) {
                        if (!this.schoolId) return;

                        const summaryEl = document.getElementById('summary-container');

                        if (showLoading) {
                            this.summaryLoading = true;
                            summaryEl.style.opacity = '0.4';
                            summaryEl.style.transition = 'opacity 0.25s ease';
                        }

                        const params = this._dateParams();
                        params.set('school_id', this.schoolId);

                        try {
                            const r = await fetch(
                                `{{ route('yayasan.monitoring.daily_income.summary') }}?${params.toString()}`,
                                { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
                            );

                            if (!r.ok) {
                                this.summaryError = `Gagal memuat rekap dari sekolah (status ${r.status}).`;
                                summaryEl.innerHTML = '';
                                return;
                            }

                            const raw  = await r.text();
                            const html = this._extractHtmlFromRaw(raw, 'summaryError');

                            if (!this.summaryError) {
                                summaryEl.innerHTML = html;

                                summaryEl.style.opacity = '0';
                                requestAnimationFrame(() => {
                                    summaryEl.style.transition = 'opacity 0.35s ease';
                                    summaryEl.style.opacity = '1';
                                });
                            } else {
                                summaryEl.innerHTML = '';
                            }
                        } catch (err) {
                            this.summaryError = 'Gagal memuat rekap dari sekolah: ' + (err.message || 'Unknown error');
                            summaryEl.innerHTML = '';
                        } finally {
                            this.summaryLoading = false;
                        }
                    },

                    async fetchTransactions(page = 1, showLoading = true) {
                        if (!this.schoolId) return;

                        if (showLoading) this.transactionsLoading = true;

                        const params = new URLSearchParams();
                        if (this.keyword) params.set('keyword', this.keyword);
                        params.set('school_id', this.schoolId);
                        if (page) params.set('page', page);

                        try {
                            const r = await fetch(
                                `{{ route('yayasan.monitoring.daily_income.transactions') }}?${params.toString()}`,
                                { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
                            );

                            if (!r.ok) {
                                this.transactionsError = `Gagal memuat transaksi dari sekolah (status ${r.status}).`;
                                document.getElementById('transactions-container').innerHTML = '';
                                return;
                            }

                            const raw  = await r.text();
                            const html = this._extractHtmlFromRaw(raw, 'transactionsError');

                            if (!this.transactionsError) {
                                document.getElementById('transactions-container').innerHTML = html;
                            } else {
                                document.getElementById('transactions-container').innerHTML = '';
                            }
                        } catch (err) {
                            this.transactionsError = 'Gagal memuat transaksi dari sekolah: ' + (err.message || 'Unknown error');
                            document.getElementById('transactions-container').innerHTML = '';
                        } finally {
                            this.transactionsLoading = false;
                        }
                    },

                    _dateParams() {
                        const params   = new URLSearchParams();
                        let startDate  = new Date();
                        let endDate    = new Date();

                        switch (this.activeRange) {
                            case 'daily':
                                break;
                            case 'weekly':
                                startDate.setDate(endDate.getDate() - 6);
                                break;
                            case 'monthly':
                                startDate = new Date(endDate.getFullYear(), endDate.getMonth(), 1);
                                break;
                            case 'six_months':
                                startDate = new Date(endDate.getFullYear(), endDate.getMonth() - 5, 1);
                                break;
                            case 'yearly':
                                startDate = new Date(endDate.getFullYear(), 0, 1);
                                break;
                        }

                        params.set('startDate', startDate.toISOString().split('T')[0]);
                        params.set('endDate',   endDate.toISOString().split('T')[0]);

                        return params;
                    },
                }
            }
        </script>
    @endpush
</x-app-layout>
