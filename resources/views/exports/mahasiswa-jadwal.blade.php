<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mahasiswa dan Jadwal Kuliah - {{ $mahasiswa->nama }}</title>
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
        }

        h3 {
            margin: 18px 0 6px;
            font-size: 11px;
        }

        .identity {
            width: 100%;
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

        .empty {
            padding: 12px;
            text-align: center;
            color: #666;
            border: 1px solid #888;
        }

        .total {
            margin-top: 10px;
            font-size: 10px;
            font-weight: bold;
            text-align: right;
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

    <h2>Data Mahasiswa dan Jadwal Kuliah</h2>

    <table class="identity">
        <tr>
            <td class="label">Nama</td>
            <td>{{ $mahasiswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">NIM</td>
            <td>{{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <td class="label">Jurusan</td>
            <td>{{ $mahasiswa->jurusan }}</td>
        </tr>
        <tr>
            <td class="label">Angkatan</td>
            <td>{{ $mahasiswa->angkatan }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>{{ $mahasiswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
    </table>

    <h3>Jadwal Kuliah</h3>

    @if (! $mahasiswa->kelas)
        <div class="empty">Mahasiswa ini belum memiliki kelas.</div>
    @elseif ($jadwal->isEmpty())
        <div class="empty">Belum ada jadwal kuliah untuk kelas {{ $mahasiswa->kelas->nama_kelas }}.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jadwal as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->hari }}</td>
                        <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                        <td>{{ $item->mataKuliah->kode ?? '-' }}</td>
                        <td>{{ $item->mataKuliah->nama_mata_kuliah ?? '-' }}</td>
                        <td>{{ $item->mataKuliah->sks ?? '-' }}</td>
                        <td>{{ $item->dosen->nama ?? '-' }}</td>
                        <td>{{ $item->ruangan ? $item->ruangan->nama.' ('.$item->ruangan->kode_ruangan.')' : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">
            Total SKS: {{ $jadwal->sum(fn ($item) => $item->mataKuliah->sks ?? 0) }} SKS
        </p>
    @endif

    <div class="footer">
        Dicetak: {{ $dicetak->format('d/m/Y H:i') }} WIB &middot;
        Dokumen ini dibuat otomatis oleh Sistem Informasi Akademik.
    </div>
</body>
</html>
