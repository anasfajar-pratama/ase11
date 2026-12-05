<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS - {{ $user->name }}</title>
    <style>
        @page {
            margin: 18mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #111;
        }

        .header {
            padding-bottom: 8px;
            margin-bottom: 14px;
            text-align: center;
            border-bottom: 2px solid #111;
        }

        .header h1 {
            margin: 0;
            font-size: 15px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #444;
        }

        h2 {
            margin: 0 0 8px;
            font-size: 13px;
            text-align: center;
            letter-spacing: 0.5px;
        }

        .identity {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
        }

        .identity td {
            padding: 5px 8px;
            font-size: 10px;
            vertical-align: top;
            border: 1px solid #bbb;
        }

        .identity td.label {
            width: 34mm;
            font-weight: bold;
            background-color: #f2f2f2;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
            border: 1px solid #888;
        }

        table.data th {
            background-color: #eee;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .total {
            margin-top: 10px;
            font-size: 10px;
            font-weight: bold;
            text-align: right;
        }

        .note {
            margin-top: 6px;
            font-size: 8px;
            color: #666;
        }

        .signature {
            width: 60mm;
            margin-top: 24px;
            margin-left: auto;
            font-size: 9px;
            text-align: center;
        }

        .signature .space {
            height: 18mm;
        }

        .signature .line {
            padding-top: 2px;
            border-top: 1px solid #111;
        }

        .footer {
            margin-top: 18px;
            padding-top: 6px;
            font-size: 8px;
            color: #555;
            border-top: 1px solid #bbb;
        }
    </style>
</head>
<body>
    @php($dicetak = now()->timezone('Asia/Jakarta'))

    <div class="header">
        <h1>SISTEM INFORMASI AKADEMIK</h1>
        <p>Laporan Data Akademik</p>
    </div>

    <h2>KARTU RENCANA STUDI (KRS)</h2>

    <table class="identity">
        <tr>
            <td class="label">Nama</td>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td class="label">Tahun Akademik</td>
            <td>{{ $tahunAkademik }}</td>
        </tr>
        <tr>
            <td class="label">Semester</td>
            <td>{{ $semester }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->mataKuliah->kode ?? '-' }}</td>
                    <td>{{ $item->mataKuliah->nama_mata_kuliah ?? '-' }}</td>
                    <td>{{ $item->mataKuliah->sks ?? '-' }}</td>
                    <td>{{ $item->mataKuliah->semester ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total SKS: {{ $totalSks }} SKS</p>
    <p class="note">Dokumen ini dicetak dari sistem dan berlaku sebagai bukti pengisian KRS sementara.</p>

    <div class="signature">
        <p>Dicetak {{ $dicetak->format('d/m/Y') }}</p>
        <div class="space"></div>
        <div class="line">Wali Akademik</div>
    </div>

    <div class="footer">
        Dicetak: {{ $dicetak->format('d/m/Y H:i') }} WIB &middot;
        Dokumen ini dibuat otomatis oleh Sistem Informasi Akademik.
    </div>
</body>
</html>
