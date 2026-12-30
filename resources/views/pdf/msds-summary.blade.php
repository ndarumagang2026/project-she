<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan MSDS (LDKB) — {{ $msd->chemical_name }}</title>
    <style>
        @page {
            margin: 14mm;
        }
        * {
            box-sizing: border-box;
            font-family: DejaVu Sans, Arial, sans-serif;
        }
        body {
            margin: 0;
            padding: 0;
            color: #111827;
            font-size: 10px;
            line-height: 1.4;
        }
        .header-box {
            border: 2px solid #0a224e;
            margin-bottom: 12px;
        }
        .header-top {
            background-color: #0a224e;
            color: #ffffff;
            padding: 10px 14px;
        }
        .header-top h1 {
            margin: 0;
            font-size: 15px;
            letter-spacing: 0.4px;
        }
        .header-top p {
            margin: 3px 0 0 0;
            font-size: 9px;
            color: #d1d5db;
        }
        .signal-strip {
            padding: 7px 14px;
            font-weight: bold;
            font-size: 11px;
            border-top: 2px solid #0a224e;
        }
        .signal-danger {
            background-color: #dc2626;
            color: #ffffff;
        }
        .signal-warning {
            background-color: #d97706;
            color: #ffffff;
        }
        .section {
            margin-bottom: 10px;
            border: 1px solid #d1d5db;
        }
        .section-title {
            background-color: #166534;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            padding: 5px 10px;
            text-transform: uppercase;
        }
        .section-body {
            padding: 8px 10px;
        }
        table.kv-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.kv-table th,
        table.kv-table td {
            border: 1px solid #e5e7eb;
            padding: 5px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.kv-table th {
            width: 28%;
            background-color: #f9fafb;
            font-weight: bold;
            color: #374151;
        }
        .ghs-chip {
            display: inline-block;
            border: 1.5px solid #dc2626;
            background-color: #fef2f2;
            color: #991b1b;
            font-weight: bold;
            font-size: 9px;
            padding: 3px 7px;
            margin-right: 5px;
            margin-bottom: 4px;
        }
        .alert-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #7f1d1d;
            padding: 7px 9px;
            margin-top: 6px;
            font-size: 9.5px;
        }
        .neutralizer-box {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 6px 9px;
            margin-bottom: 6px;
            font-weight: bold;
        }
        .footer {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #9ca3af;
            font-size: 8.5px;
            color: #4b5563;
        }
    </style>
</head>
<body>
    @php
        $physical = is_array($msd->physical_properties) ? $msd->physical_properties : [];
        $firstAid = is_array($msd->first_aid_measures) ? $msd->first_aid_measures : [];
        $ppe = is_array($msd->required_ppe) ? $msd->required_ppe : [];
        $pictograms = is_array($msd->ghs_pictograms) ? $msd->ghs_pictograms : [];
        $isDanger = $msd->signal_word === \App\Models\MsdsDocument::SIGNAL_BAHAYA;
    @endphp

    <div class="header-box">
        <div class="header-top">
            <h1>LEMBAR DATA KESELAMATAN BAHAN (MSDS / LDKB)</h1>
            <p>PT SANOH INDONESIA (DIVISI SHE-HRGA • TPS LIMBAH B3) — RINGKASAN PAPAN INFORMASI GUDANG</p>
        </div>
        <div class="signal-strip {{ $isDanger ? 'signal-danger' : 'signal-warning' }}">
            KATA SINYAL: {{ $msd->signal_word }} &nbsp;|&nbsp; {{ $msd->chemical_name }} &nbsp;|&nbsp; CAS: {{ $msd->cas_number }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">1. Identifikasi Bahan &amp; Klasifikasi Bahaya GHS</div>
        <div class="section-body">
            <table class="kv-table">
                <tr>
                    <th>Nama Kimia / Sinonim</th>
                    <td><strong>{{ $msd->chemical_name }}</strong> @if ($msd->synonyms) ({{ $msd->synonyms }}) @endif</td>
                </tr>
                <tr>
                    <th>Rumus &amp; Berat Molekul</th>
                    <td>{{ $msd->chemical_formula }} @if ($msd->molecular_weight) • {{ $msd->molecular_weight }} @endif</td>
                </tr>
                <tr>
                    <th>Nomor CAS / UN</th>
                    <td>CAS: {{ $msd->cas_number }} &nbsp;|&nbsp; {{ $msd->un_number ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kode Limbah B3 (PP 22/2021)</th>
                    <td>
                        @if ($msd->wasteCategory)
                            <strong>{{ $msd->wasteCategory->waste_code }}</strong> — {{ $msd->wasteCategory->name }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Piktogram Bahaya GHS</th>
                    <td>
                        @foreach ($pictograms as $code)
                            <span class="ghs-chip">{{ $code }}: {{ \App\Models\MsdsDocument::GHS_PICTOGRAMS[$code] ?? $code }}</span>
                        @endforeach
                    </td>
                </tr>
            </table>
            <div class="alert-box">
                <strong>Pernyataan Bahaya (H-Statements):</strong> {{ $msd->hazard_statements }}
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">2. Komposisi &amp; Sifat Fisika / Kimia</div>
        <div class="section-body">
            <table class="kv-table">
                <tr>
                    <th>Komposisi Utama</th>
                    <td>{{ $msd->composition }}</td>
                </tr>
                <tr>
                    <th>Bentuk, Warna &amp; Bau</th>
                    <td>{{ $physical['form_color'] ?? '-' }} • Bau: {{ $physical['odor'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>pH &amp; Berat Jenis</th>
                    <td>pH: <strong>{{ $physical['ph'] ?? '-' }}</strong> &nbsp;|&nbsp; Berat Jenis: {{ $physical['specific_gravity'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Titik Didih / Titik Leleh</th>
                    <td>{{ $physical['boiling_point'] ?? '-' }} / {{ $physical['melting_point'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kelarutan dalam Air</th>
                    <td>{{ $physical['solubility'] ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="section">
        <div class="section-title">3. Tindakan Pertolongan Pertama (P3K)</div>
        <div class="section-body">
            <table class="kv-table">
                <tr>
                    <th>Kontak Mata</th>
                    <td>{{ $firstAid['eye_contact'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kontak Kulit</th>
                    <td>{{ $firstAid['skin_contact'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Terhirup (Inhalasi)</th>
                    <td>{{ $firstAid['inhalation'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tertelan (Ingesti)</th>
                    <td>{{ $firstAid['ingestion'] ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="section">
        <div class="section-title">4. Alat Pelindung Diri (APD) Wajib</div>
        <div class="section-body">
            <table class="kv-table">
                <tr>
                    <th>Pelindung Mata &amp; Wajah</th>
                    <td>{{ $ppe['eye_face'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Sarung Tangan Kimia</th>
                    <td>{{ $ppe['hands'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Pelindung Tubuh &amp; Kaki</th>
                    <td>{{ $ppe['body_feet'] ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Pelindung Pernapasan</th>
                    <td>{{ $ppe['respiratory'] ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="section">
        <div class="section-title">5. Penyimpanan, Penetral Tumpahan &amp; Inkompatibilitas</div>
        <div class="section-body">
            @if ($msd->neutralizer_agent)
                <div class="neutralizer-box">
                    Agen Penetral Tumpahan: {{ $msd->neutralizer_agent }}
                </div>
            @endif
            <p style="margin: 0;">{{ $msd->storage_incompatibility }}</p>
        </div>
    </div>

    <div class="footer">
        PT Sanoh Indonesia — Dokumen Ringkasan MSDS TPS Limbah B3 (GHS &amp; Permenperin No. 23/M-IND/PER/4/2013) • Dicetak: {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
