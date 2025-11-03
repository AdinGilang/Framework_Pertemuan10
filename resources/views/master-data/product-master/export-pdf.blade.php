<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Produk</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            margin: 30px;
        }

        /* ===== Header ===== */
        .report-header {
            text-align: center;
            margin-bottom: 10px;
        }
        .report-header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .report-header h3 {
            margin: 2px 0;
            font-size: 15px;
            text-decoration: underline;
        }
        .report-header h4 {
            margin: 2px 0 8px 0;
            font-size: 13px;
        }
        .divider {
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            height: 0;
            margin: 10px 0 15px 0;
        }

        /* ===== Table ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #f5f5f5;
            text-align: center;
            font-weight: bold;
        }
        td {
            vertical-align: top;
        }
        tr {
            line-height: 1.4;
        }

        /* ===== Footer / Signature ===== */
        .signature {
            margin-top: 60px;
            width: 100%;
        }
        .signature td {
            border: none;
            text-align: center;
            vertical-align: bottom;
            height: 100px;
        }
        .signature small {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #333;
        }
    </style>
</head>
<body>
    {{-- 🏢 Header Laporan --}}
    <div class="report-header">
         <img src="{{ public_path('images/logo-kiri.png') }}" style="position:absolute; top:20px; left:30px; width:80px;">
        <img src="{{ public_path('images/logo-kanan.png') }}" style="position:absolute; top:20px; right:30px; width:80px;">
        <h2>PT. Jurnal Karya</h2>
        <h3>LAPORAN DATA PRODUK</h3>
        <h4>Periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</h4>
    </div>
    <div class="divider"></div>

    {{-- 📊 Tabel Data Produk --}}
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">ID</th>
                <th>Nama Produk</th>
                <th>Unit</th>
                <th>Type</th>
                <th>Information</th>
                <th style="width: 60px;">Qty</th>
                <th>Producer</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
                <tr>
                    <td style="text-align: center;">{{ $item->id }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td style="text-align: center;">{{ $item->unit }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->information }}</td>
                    <td style="text-align: right;">{{ number_format($item->qty, 0, ',', '.') }}</td>
                    <td>{{ $item->producer }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ✍️ Tanda Tangan --}}
    <table class="signature">
        <tr>
            <td>
                Dilaksanakan Oleh,<br><br><br>
                ___________________<br>
                <small>Logistik</small>
            </td>
            <td>
                Mengetahui,<br><br><br>
                ___________________<br>
                <small>Kepala Depo</small>
            </td>
            <td>
                Disetujui Oleh,<br><br><br>
                ___________________<br>
                <small>Finance & ACC</small>
            </td>
        </tr>
    </table>

</body>
</html>
