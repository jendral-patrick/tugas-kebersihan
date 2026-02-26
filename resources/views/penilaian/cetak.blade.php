<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kebersihan Kelas SMKN 1 MAJA</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { bg-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Penilaian Kebersihan Kelas</h2>
        <h3>SMKN 1 MAJA</h3>
        <p>Alamat: Jl. Pasukan Sindangkasih No.1, Maja, Majalengka</p>
    </div>

    <p><strong>Periode Laporan:</strong> {{ request('start_date') ?? '-' }} s/d {{ request('end_date') ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Kelas</th>
                <th>Lantai</th>
                <th>Jendela</th>
                <th>Meja</th>
                <th>Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekap as $index => $r)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($r->tanggal_input)->format('d-m-Y') }}</td>
                <td>{{ $r->kelas->nama_kelas ?? 'N/A' }}</td>
                <td>{{ $r->skor_lantai }}</td>
                <td>{{ $r->skor_jendela }}</td>
                <td>{{ $r->skor_meja }}</td>
                <td style="background-color: #fff8e1;">
                    {{ number_format(($r->skor_lantai + $r->skor_jendela + $r->skor_meja) / 3, 1) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Majalengka, {{ date('d F Y') }}</p>
        <div class="signature">
            <p>Kepala Sekolah / Admin</p>
            <br><br><br>
            <p>__________________________</p>
        </div>
    </div>
</body>
</html>