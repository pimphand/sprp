<div class="overflow-x-auto border rounded-lg">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 text-left font-semibold">Jenis Biaya</th>
                <th class="py-2 px-4 text-right font-semibold">Pemb. Tunai</th>
                <th class="py-2 px-4 text-right font-semibold">Pemb. Transfer</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($summary as $row)
            <tr>
                <td class="py-2 px-4">{{ $row->fee_type_name }}</td>
                <td class="py-2 px-4 text-right">Rp {{ number_format($row->total_tunai, 0, ',', '.') }}</td>
                <td class="py-2 px-4 text-right">Rp {{ number_format($row->total_transfer, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="py-4 text-center text-gray-500">Tidak ada data pemasukan pada rentang tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot class="bg-gray-200 font-bold">
            <tr>
                <td class="py-2 px-4 text-left">GRAND TOTAL</td>
                <td class="py-2 px-4 text-right">Rp {{ number_format($grandTotals['tunai'], 0, ',', '.') }}</td>
                <td class="py-2 px-4 text-right">Rp {{ number_format($grandTotals['transfer'], 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>