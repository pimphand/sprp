<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Biaya</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nominal</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Target Tingkat</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jml. Tagihan</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @forelse($feeTypes as $ft)
            <tr>
                <td class="px-4 py-2">{{ $ft->type === 'bulanan' ? 'SPP' : $ft->name }}</td>
                <td class="px-4 py-2">Rp {{ number_format($ft->amount,0,',','.') }}</td>
                <td class="px-4 py-2">
                    @php
                        $tg = $ft->target_grade_level;
                        echo $tg === 'semua' ? 'X, XI, XII' : ($tg === 'individual' ? 'individual' : str_replace(',', ', ', $tg));
                    @endphp
                </td>
                <td class="px-4 py-2">{{ $ft->entries_count ?? $ft->bills_count ?? 0 }}</td>
<td class="px-4 py-2 space-x-3">
    @php
        $locked = $ft->payments_count > 0; // sudah dihitung via withCount di controller
    @endphp

    {{-- Tombol Edit: tetap aktif walau ada pembayaran --}}
    <button
        onclick="openModal(
            'Edit Jenis Biaya',
            '{{ route('bendahara.historical-payments.fee-types.edit', $ft) }}',
            '{{ route('bendahara.historical-payments.fee-types.update', $ft) }}',
            'PUT'
        )"
        class="text-indigo-600 hover:text-indigo-900 font-medium"
        title="{{ $locked ? 'Edit daftar siswa & opsi opsional (jenis biaya sudah memiliki pembayaran)' : 'Edit data jenis biaya' }}">
        Edit
    </button>

    {{-- Tombol Hapus: nonaktif jika sudah ada pembayaran --}}
    @if(!$locked)
        <button
            onclick="deleteFeeType({{ $ft->id }}, @js($ft->name))"
            class="text-red-600 hover:text-red-900 font-medium">
            Hapus
        </button>
    @else
        <button
            class="text-red-600 font-medium opacity-50 cursor-not-allowed"
            disabled
            title="Tidak bisa dihapus karena sudah ada pembayaran">
            Hapus
        </button>
    @endif
</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data jenis biaya.</td>
            </tr>
        @endforelse
    </tbody>
</table>
