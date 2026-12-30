<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Insiden Tumpahan B3 — {{ $spill->incident_code }}</title>
    <style>
        @page { margin: 15mm; }
        * { box-sizing: border-box; font-family: DejaVu Sans, Arial, sans-serif; }
        body { margin: 0; padding: 0; color: #111827; font-size: 11px; line-height: 1.45; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 10px; margin-bottom: 16px; }
        .company { font-size: 13px; font-weight: bold; color: #0a224e; letter-spacing: 0.4px; }
        .doc-title { font-size: 16px; font-weight: bold; color: #111827; margin: 4px 0 2px 0; }
        .doc-sub { font-size: 10px; color: #4b5563; }
        .dlh-alert { background-color: #fef2f2; border: 2px solid #dc2626; color: #991b1b; padding: 8px 12px; margin-bottom: 14px; font-size: 10px; }
        .dlh-alert strong { display: block; font-size: 11px; margin-bottom: 2px; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.meta th, table.meta td { border: 1px solid #d1d5db; padding: 6px 9px; text-align: left; vertical-align: top; font-size: 10px; }
        table.meta th { width: 28%; background-color: #f3f4f6; font-weight: bold; color: #374151; }
        .section-title { background-color: #166534; color: #ffffff; padding: 5px 10px; font-size: 10px; font-weight: bold; text-transform: uppercase; margin: 14px 0 6px 0; }
        .box { border: 1px solid #d1d5db; padding: 9px 10px; background-color: #f9fafb; white-space: pre-line; font-size: 10px; }
        table.signatures { width: 100%; border-collapse: collapse; margin-top: 28px; }
        table.signatures td { width: 50%; text-align: center; vertical-align: top; padding: 0 12px; font-size: 10px; }
        .sig-line { margin-top: 48px; border-top: 1px solid #374151; padding-top: 4px; font-weight: bold; }
        .footer { margin-top: 20px; border-top: 1px solid #e5e7eb; padding-top: 6px; font-size: 9px; color: #6b7280; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">PT SANOH INDONESIA — DIVISI SHE-HRGA (TPS LIMBAH B3)</div>
        <div class="doc-title">BERITA ACARA PELAPORAN &amp; PENANGANAN TUMPAHAN B3</div>
        <div class="doc-sub">Nomor Insiden: <strong>{{ $spill->incident_code }}</strong> • Kepatuhan PP No. 22/2021, ISO 14001:2015 &amp; ISO 45001:2018</div>
    </div>

    @if ($spill->requires_dlh_report)
        <div class="dlh-alert">
            <strong>PERINGATAN KEPATUHAN K3: WAJIB LAPOR DLH MAKSIMAL 1×24 JAM</strong>
            Insiden ini melebihi ambang batas volume (&gt; 20 Liter) atau diklasifikasikan sebagai Darurat Tinggi sehingga wajib dilaporkan ke Dinas Lingkungan Hidup (DLH) setempat.
        </div>
    @endif

    <table class="meta">
        <tr>
            <th>Kode Insiden</th>
            <td><strong>{{ $spill->incident_code }}</strong></td>
        </tr>
        <tr>
            <th>Waktu Pelaporan</th>
            <td>{{ $spill->reported_at->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Bahan / Limbah B3</th>
            <td>
                {{ $spill->chemical_name }}
                @if ($spill->wasteCategory)
                    ({{ $spill->wasteCategory->waste_code }} — {{ $spill->wasteCategory->hazard_characteristic }})
                @endif
            </td>
        </tr>
        <tr>
            <th>Lokasi / Zona Kejadian</th>
            <td>
                {{ $spill->location_detail }}
                @if ($spill->storageZone)
                    ({{ $spill->storageZone->code }} — {{ $spill->storageZone->name }})
                @endif
            </td>
        </tr>
        <tr>
            <th>Estimasi Volume</th>
            <td>{{ $spill->volume_label }} ({{ number_format((float) $spill->estimated_volume_liters, 2, ',', '.') }} Liter)</td>
        </tr>
        <tr>
            <th>Tingkat Keparahan</th>
            <td>{{ strtoupper(str_replace('_', ' ', $spill->severity)) }}</td>
        </tr>
        <tr>
            <th>Status Penanganan</th>
            <td><strong>{{ strtoupper(str_replace('_', ' ', $spill->status)) }}</strong></td>
        </tr>
        <tr>
            <th>Wajib Lapor DLH</th>
            <td>{{ $spill->requires_dlh_report ? 'YA — Maksimal 1×24 Jam' : 'Tidak (Terkendali Internal)' }}</td>
        </tr>
        <tr>
            <th>Pelapor Lapangan</th>
            <td>{{ $spill->reporter_name }}</td>
        </tr>
        <tr>
            <th>Dicatat Oleh Sistem</th>
            <td>{{ $spill->creator?->name ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">1. Kronologi &amp; Kondisi Area Kejadian</div>
    <div class="box">{{ $spill->chronology }}</div>

    <div class="section-title">2. Tindakan Korektif &amp; Dekontaminasi</div>
    <div class="box">{{ $spill->corrective_action ?? 'Insiden masih dalam proses penanganan oleh Tim Tanggap Darurat (ERT) / SHE.' }}</div>

    <table class="signatures">
        <tr>
            <td>
                Dilaporkan Oleh,
                <div class="sig-line">{{ $spill->reporter_name }}</div>
                <div>Pelapor / Petugas TPS B3</div>
            </td>
            <td>
                Diverifikasi &amp; Ditutup Oleh,
                <div class="sig-line">{{ $spill->resolver?->name ?? '______________________' }}</div>
                <div>
                    Petugas SHE-HRGA / ERT
                    @if ($spill->resolved_at)
                        ({{ $spill->resolved_at->format('d/m/Y H:i') }} WIB)
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dicetak dari Sistem Informasi Gudang TPS Limbah B3 PT Sanoh Indonesia pada {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
