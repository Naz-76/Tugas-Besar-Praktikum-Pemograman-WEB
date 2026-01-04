<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Imunisasi Balita</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        td {
            vertical-align: top;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Laporan Imunisasi Balita Posyandu</h2>
    <p>Tanggal Cetak: {{ $tgl_cetak }}</p>
</div>

<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>NIK & Nama Balita</th>
            <th>Alamat</th>
            <th width="120">BB / TB Terakhir</th>
            <th>Vaksin</th>
            <th width="90">Tgl Imunisasi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($imunisasis as $key => $data)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>

                <td>
                    {{ optional($data->balita)->nik_balita ?? '-' }}<br>
                    <strong>{{ optional($data->balita)->nama_balita ?? '-' }}</strong>
                </td>

                <td>{{ optional($data->balita)->alamat ?? 'Garut' }}</td>

                <td class="text-center">
                    @if(optional($data->balita)->penimbanganTerakhir)
                        {{ $data->balita->penimbanganTerakhir->berat_badan }} kg /
                        {{ $data->balita->penimbanganTerakhir->tinggi_badan }} cm
                    @else
                        -
                    @endif
                </td>

                <td>{{ optional($data->vaksin)->nama_vaksin ?? '-' }}</td>

                <td class="text-center">
                    {{ $data->tgl_imunisasi
                        ? \Carbon\Carbon::parse($data->tgl_imunisasi)->format('d-m-Y')
                        : '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Data imunisasi tidak tersedia</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Petugas Posyandu</p>
    <br><br>
    <p>( _______________________ )</p>
</div>

</body>
</html>
