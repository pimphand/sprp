<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight text-center sm:text-left">
            Laporan Pemasukan Kelas Anda
        </h2>
    </x-slot>

    <div class="space-y-6 sm:space-y-8 p-3 sm:p-6" 
         x-data="reportPage('{{ $initialRange }}', '{{ $initialKeyword }}')">

        {{-- ===============================
            REKAPITULASI PER JENIS BIAYA
        ================================ --}}
        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <button @click="openSummary = !openSummary" class="flex items-center text-left w-full sm:w-auto">
                        <h3 class="text-base sm:text-lg font-semibold">Rekapitulasi per Jenis Biaya</h3>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                             :class="{'rotate-180': openSummary}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Tombol range scrollable horizontal --}}
                    <div class="flex overflow-x-auto sm:flex-nowrap gap-1 border border-gray-200 rounded-lg p-1 hide-scrollbar">
                        <button @click="setRange('daily')" 
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'daily'}"
                                class="flex-shrink-0 px-3 py-1 text-xs sm:text-sm rounded-md">Hari Ini</button>
                        <button @click="setRange('weekly')" 
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'weekly'}"
                                class="flex-shrink-0 px-3 py-1 text-xs sm:text-sm rounded-md">7 Hari</button>
                        <button @click="setRange('monthly')" 
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'monthly'}"
                                class="flex-shrink-0 px-3 py-1 text-xs sm:text-sm rounded-md">Bulan Ini</button>
                        <button @click="setRange('yearly')" 
                                :class="{'bg-blue-600 text-white shadow': activeRange === 'yearly'}"
                                class="flex-shrink-0 px-3 py-1 text-xs sm:text-sm rounded-md">Tahun Ini</button>
                    </div>
                </div>

                <div x-show="openSummary" x-collapse>
                    <div id="summary-container">
                        @include('walikelas.reports.partials._summary_table', [
                            'summary' => $initialSummary,
                            'grandTotals' => $initialGrandTotals
                        ])
                    </div>
                </div>
            </div>
        </div>

        {{-- ===============================
             RINCIAN TRANSAKSI
        ================================ --}}
        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-between items-start sm:items-center">
                    <button @click="openTransactions = !openTransactions"
                            class="flex items-center text-left flex-grow sm:flex-grow-0 w-full sm:w-auto">
                        <h3 class="text-base sm:text-lg font-semibold">Rincian Transaksi</h3>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                             :class="{'rotate-180': openTransactions}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Pencarian --}}
                    <div class="w-full sm:w-auto sm:max-w-xs">
                        <input type="text" x-model.debounce.400ms="keyword"
                               placeholder="Cari Nama / NIS / No. Kwitansi…"
                               class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div x-show="openTransactions" x-collapse class="mt-4">
                    <div x-show="transactionsLoading" class="text-center py-10 text-gray-500">Memuat rincian transaksi...</div>
                    <div id="transactions-container" x-show="!transactionsLoading" class="overflow-x-auto">
                    @include('walikelas.reports.partials._transactions_table', [
                        'payments' => $initialTransactions,   {{-- <-- gunakan initialTransactions --}}
                        'showActions' => false,
                        'activeAcademicYearId' => $activeAcademicYearId
                    ])
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===============================
         SCRIPT INTERAKSI
    ================================ --}}
    @push('scripts')
    <script>
    function reportPage(initialRange, initialKeyword) {
        return {
            openSummary: true,
            openTransactions: false,
            activeRange: initialRange,
            keyword: initialKeyword,
            summaryLoading: false,
            transactionsLoading: false,
            transactionsLoaded: false,
            init() {
                this.$watch('keyword', () => this.fetchTransactions(1));
                this.$watch('openTransactions', (isOpen) => {
                    if (isOpen && !this.transactionsLoaded) {
                        this.fetchTransactions(1);
                        this.transactionsLoaded = true;
                    }
                });
                document.addEventListener('click', (e) => {
                const link = e.target.closest('#transactions-container nav[role="navigation"] a');
                if (!link) return;
                e.preventDefault();
                const page = new URL(link.href, window.location.origin).searchParams.get('page') || 1;
                this.fetchTransactions(page);
                });
            },
            setRange(range) {
                if (this.activeRange === range) return;
                this.activeRange = range;
                this.fetchSummary();
            },
                fetchSummary() {
                    const container = document.getElementById('summary-container');
                    const params = this._dateParams();

                    // efek fade-out halus
                    container.style.transition = 'opacity 0.25s ease';
                    container.style.opacity = '0.4';

                    fetch(`{{ route('walikelas.reports.ajax.summary') }}?${params.toString()}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.text())
                    .then(html => {
                        container.innerHTML = html;
                    })
                    .finally(() => {
                        // fade-in kembali
                        setTimeout(() => {
                            container.style.opacity = '1';
                        }, 200);
                    });
                },
                fetchTransactions(page = 1) {
                const container = document.getElementById('transactions-container');
                container.style.opacity = '0.5';
                const params = new URLSearchParams();
                if (this.keyword) params.set('keyword', this.keyword);
                params.set('page', page);

                fetch(`{{ route('walikelas.reports.ajax.transactions') }}?${params.toString()}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.text())
                .then(html => { container.innerHTML = html; })
                .finally(() => { container.style.opacity = '1'; });
                },
            _dateParams() {
                const params = new URLSearchParams();
                let startDate = new Date(), endDate = new Date();
                switch(this.activeRange){
                    case 'weekly': startDate.setDate(endDate.getDate() - 6); break;
                    case 'monthly': startDate = new Date(endDate.getFullYear(), endDate.getMonth(), 1); break;
                    case 'yearly': startDate = new Date(endDate.getFullYear(), 0, 1); break;
                }
                params.set('startDate', startDate.toISOString().split('T')[0]);
                params.set('endDate', endDate.toISOString().split('T')[0]);
                return params;
            },
        }
    }
    </script>
    <style>
        /* Hide scrollbar on range buttons for mobile */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush
</x-app-layout>
