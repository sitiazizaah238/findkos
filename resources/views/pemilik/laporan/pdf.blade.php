<!DOCTYPE html>
<html>

<head>
    <title>Laporan Keuangan - FindKos</title>
    <style>
        @page {
            margin: 15mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
            font-size: 12px;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2563eb;
        }

        .header h1 {
            font-size: 22px;
            color: #1e3a8a;
            margin: 0 0 5px 0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .header .subtitle {
            font-size: 11px;
            color: #64748b;
            font-style: italic;
            margin: 0;
        }

        /* INFO BOX */
        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }

        .info-item {
            margin: 0;
            font-size: 11px;
        }

        .info-item strong {
            color: #475569;
        }

        /* TABEL */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-top: 10px;
        }

        thead th {
            background: #2563eb;
            color: white;
            padding: 10px 8px;
            text-align: center;
            font-weight: 600;
            font-size: 11px;
            border: 1px solid #1d4ed8;
        }

        tbody td {
            padding: 8px;
            border: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background: #f0f4ff;
        }

        tbody tr:hover {
            background: #e0e7ff;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        /* TOTAL ROW */
        tfoot td {
            background: #dcfce7;
            font-weight: bold;
            padding: 10px 8px;
            border: 1px solid #86efac;
            color: #166534;
        }

        /* FOOTER */
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #94a3b8;
            text-align: center;
        }

        .footer .brand {
            color: #2563eb;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h1>Laporan Keuangan</h1>
        <p class="subtitle">FindKos - Sistem Penyewaan Kamar Kos</p>
    </div>

    <!-- INFO -->
    <div class="info-box">
        <p class="info-item"><strong>Tanggal Cetak:</strong> {{ $tanggalCetak ?? '-' }}</p>
        @if($namaKos)
            <p class="info-item"><strong>Kost:</strong> {{ $namaKos }}</p>
        @endif
        <p class="info-item"><strong>Periode:</strong> {{ $periode['label'] ?? 'Semua Periode' }}</p>
    </div>

    <!-- TABEL -->
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Penyewa</th>
                <th>Nama Kamar</th>
                <th>Tanggal Bayar</th>
                <th>Durasi Sewa</th>
                <th>Metode Bayar</th>
                <th style="width: 120px;">Total Bayar</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($laporan as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-left">{{ optional($item->pengajuan->penyewa)->name ?? '-' }}</td>
                    <td class="text-left">{{ $item->pengajuan->kamar->nama_kamar ?? '-' }}</td>
                    <td class="text-center">{{ $item->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ \App\Models\PengajuanSewa::formatDurasiByTipe((int) ($item->durasi_tagihan ?? 1), optional($item->pengajuan->kamar)->tipe_harga) }}
                    </td>
                    <td class="text-left">{{ $item->metode->nama_metode ?? '-' }}</td>
                    <td class="text-right">
                        Rp {{ number_format($item->nominal_tagihan ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="6" class="text-right" style="background: #dcfce7; font-weight: bold; color: #166534;">
                    Total Keseluruhan ({{ $laporan->count() }} data)
                </td>
                <td class="text-right" style="background: #dcfce7; font-weight: bold; color: #166534;">
                    Rp {{ number_format($laporan->sum(fn($i) => $i->nominal_tagihan ?? 0), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem <span class="brand">FindKos</span>.</p>
        <p>© {{ date('Y') }} FindKos - Sistem Penyewaan Kamar Kos berbasis AI</p>
    </div>

</body>

</html>
