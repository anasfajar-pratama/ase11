<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 16mm 12mm;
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
            margin: 0 0 4px;
            font-size: 13px;
        }

        .meta {
            margin-bottom: 10px;
            font-size: 9px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
            border: 1px solid #888;
        }

        th {
            background-color: #eee;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .empty {
            padding: 14px;
            text-align: center;
            color: #666;
        }

        .footer {
            margin-top: 14px;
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

    <h2>{{ $title }}</h2>

    <div class="meta">
        Dicetak: {{ $dicetak->format('d/m/Y H:i') }} WIB
        @isset($subtitle)
            &middot; {{ $subtitle }}
        @endisset
        @isset($printedBy)
            &middot; Oleh: {{ $printedBy }}
        @endisset
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="{{ count($headings) }}">Belum ada data untuk diexport.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh Sistem Informasi Akademik.
    </div>
</body>
</html>
