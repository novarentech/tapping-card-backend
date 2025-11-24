<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #eee;
            text-align: center;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>

    <h3 style="text-align:center;">Laporan Pick</h3>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Orang Tua/Wali</th>
                <th>Status Pesan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($picks as $pick)
                <tr>
                    <td class="center">{{ $pick->created_at->format('Y-m-d') }}</td>
                    <td class="center">{{ $pick->created_at->format('H:i') }}</td>
                    <td>{{ $pick->student->name }}</td>
                    <td class="center">{{ $pick->student->class }}</td>
                    <td>{{ $pick->student->guardiant->name ?? '-' }}</td>
                    <td class="center">{{ $pick->sended ? 'Terkirim' : 'Gagal' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
