{{-- resources/views/arrears/partials/bills_table.blade.php --}}
<p>Sehubungan dengan kewajiban administrasi keuangan siswa, dengan ini kami beritahukan bahwa siswa atas nama tersebut di atas masih memiliki tunggakan pembayaran sebagai berikut:</p>

<table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px;">
    <thead>
        <tr style="background-color: #f3f4f6;">
            <th style="padding: 8px; border: 1px solid #d1d5db; text-align: center;">No</th>
            <th style="padding: 8px; border: 1px solid #d1d5db; text-align: left;">Keterangan</th>
            <th style="padding: 8px; border: 1px solid #d1d5db; text-align: right;">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($processedBills as $bill)
        <tr>
            <td style="padding: 8px; border: 1px solid #d1d5db; text-align: center;">{{ $loop->iteration }}</td>
            <td style="padding: 8px; border: 1px solid #d1d5db;">
                {{ $bill->description ?? $bill->feeType->name }}
            </td>
            <td style="padding: 8px; border: 1px solid #d1d5db; text-align: right;">
                Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: #f3f4f6; font-weight: bold;">
            <td colspan="2" style="padding: 8px; border: 1px solid #d1d5db; text-align: right;">TOTAL TUNGGAKAN</td>
            <td style="padding: 8px; border: 1px solid #d1d5db; text-align: right;">
                Rp {{ number_format($totalArrears, 0, ',', '.') }}
            </td>
        </tr>
    </tfoot>
</table>

<p>Kami mohon kepada Bapak/Ibu Orang Tua/Wali Siswa untuk segera menyelesaikan administrasi tersebut.</p>