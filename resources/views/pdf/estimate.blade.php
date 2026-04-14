<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Anggaran Kos - {{ $houseType->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            line-height: 1.5;
        }
        .page { padding: 30px 40px; }

        /* Header */
        .header {
            border-bottom: 3px solid #0f172a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-title {
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
        }
        .header-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Section */
        .section { margin-bottom: 20px; }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            padding: 8px 12px;
            background: #f1f5f9;
            border-left: 4px solid #0f172a;
            margin-bottom: 10px;
        }

        /* Info Grid */
        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .info-grid td {
            padding: 6px 12px;
            vertical-align: top;
        }
        .info-label {
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 140px;
        }
        .info-value {
            font-weight: bold;
            color: #0f172a;
        }

        /* Tables */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        table.data-table th {
            background: #f8fafc;
            padding: 8px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }
        table.data-table th.text-right { text-align: right; }
        table.data-table td {
            padding: 7px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        table.data-table td.text-right { text-align: right; }
        table.data-table td.bold { font-weight: bold; }

        /* Totals */
        .totals-row td {
            padding: 8px 12px;
            border-top: 2px solid #e2e8f0;
        }
        .grand-total td {
            padding: 10px 12px;
            background: #0f172a;
            color: #ffffff;
            font-weight: bold;
            font-size: 13px;
        }

        /* Disclaimer */
        .disclaimer {
            background: #fffbeb;
            border: 1px solid #fbbf24;
            border-radius: 4px;
            padding: 12px 15px;
            margin-top: 20px;
        }
        .disclaimer-title {
            font-weight: bold;
            color: #92400e;
            font-size: 11px;
            margin-bottom: 4px;
        }
        .disclaimer-text {
            color: #78350f;
            font-size: 10px;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header --}}
        <div class="header">
            <div class="header-title">BUILDER COST CALCULATOR</div>
            <div class="header-subtitle">Anggaran Kos Pembinaan Rumah — Pantai Timur</div>
        </div>

        {{-- Project Details --}}
        <div class="section">
            <div class="section-title">Butiran Projek</div>
            <table class="info-grid">
                <tr>
                    <td class="info-label">Jenis Rumah</td>
                    <td class="info-value">{{ $houseType->name }}</td>
                    <td class="info-label">Negeri</td>
                    <td class="info-value">{{ $state->name }}</td>
                </tr>
                <tr>
                    <td class="info-label">Keluasan Binaan</td>
                    <td class="info-value">{{ number_format($input->builtUpSqft) }} kaki persegi</td>
                    <td class="info-label">Bilangan Tingkat</td>
                    <td class="info-value">{{ $input->floors == 1 ? 'Setingkat' : 'Dua Tingkat' }}</td>
                </tr>
                <tr>
                    <td class="info-label">Tarikh Dijana</td>
                    <td class="info-value">{{ $generatedAt }}</td>
                    <td class="info-label">Tarikh Harga</td>
                    <td class="info-value">{{ $cost->priceDate }}</td>
                </tr>
            </table>
        </div>

        {{-- Cost Breakdown --}}
        <div class="section">
            <div class="section-title">Pecahan Kos</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-right">Kadar/kps (RM)</th>
                        <th class="text-right">Kos (RM)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cost->categories as $cat)
                        <tr>
                            <td>{{ $cat['name'] }}</td>
                            <td class="text-right">{{ number_format($cat['rate'], 2) }}</td>
                            <td class="text-right bold">{{ number_format($cat['cost'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="totals-row">
                        <td colspan="2"><strong>Jumlah</strong></td>
                        <td class="text-right bold">{{ number_format($cost->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="padding: 4px 12px; color: #64748b;">
                            Overhead ({{ $cost->overheadPercent }}%)
                        </td>
                        <td class="text-right" style="padding: 4px 12px; color: #64748b;">
                            {{ number_format($cost->overheadAmount, 2) }}
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td colspan="2">ANGGARAN KESELURUHAN</td>
                        <td class="text-right">RM {{ number_format($cost->grandTotal, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Material Breakdown --}}
        <div class="section">
            <div class="section-title">Anggaran Bahan Binaan</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Bahan</th>
                        <th class="text-right">Kuantiti</th>
                        <th class="text-right">Harga/Unit (RM)</th>
                        <th class="text-right">Jumlah (RM)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materials as $mat)
                        <tr>
                            <td>{{ $mat->materialName }}</td>
                            <td class="text-right">{{ number_format($mat->quantity, 1) }} {{ $mat->unit }}</td>
                            <td class="text-right">{{ number_format($mat->pricePerUnit, 2) }}</td>
                            <td class="text-right bold">{{ number_format($mat->totalCost, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="totals-row">
                        <td colspan="3"><strong>Jumlah Kos Bahan</strong></td>
                        <td class="text-right bold">RM {{ number_format($materials->sum('totalCost'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Disclaimer --}}
        <div class="disclaimer">
            <div class="disclaimer-title">PENAFIAN</div>
            <div class="disclaimer-text">
                Anggaran ini adalah untuk rujukan sahaja. Harga sebenar mungkin berbeza bergantung kepada lokasi, reka bentuk, dan keadaan tapak.
                Harga bahan dan kos buruh dikemas kini pada {{ $cost->priceDate }}.
                Sila dapatkan sebut harga rasmi daripada kontraktor berlesen sebelum memulakan projek pembinaan.
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            Dijana oleh Builder Cost Calculator — Kalkulator Kos Pembinaan Pantai Timur<br>
            Dokumen ini dijana secara automatik pada {{ $generatedAt }}
        </div>
    </div>
</body>
</html>
