<table>
    <thead>
        <tr>
            <th>NIS</th>
            <th>Nama Siswa</th>
            @foreach($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($studentsData as $row)
            <tr>
                <td>{{ $row['student']->nis }}</td>
                <td>{{ $row['student']->full_name }}</td>
                @foreach($headers as $key)
                    <td>{{ $row['payment_values'][$key] ?? '-' }}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
