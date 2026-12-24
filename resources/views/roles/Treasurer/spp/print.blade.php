<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu SPP - {{ $student->full_name }}</title>
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 0;
            padding: 0;
            background: #e5e7eb;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 12px auto;
            background: #fff;
            position: relative;
            padding: 18px 28px 28px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        .top-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 48%;
            height: 16px;
            background: #7c4a03;
        }
        .bottom-bar {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 38%;
            height: 14px;
            background: #7c4a03;
        }
        .bottom-bar-gold {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 62%;
            height: 10px;
            background: #c59b27;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 340px;
            opacity: 0.07;
            pointer-events: none;
            z-index: 0;
        }
        .content {
            position: relative;
            z-index: 1;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0 12px;
            border-bottom: 3px solid #c59b27;
            margin-bottom: 12px;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-logo {
            width: 68px;
            height: auto;
        }
        .brand-text {
            line-height: 1.15;
        }
        .brand-name {
            font-size: 28px;
            font-weight: bold;
            color: #c59b27;
            letter-spacing: 0.5px;
        }
        .brand-sub {
            font-size: 13px;
            color: #d4af37;
        }
        .contact {
            font-size: 10.5px;
            color: #7c4a03;
            line-height: 1.9;
        }
        .contact-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .contact-icon {
            width: 14px;
            height: 14px;
            stroke: #a16207;
            fill: none;
            stroke-width: 1.8;
            flex-shrink: 0;
        }
        .title {
            text-align: center;
            font-family: "Courier New", Courier, monospace;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 6px 0 10px;
            color: #000;
        }
        .meta {
            margin: 0 0 14px 10px;
            font-size: 12px;
            font-weight: bold;
            border-collapse: collapse;
        }
        .meta td {
            padding: 2px 10px 2px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10.5px;
        }
        table.data th, table.data td {
            border: 1px solid #374151;
            padding: 4px 6px;
        }
        table.data th {
            background: #d9d9d9;
            text-align: center;
            font-weight: bold;
        }
        .section-bar {
            background: #ffe07d !important;
            text-align: left !important;
            font-weight: bold;
            color: #000;
        }
        .class-bar-green {
            background: #e2efda;
            font-weight: bold;
        }
        .class-bar-yellow {
            background: #f5c518;
            font-weight: bold;
        }
        .summary-row {
            background: #d9d9d9;
            font-weight: bold;
        }
        .unpaid-cell {
            background: #fce4d6;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .quote {
            font-style: italic;
            text-align: center;
            margin: 22px 24px;
            line-height: 1.5;
            font-size: 11px;
        }
        .signature {
            margin-top: 20px;
            line-height: 1.5;
            font-size: 11px;
        }
        .sig-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 10px 0 8px;
        }
        .sig-brand img {
            width: 44px;
            height: auto;
        }
        .footnote {
            margin-top: 24px;
            padding-top: 6px;
            border-top: 1px dashed #9ca3af;
            font-size: 9.5px;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
        }
        .class-group, .keep-together {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .print-frame {
            width: 100%;
            border-collapse: collapse;
        }
        .print-spacer-top {
            height: 22px;
        }
        .print-spacer-bottom {
            height: 24px;
        }
        .no-print {
            width: 210mm;
            margin: 12px auto 0;
            text-align: right;
        }
        @media print {
            body { background: #fff; }
            .class-group, .keep-together {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .print-frame {
            width: 100%;
            border-collapse: collapse;
        }
        .print-spacer-top {
            height: 22px;
        }
        .print-spacer-bottom {
            height: 24px;
        }
        .no-print { display: none; }
            .page {
                margin: 0;
                box-shadow: none;
                width: 100%;
                min-height: auto;
                padding: 16px 26px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 18px;background:#7c4a03;color:#fff;border:none;border-radius:4px;cursor:pointer;font-weight:bold;">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="page">
        <div class="top-bar"></div>
        <img src="{{ asset('assets/img/logo-color.png') }}" alt="Watermark" class="watermark">

        <div class="content">
            <table class="print-frame">
                <thead><tr><td class="print-spacer-top"></td></tr></thead>
                <tfoot><tr><td class="print-spacer-bottom"></td></tr></tfoot>
                <tbody><tr><td>
            <div class="header">
                <div class="brand-wrap">
                    <img src="{{ asset('assets/img/logo-color.png') }}" alt="Averroes" class="brand-logo">
                    <div class="brand-text">
                        <div class="brand-name">Averroes</div>
                        <div class="brand-sub">Digital Islamic School</div>
                    </div>
                </div>
                <div class="contact">
                    <div class="contact-row">
                        <svg class="contact-icon" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>088999999744</span>
                    </div>
                    <div class="contact-row">
                        <svg class="contact-icon" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <span>islamicschoolaverroes@gmail.com</span>
                    </div>
                    <div class="contact-row">
                        <svg class="contact-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <span>www.averroes.id</span>
                    </div>
                    <div class="contact-row">
                        <svg class="contact-icon" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Perumahan Permata Jingga Blok Pinang No.5</span>
                    </div>
                </div>
            </div>

            <div class="title">KARTU ADMINISTRASI KEUANGAN SANTRI</div>

            <table class="meta">
                <tr>
                    <td>Nama Santri</td>
                    <td>: {{ $student->full_name }}</td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td>: {{ $student->nisn ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: {{ optional($commitment->start_period)->translatedFormat('F Y') }} – {{ optional($commitment->start_period)?->copy()->addMonths(($commitment->total_years * 12) - 1)->translatedFormat('F Y') }}</td>
                </tr>
            </table>

            <table class="data">
                <tr>
                    <th colspan="4"><em>Data Komitmen Biaya Pendidikan</em></th>
                </tr>
                <tr class="text-center">
                    <td style="background:#f3f4f6;"><em>Laundry</em></td>
                    <td style="background:#f3f4f6;"><em>Biaya Awal Masuk</em></td>
                    <td style="background:#f3f4f6;"><em>Bulanan (SPP dan Uang Makan)</em></td>
                    <td style="background:#f3f4f6;"><em>Daftar Ulang</em></td>
                </tr>
                <tr class="text-center" style="font-weight:bold;font-style:italic;">
                    <td>Rp. {{ number_format($commitment->laundry_fee, 0, ',', '.') }}</td>
                    <td>Rp. {{ number_format($commitment->initial_fee, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($commitment->monthly_spp_fee, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($commitment->reregistration_fee, 0, ',', '.') }}</td>
                </tr>
            </table>

            <table class="data">
                <tr>
                    <th colspan="6" class="section-bar">A. Biaya Tahunan</th>
                </tr>
                <tr>
                    <th style="width:28px;">No</th>
                    <th>Nama Pembayaran</th>
                    <th style="width:110px;">Pembayaran</th>
                    <th style="width:88px;">Tanggal Dibayarkan</th>
                    <th style="width:100px;">Sisa Pembayaran</th>
                    <th style="width:130px;">Keterangan</th>
                </tr>
                @foreach ($annualPayments as $item)
                    @php
                        $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                        $sisa = max(0, (int) $item->amount_due - $paid);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->label }}</td>
                        <td class="text-right">Rp. {{ number_format($paid, 0, ',', '.') }}</td>
                        <td class="text-center">{{ optional($item->paid_at)->format('d/m/Y') ?? '' }}</td>
                        <td class="text-right">{{ $sisa > 0 ? number_format($sisa, 0, ',', '.') : '' }}</td>
                        <td class="{{ $sisa > 0 ? 'unpaid-cell' : '' }}">{{ $item->notes ?? ($sisa == 0 ? 'Lunas' : 'Belum lunas') }}</td>
                    </tr>
                @endforeach
            </table>

            <table class="data">
                <tr>
                    <th colspan="6" class="section-bar">B. Biaya Bulanan</th>
                </tr>
                <tr>
                    <th style="width:28px;">No</th>
                    <th>Nama Pembayaran</th>
                    <th style="width:110px;">Pembayaran</th>
                    <th style="width:88px;">Tanggal Dibayarkan</th>
                    <th style="width:100px;">Sisa Pembayaran</th>
                    <th style="width:130px;">Keterangan</th>
                </tr>
                @foreach ($monthlyByYear as $year => $items)
                    @php
                        $yearPaid = $items->where('status', 'approved')->sum('amount_paid');
                        $yearDue = $items->sum('amount_due');
                        $yearSisa = max(0, $yearDue - $yearPaid);
                        $barClass = $year == 1 ? 'class-bar-green' : 'class-bar-yellow';
                    @endphp
                    <tbody class="class-group">
                    <tr class="{{ $barClass }}">
                        <td class="text-center">{{ $year }}</td>
                        <td>SPP (Uang Makan) Laundry<br>Kelas {{ $year }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    @foreach ($items as $item)
                        @php
                            $paid = $item->status === 'approved' ? (int) $item->amount_paid : 0;
                            $sisa = max(0, (int) $item->amount_due - $paid);
                        @endphp
                        <tr>
                            <td></td>
                            <td>{{ $item->label }}</td>
                            <td class="text-right">{{ $paid > 0 ? 'Rp' . number_format($paid, 0, ',', '.') : '' }}</td>
                            <td class="text-center">{{ optional($item->paid_at)->format('d/m/Y') ?? '' }}</td>
                            <td class="text-right {{ $sisa > 0 ? 'unpaid-cell' : '' }}">{{ $sisa > 0 ? 'Rp' . number_format($sisa, 0, ',', '.') : '' }}</td>
                            <td class="{{ $sisa > 0 ? 'unpaid-cell' : '' }}">{{ $item->notes ?? ($sisa == 0 ? 'Lunas' : 'Belum Lunas') }}</td>
                        </tr>
                    @endforeach
                    <tr class="summary-row">
                        <td></td>
                        <td>Jumlah Total Tagihan</td>
                        <td class="text-right">Rp {{ number_format($yearPaid, 0, ',', '.') }}</td>
                        <td></td>
                        <td class="text-right">Rp {{ number_format($yearSisa, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                    </tbody>
                @endforeach
            </table>

            <div class="keep-together">
            <table class="data">
                <tr>
                    <th colspan="2"><em>Komitmen Yang Belum Dibayarkan</em></th>
                </tr>
                <tr>
                    <td>Tunggakan biaya awal masuk sebesar</td>
                    <td class="text-right" style="width:160px;">Rp {{ number_format($summary['initial_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunggakan SPP (Uang makan) dan Laundry ({{ $summary['monthly_unpaid_count'] }} x Rp {{ number_format($summary['total_monthly_rate'], 0, ',', '.') }})</td>
                    <td class="text-right">Rp {{ number_format($summary['monthly_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunggakan Daftar ulang</td>
                    <td class="text-right">Rp {{ number_format($summary['rereg_arrears'], 0, ',', '.') }}</td>
                </tr>
                <tr class="summary-row">
                    <td>Total</td>
                    <td class="text-right">Rp {{ number_format($summary['total_arrears'], 0, ',', '.') }}</td>
                </tr>
            </table>

            <div class="quote">
                "Satu dinar yang engkau nafkahkan di jalan Allah, satu dinar yang kamu nafkahkan untuk memerdekakan budak,
                satu dinar yang engkau berikan kepada orang-orang miskin, dan satu dinar yang engkau nafkahkan kepada keluargamu,
                maka yang paling besar pahalanya adalah satu dinar yang engkau nafkahkan untuk keluargamu."
                Hadis sahih - Diriwayatkan oleh Muslim
            </div>

            <div class="signature">
                Hormat kami,<br>
                Admin Keuangan Averroes Digital Islamic School<br>
                <div class="sig-brand">
                    <img src="{{ asset('assets/img/logo-color.png') }}" alt="Averroes">
                    <div>
                        <div style="font-size:15px;font-weight:bold;color:#64748b;">Averroes</div>
                        <div style="font-size:9px;color:#64748b;">Digital Islamic School</div>
                    </div>
                </div><br>
                <strong>Ita Rahayuningsih, S.E.</strong>
            </div>

            <div class="footnote">
                <span>Dokumen ini dicetak secara otomatis dari Sistem Manajemen Averroes.</span>
                <span>Tanggal cetak: {{ $printedAt }}</span>
            </div>
            </div>
                </td></tr></tbody>
            </table>
        </div>
    </div>

    <div class="bottom-bar-gold"></div>
    <div class="bottom-bar"></div>
</body>
</html>
