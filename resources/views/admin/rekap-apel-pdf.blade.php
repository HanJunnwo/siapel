<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekap Apel Pagi Gabungan - {{ $dateFormatted }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.45;
            background: #ffffff;
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 16px;
        }
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #0f172a;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-secondary {
            background: #f8fafc;
            color: #0f172a;
        }
        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .header p {
            margin: 2px 0;
            color: #334155;
            font-size: 11px;
        }
        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 14px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 11px;
        }
        .meta strong {
            color: #0f172a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
            font-size: 11px;
        }
        th {
            background: #f1f5f9;
            font-weight: 700;
            color: #0f172a;
        }
        tr:nth-child(even) td {
            background: #f8fafc;
        }
        .badge-hadir {
            color: #047857;
            font-weight: 700;
        }
        .badge-tidak {
            color: #be123c;
            font-weight: 700;
        }
        .footer {
            margin-top: 16px;
            font-size: 10px;
            color: #64748b;
            text-align: right;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <button type="button" class="btn btn-secondary" onclick="window.close()">Tutup</button>
        <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h1>Laporan Rekapitulasi Apel Pagi Gabungan</h1>
        <p>Dinas Komunikasi dan Informatika Provinsi Sumatera Utara</p>
    </div>

    <div class="meta">
        <div><strong>Tanggal:</strong> {{ $dateFormatted }}</div>
        <div><strong>Filter Peran:</strong> {{ $roleLabel }}</div>
        <div><strong>Total Peserta:</strong> {{ $totalCount }}</div>
        <div><strong>Hadir:</strong> {{ $hadirCount }}</div>
        <div><strong>Tidak Hadir:</strong> {{ $tidakHadirCount }}</div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        @if($cell === 'Hadir')
                            <td class="badge-hadir">{{ $cell }}</td>
                        @elseif($cell === 'Tidak Hadir')
                            <td class="badge-tidak">{{ $cell }}</td>
                        @else
                            <td>{{ $cell }}</td>
                        @endif
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="text-align: center; padding: 16px; color: #64748b;">
                        Tidak ada data peserta untuk filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now('Asia/Jakarta')->translatedFormat('d F Y H:i') }} WIB
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 250);
        });
    </script>
</body>
</html>
