<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Mahasiswa - {{ $mahasiswa->nama }}</title>
    <style>
        @page {
            size: 85.6mm 54mm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #111;
        }

        .card {
            position: absolute;
            top: 0;
            left: 0;
            width: 85.6mm;
            height: 54mm;
        }

        .frame {
            position: absolute;
            top: 0;
            left: 0;
            width: 85mm;
            height: 53.4mm;
            border: 0.3mm solid #12326e;
        }

        .topbar {
            position: absolute;
            top: 0;
            left: 0;
            width: 85.6mm;
            height: 10mm;
            background-color: #12326e;
            color: #fff;
        }

        .topbar table {
            width: 100%;
            border-collapse: collapse;
        }

        .topbar td {
            padding: 2.2mm 5mm;
        }

        .topbar strong {
            display: block;
            font-size: 7.5px;
            letter-spacing: 0.6px;
        }

        .topbar span {
            display: block;
            margin-top: 0.4mm;
            font-size: 5.5px;
            letter-spacing: 0.3px;
            color: #dbe5ff;
        }

        .content {
            position: absolute;
            top: 13mm;
            left: 5mm;
            width: 75.6mm;
            border-collapse: collapse;
        }

        .content td {
            padding: 0;
            vertical-align: top;
        }

        .photo {
            width: 18mm;
        }

        .photo img,
        .photo .empty {
            display: block;
            width: 16mm;
            height: 20mm;
            border: 0.3mm solid #9aa7bd;
        }

        .photo .empty {
            padding-top: 7mm;
            text-align: center;
            font-size: 5px;
            color: #7a8699;
            background-color: #f3f5f9;
        }

        .identity {
            padding-left: 3mm !important;
        }

        .identity .name {
            margin: 0 0 1mm;
            font-size: 9.5px;
            font-weight: bold;
            line-height: 1.15;
        }

        .identity .nim {
            margin: 0 0 2mm;
            font-size: 7.5px;
            letter-spacing: 0.7px;
            color: #12326e;
        }

        .identity table {
            width: 100%;
            border-collapse: collapse;
        }

        .identity table td {
            padding: 0.35mm 0;
            font-size: 6px;
            vertical-align: top;
        }

        .identity table td.label {
            width: 12mm;
            color: #5b667a;
        }

        .footer {
            position: absolute;
            bottom: 2.5mm;
            left: 5mm;
            width: 75.6mm;
            padding-top: 1mm;
            border-top: 0.2mm solid #c3cbd9;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
            font-size: 4.8px;
            color: #667085;
        }

        .footer td {
            padding: 0;
        }

        .footer td.right {
            text-align: right;
        }
    </style>
</head>
<body>
    @php($dicetak = now()->timezone('Asia/Jakarta'))

    <div class="card">
        <div class="frame"></div>

        <div class="topbar">
            <table>
                <tr>
                    <td>
                        <strong>SISTEM INFORMASI AKADEMIK</strong>
                        <span>KARTU MAHASISWA</span>
                    </td>
                </tr>
            </table>
        </div>

        <table class="content">
            <tr>
                <td class="photo">
                    @if ($fotoDataUri)
                        <img src="{{ $fotoDataUri }}" alt="Foto {{ $mahasiswa->nama }}">
                    @else
                        <div class="empty">FOTO</div>
                    @endif
                </td>
                <td class="identity">
                    <p class="name">{{ $mahasiswa->nama }}</p>
                    <p class="nim">{{ $mahasiswa->nim }}</p>

                    <table>
                        <tr>
                            <td class="label">Jurusan</td>
                            <td>{{ $mahasiswa->jurusan }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kelas</td>
                            <td>{{ $mahasiswa->kelas->nama_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Angkatan</td>
                            <td>{{ $mahasiswa->angkatan }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td>Berlaku selama menjadi mahasiswa aktif.</td>
                    <td class="right">Dicetak {{ $dicetak->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
