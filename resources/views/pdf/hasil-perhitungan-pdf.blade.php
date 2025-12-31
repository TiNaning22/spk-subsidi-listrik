<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Perhitungan - {{ $periode->nama_periode ?? 'N/A' }}</title>
    <style>
        @page {
            margin: 15mm 10mm;
            size: A4 landscape;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 9px;
            color: #333;
            line-height: 1.3;
            background: #ffffff;
        }
        
        /* Header Section */
        .header-section {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #125d72;
        }
        
        .header-section .logo {
            font-size: 20px;
            font-weight: bold;
            color: #125d72;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        
        .header-section h1 {
            font-size: 16px;
            color: #14a2ba;
            margin: 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header-section .subtitle {
            font-size: 11px;
            color: #666;
            margin: 3px 0;
        }
        
        .header-section .meta-info {
            font-size: 8px;
            color: #777;
            margin-top: 5px;
            font-style: italic;
        }
        
        /* Info Box */
        .info-box {
            background: #e7f6f9;
            padding: 10px 15px;
            margin-bottom: 12px;
            border-radius: 4px;
            border: 1px solid #14a2ba;
        }
        
        .info-box h3 {
            font-size: 11px;
            color: #125d72;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 180px;
            padding: 3px 5px;
            font-weight: bold;
            color: #125d72;
            font-size: 9px;
        }
        
        .info-value {
            display: table-cell;
            padding: 3px 5px;
            color: #333;
            font-size: 9px;
        }
        
        /* Statistics Cards */
        .stats-container {
            display: table;
            width: 100%;
            margin-bottom: 12px;
            border-spacing: 8px 0;
        }
        
        .stat-card {
            display: table-cell;
            width: 25%;
            padding: 12px 10px;
            text-align: center;
            border-radius: 6px;
            background: #ffffff;
            border: 1px solid #d9d9d9;
        }
        
        .stat-card .stat-icon {
            font-size: 16px;
            margin-bottom: 5px;
            color: #125d72;
        }
        
        .stat-card .stat-value {
            font-size: 22px;
            font-weight: bold;
            margin: 5px 0;
            color: #125d72;
        }
        
        .stat-card .stat-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }
        
        /* Table Section */
        .table-header {
            background: #125d72;
            color: white;
            padding: 8px 10px;
            margin-bottom: 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        
        table.data-table thead tr {
            background: #125d72;
            color: white;
        }
        
        table.data-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #0e4a5a;
        }
        
        table.data-table td {
            padding: 6px 5px;
            border: 1px solid #d9d9d9;
            vertical-align: middle;
        }
        
        table.data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        
        /* Rank Badge */
        .rank-badge {
            display: inline-block;
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }
        
        .rank-top1 {
            background: #125d72;
            color: white;
        }
        
        .rank-top2 {
            background: #14a2ba;
            color: white;
        }
        
        .rank-top3 {
            background: #efe62f;
            color: #333;
        }
        
        .rank-normal {
            background: #e7f6f9;
            color: #125d72;
            border: 1px solid #14a2ba;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .status-layak {
            background: #e7f6f9;
            color: #125d72;
            border: 1px solid #14a2ba;
        }
        
        .status-tidak-layak {
            background: #f8f0f0;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Score Bar */
        .score-container {
            text-align: center;
        }
        
        .score-value {
            font-weight: bold;
            color: #125d72;
            font-size: 9px;
        }
        
        .score-bar {
            display: inline-block;
            width: 60px;
            height: 4px;
            background: #d9d9d9;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 2px;
        }
        
        .score-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #125d72 0%, #14a2ba 100%);
        }
        
        /* Footer */
        .footer-section {
            position: fixed;
            bottom: 5mm;
            left: 10mm;
            right: 10mm;
            text-align: center;
            font-size: 7px;
            color: #777;
            padding-top: 8px;
            border-top: 1px solid #d9d9d9;
        }
        
        .footer-section p {
            margin: 2px 0;
        }
        
        .footer-section .disclaimer {
            font-style: italic;
            color: #666;
            margin-bottom: 3px;
        }
        
        /* Page Number */
        .page-number {
            position: fixed;
            bottom: 5mm;
            right: 10mm;
            font-size: 8px;
            color: #666;
        }
        
        .page-number:before {
            content: "Halaman " counter(page);
        }
        
        /* Summary Box */
        .summary-box {
            background: #e7f6f9;
            border: 1px solid #14a2ba;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        
        .summary-box h4 {
            color: #125d72;
            font-size: 10px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .summary-box p {
            color: #333;
            font-size: 8px;
            line-height: 1.4;
        }
        
        /* Legend */
        .legend {
            margin: 10px 0;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 4px;
            font-size: 8px;
            border: 1px solid #d9d9d9;
        }
        
        .legend-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: #125d72;
        }
        
        .legend-item {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 3px;
        }
        
        .legend-color {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 2px;
            margin-right: 5px;
            vertical-align: middle;
            border: 1px solid #ddd;
        }
        
        /* Method Info */
        .method-info {
            margin-top: 15px;
            padding: 10px;
            background: #e7f6f9;
            border-radius: 4px;
            border: 1px solid #14a2ba;
        }
        
        .method-info strong {
            font-size: 9px;
            color: #125d72;
        }
        
        .method-info p {
            font-size: 8px;
            color: #333;
            margin-top: 5px;
            line-height: 1.4;
        }
        
        /* Additional Statistics */
        .additional-stats {
            margin-top: 15px;
            padding: 10px;
            background: #f7fafc;
            border-radius: 4px;
            border: 1px solid #d9d9d9;
        }
        
        .additional-stats table {
            width: 100%;
            font-size: 8px;
        }
        
        .additional-stats td {
            padding: 5px;
            color: #333;
        }
        
        .additional-stats strong {
            color: #125d72;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header-section">
        <div class="logo">SISTEM SELEKSI PENERIMA BANTUAN</div>
        <h1>Laporan Hasil Perhitungan SMART Method</h1>
        <p class="subtitle">Seleksi Calon Penerima Bantuan Listrik</p>
        <p class="meta-info">
            Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY | HH:mm') }} WIB
        </p>
    </div>

    {{-- Info Periode --}}
    <div class="info-box">
        <h3>Informasi Periode</h3>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nama Periode</div>
                <div class="info-value">: <strong>{{ $periode->nama_periode ?? 'N/A' }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Durasi Periode</div>
                <div class="info-value">
                    : {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->locale('id')->isoFormat('D MMMM YYYY') }} 
                    s/d 
                    {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->locale('id')->isoFormat('D MMMM YYYY') }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Periode</div>
                <div class="info-value">: <strong style="color: #125d72;">{{ strtoupper($periode->status ?? 'N/A') }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Deskripsi</div>
                <div class="info-value">: {{ $periode->deskripsi ?? 'Tidak ada deskripsi' }}</div>
            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-value">{{ $stats['total_kandidat'] ?? 0 }}</div>
            <div class="stat-label">Total Kandidat</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <div class="stat-value">{{ $stats['layak'] ?? 0 }}</div>
            <div class="stat-label">Dinyatakan Layak</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✗</div>
            <div class="stat-value">{{ $stats['tidak_layak'] ?? 0 }}</div>
            <div class="stat-label">Tidak Layak</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-value">{{ number_format($stats['rata_rata_skor'] ?? 0, 3) }}</div>
            <div class="stat-label">Skor Rata-rata</div>
        </div>
    </div>

    {{-- Summary Box --}}
    <div class="summary-box">
        <h4>Ringkasan Hasil</h4>
        <p>
            Dari total <strong>{{ $stats['total_kandidat'] ?? 0 }}</strong> kandidat yang mengikuti seleksi, 
            sebanyak <strong>{{ $stats['layak'] ?? 0 }}</strong> kandidat ({{ $stats['total_kandidat'] > 0 ? number_format(($stats['layak'] / $stats['total_kandidat']) * 100, 1) : 0 }}%) 
            dinyatakan <strong>LAYAK</strong> menerima bantuan berdasarkan perhitungan SMART Method.
            Skor tertinggi: <strong>{{ number_format($stats['skor_tertinggi'] ?? 0, 4) }}</strong>, 
            Skor terendah: <strong>{{ number_format($stats['skor_terendah'] ?? 0, 4) }}</strong>.
        </p>
    </div>

    {{-- Legend --}}
    <div class="legend">
        <div class="legend-title">Keterangan:</div>
        <div class="legend-item">
            <span class="legend-color" style="background: #125d72;"></span>
            Peringkat 1
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #14a2ba;"></span>
            Peringkat 2
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #efe62f;"></span>
            Peringkat 3
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #e7f6f9; border: 1px solid #14a2ba;"></span>
            Status Layak
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #f8f0f0;"></span>
            Status Tidak Layak
        </div>
    </div>

    {{-- Table Header --}}
    <div class="table-header">
        DAFTAR HASIL PERHITUNGAN SELEKSI
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">RANK</th>
                <th style="width: 20%;">NAMA KEPALA KELUARGA</th>
                <th style="width: 13%;">NO. KK</th>
                <th style="width: 27%;">ALAMAT</th>
                <th style="width: 10%; text-align: center;">SKOR AKHIR</th>
                <th style="width: 10%; text-align: center;">PERSENTASE</th>
                <th style="width: 10%; text-align: center;">STATUS</th>
                <th style="width: 5%; text-align: center;">TGL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasilPerhitungan as $item)
            <tr>
                {{-- Rank --}}
                <td style="text-align: center;">
                    @if($item->peringkat == 1)
                        <span class="rank-badge rank-top1">{{ $item->peringkat }}</span>
                    @elseif($item->peringkat == 2)
                        <span class="rank-badge rank-top2">{{ $item->peringkat }}</span>
                    @elseif($item->peringkat == 3)
                        <span class="rank-badge rank-top3">{{ $item->peringkat }}</span>
                    @else
                        <span class="rank-badge rank-normal">{{ $item->peringkat }}</span>
                    @endif
                </td>
                
                {{-- Nama --}}
                <td>
                    <strong style="color: #125d72;">{{ $item->calonPenerima->nama_kepala_keluarga ?? 'N/A' }}</strong>
                </td>
                
                {{-- No KK --}}
                <td style="font-family: 'Courier New', monospace; font-size: 8px; color: #333;">
                    {{ $item->calonPenerima->no_kk ?? 'N/A' }}
                </td>
                
                {{-- Alamat --}}
                <td style="font-size: 7px; color: #555;">
                    {{ Str::limit($item->calonPenerima->alamat ?? 'N/A', 80) }}
                </td>
                
                {{-- Skor Akhir --}}
                <td class="score-container">
                    <div class="score-value">{{ number_format($item->skor_akhir_smart ?? 0, 4) }}</div>
                    <div class="score-bar">
                        <div class="score-bar-fill" style="width: {{ ($item->skor_akhir_smart ?? 0) * 100 }}%;"></div>
                    </div>
                </td>
                
                {{-- Persentase --}}
                <td style="text-align: center; font-weight: bold; color: #125d72;">
                    {{ number_format(($item->skor_akhir_smart ?? 0) * 100, 2) }}%
                </td>
                
                {{-- Status --}}
                <td style="text-align: center;">
                    @if($item->status_rekomendasi === 'Layak')
                        <span class="status-badge status-layak">LAYAK</span>
                    @else
                        <span class="status-badge status-tidak-layak">TIDAK</span>
                    @endif
                </td>
                
                {{-- Tanggal --}}
                <td style="text-align: center; font-size: 7px; color: #666;">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 30px; color: #999;">
                    <strong>Tidak ada data hasil perhitungan</strong>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Additional Statistics --}}
    @if($hasilPerhitungan->count() > 0)
    <div class="additional-stats">
        <table>
            <tr>
                <td style="width: 25%;">
                    <strong>Skor Tertinggi:</strong> {{ number_format($stats['skor_tertinggi'] ?? 0, 4) }}
                </td>
                <td style="width: 25%;">
                    <strong>Skor Terendah:</strong> {{ number_format($stats['skor_terendah'] ?? 0, 4) }}
                </td>
                <td style="width: 25%;">
                    <strong>Skor Rata-rata:</strong> {{ number_format($stats['rata_rata_skor'] ?? 0, 4) }}
                </td>
                <td style="width: 25%;">
                    <strong>Persentase Layak:</strong> 
                    {{ $stats['total_kandidat'] > 0 ? number_format(($stats['layak'] / $stats['total_kandidat']) * 100, 1) : 0 }}%
                </td>
            </tr>
        </table>
    </div>
    @endif

    {{-- Method Info --}}
    <div class="method-info">
        <strong>Metode SMART (Simple Multi-Attribute Rating Technique):</strong>
        <p>
            Hasil perhitungan ini menggunakan metode SMART dengan formula: <strong>Skor = Σ (Utility × Bobot Normalized)</strong>.
            Setiap kandidat dinilai berdasarkan kriteria yang telah ditentukan, dan skor akhir digunakan untuk menentukan 
            kelayakan penerimaan bantuan. Kandidat dengan skor lebih tinggi memiliki prioritas lebih tinggi.
        </p>
    </div>

    {{-- Footer --}}
    <div class="footer-section">
        <p class="disclaimer">
            <strong>Disclaimer:</strong> Dokumen ini bersifat rahasia dan hanya untuk keperluan internal.
            Hasil perhitungan merupakan rekomendasi sistem berdasarkan data yang diinput.
        </p>
        <p>
            © {{ date('Y') }} Sistem Seleksi Penerima Bantuan - Laporan digenerate secara otomatis
        </p>
        <p style="font-style: italic; color: #777;">
            Untuk informasi lebih lanjut, hubungi administrator sistem
        </p>
    </div>

    {{-- Page Number --}}
    <div class="page-number"></div>
</body>
</html>