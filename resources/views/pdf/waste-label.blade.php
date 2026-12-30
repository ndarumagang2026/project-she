<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label Kemasan Limbah B3 — {{ $inventory->batch_number }}</title>
    <style>
        @page {
            margin: 12mm;
        }
        * {
            box-sizing: border-box;
            font-family: DejaVu Sans, Arial, sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
            color: #111827;
            font-size: 11px;
        }
        .label-frame {
            border: 3px solid #111827;
            background-color: #fef08a;
        }
        .header-bar {
            background-color: #dc2626;
            color: #ffffff;
            text-align: center;
            padding: 8px 12px;
            border-bottom: 3px solid #111827;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
        }
        .header-subtitle {
            font-size: 10px;
            margin: 3px 0 0 0;
            letter-spacing: 0.5px;
        }
        .body-table {
            width: 100%;
            border-collapse: collapse;
        }
        .body-table td {
            vertical-align: top;
            padding: 10px 12px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border: 1.5px solid #111827;
        }
        .info-table th,
        .info-table td {
            border: 1px solid #374151;
            padding: 5px 8px;
            text-align: left;
            font-size: 10px;
        }
        .info-table th {
            width: 36%;
            background-color: #f3f4f6;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            color: #374151;
        }
        .hazard-box {
            background-color: #ffffff;
            border: 2px solid #dc2626;
            padding: 10px;
            text-align: center;
        }
        .hazard-title {
            font-size: 10px;
            font-weight: bold;
            color: #991b1b;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .hazard-badge {
            display: inline-block;
            background-color: #dc2626;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            padding: 6px 12px;
            margin: 6px 0;
            text-transform: uppercase;
        }
        .code-big {
            font-size: 20px;
            font-weight: bold;
            color: #166534;
            margin: 4px 0;
        }
        .footer-bar {
            background-color: #0a224e;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 9px;
            border-top: 2px solid #111827;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            color: #ffffff;
            padding: 0;
        }
        .text-right {
            text-align: right;
        }
        .warning-note {
            margin-top: 8px;
            padding: 6px 8px;
            background-color: #fee2e2;
            border: 1px solid #dc2626;
            color: #7f1d1d;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="label-frame">
        <div class="header-bar">
            <p class="header-title">PERINGATAN! LIMBAH BAHAN BERBAHAYA &amp; BERACUN (B3)</p>
            <p class="header-subtitle">LABEL KEMASAN TPS LIMBAH B3 • PP NO. 22 TAHUN 2021 &amp; PERMENLHK NO. 6 TAHUN 2021</p>
        </div>

        <table class="body-table">
            <tr>
                <td style="width: 66%;">
                    <table class="info-table">
                        <tr>
                            <th>Penghasil Limbah</th>
                            <td><strong>PT SANOH INDONESIA</strong> (Divisi SHE-HRGA)</td>
                        </tr>
                        <tr>
                            <th>Nomor Batch TPS</th>
                            <td><strong>{{ $inventory->batch_number }}</strong></td>
                        </tr>
                        <tr>
                            <th>Kode &amp; Nama Limbah</th>
                            <td>
                                <strong>{{ $inventory->wasteCategory?->waste_code ?? '-' }}</strong> —
                                {{ $inventory->wasteCategory?->name ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah &amp; Kemasan</th>
                            <td>
                                <strong>{{ number_format((float) $inventory->weight_kg, 2, ',', '.') }} kg</strong>
                                ({{ $inventory->package_count }} {{ $inventory->package_type }})
                            </td>
                        </tr>
                        <tr>
                            <th>Zona Penyimpanan</th>
                            <td>
                                {{ $inventory->storageZone?->code ?? '-' }} — {{ $inventory->storageZone?->name ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Pengemasan / Masuk</th>
                            <td><strong>{{ $inventory->entry_date->format('d F Y') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Batas Maksimal Simpan</th>
                            <td>
                                <strong style="color: #b91c1c;">{{ $inventory->max_expiry_date->format('d F Y') }}</strong>
                                (Maks. {{ $inventory->wasteCategory?->max_storage_days ?? 90 }} hari)
                            </td>
                        </tr>
                        <tr>
                            <th>Referensi MSDS / CAS</th>
                            <td>
                                @if ($inventory->msdsDocument)
                                    {{ $inventory->msdsDocument->chemical_name }} (CAS: {{ $inventory->msdsDocument->cas_number }})
                                @else
                                    Lihat Papan MSDS TPS B3
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>

                <td style="width: 34%;">
                    <div class="hazard-box">
                        <div class="hazard-title">Simbol &amp; Karakteristik Bahaya</div>
                        <div class="code-big">{{ $inventory->wasteCategory?->waste_code ?? '-' }}</div>
                        <div class="hazard-badge">{{ $inventory->wasteCategory?->hazard_characteristic ?? 'B3' }}</div>
                        <p style="margin: 6px 0 0 0; font-size: 9px; color: #374151;">
                            Gunakan APD wajib sesuai lembar MSDS sebelum membuka atau memindahkan kemasan ini.
                        </p>
                    </div>

                    <div class="warning-note">
                        DILARANG MENCAMPUR DENGAN LIMBAH TIDAK KOMPATIBEL • SIMPAN DI ZONA {{ strtoupper($inventory->storageZone?->code ?? 'TPS') }}
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer-bar">
            <table class="footer-table">
                <tr>
                    <td>PT Sanoh Indonesia — Sistem Informasi Gudang TPS Limbah B3 &amp; K3</td>
                    <td class="text-right">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB • Petugas: {{ $inventory->recorder?->name ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
