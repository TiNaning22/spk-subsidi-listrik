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
        }
        
        /* Header Section */
        .header-section {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 3px solid #0066CC;
        }
        
        .header-section .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0066CC;
            margin-bottom: 5px;
        }
        
        .header-section h1 {
            font-size: 16px;
            color: #0066CC;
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
            color: #999;
            margin-top: 5px;
        }
        
        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 10px 15px;
            margin-bottom: 12px;
            border-radius: 5px;
            border-left: 4px solid #0066CC;
        }
        
        .info-box h3 {
            font-size: 11px;
            color: #0066CC;
            margin-bottom: 8px;
            text-transform: uppercase;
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
            color: #555;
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
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-card.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .stat-card.green {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            color: #155724;
        }
        
        .stat-card.red {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #721c24;
        }
        
        .stat-card.purple {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #6f42c1;
        }
        
        .stat-card .stat-value {
            font-size: 24px;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .stat-card .stat-label {
            font-size: 9px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Table Section */
        .table-header {
            background: #0066CC;
            color: white;
            padding: 8px 10px;
            margin-bottom: 8px;
            border-radius: 5px;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        table.data-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #5a67d8;
        }
        
        table.data-table td {
            padding: 6px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        table.data-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        
        table.data-table tbody tr:hover {
            background: #edf2f7;
        }
        
        /* Rank Badge */
        .rank-badge {
            display: inline-block;
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 9px;
        }
        
        .rank-top1 {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(255, 215, 0, 0.4);
        }
        
        .rank-top2 {
            background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(192, 192, 192, 0.4);
        }
        
        .rank-top3 {
            background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
            color: white;
            box-shadow: 0 2px 4px rgba(205, 127, 50, 0.4);
        }
        
        .rank-normal {
            background: #e2e8f0;
            color: #4a5568;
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
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-tidak-layak {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Score Bar */
        .score-container {
            text-align: center;
        }
        
        .score-value {
            font-weight: bold;
            color: #0066CC;
            font-size: 9px;
        }
        
        .score-bar {
            display: inline-block;
            width: 60px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 2px;
        }
        
        .score-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
        }
        
        /* Footer */
        .footer-section {
            position: fixed;
            bottom: 5mm;
            left: 10mm;
            right: 10mm;
            text-align: center;
            font-size: 7px;
            color: #999;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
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
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-left: 4px solid #ff9800;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        
        .summary-box h4 {
            color: #856404;
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .summary-box p {
            color: #856404;
            font-size: 8px;
            line-height: 1.4;
        }
        
        /* Legend */
        .legend {
            margin: 10px 0;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 8px;
        }
        
        .legend-title {
            font-weight: bold;
            margin-bottom: 5px;
            color: #495057;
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
            border-radius: 3px;
            margin-right: 5px;
            vertical-align: middle;
        }
        
        /* Address truncate */
        .truncate {
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header-section">
        <div class="logo">⚡ SISTEM SELEKSI PENERIMA BANTUAN</div>
        <h1>Laporan Hasil Perhitungan SMART Method</h1>
        <p class="subtitle">Seleksi Calon Penerima Bantuan Listrik</p>
        <p class="meta-info">
            Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY | HH:mm') }} WIB
        </p>
    </div>

    {{-- Info Periode --}}
    <div class="info-box">
        <h3>📋 Informasi Periode</h3>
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
                    ({{ \Carbon\Carbon::parse($periode->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($periode->tanggal_selesai)) }} hari)
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Periode</div>
                <div class="info-value">: <strong style="color: #28a745;">{{ strtoupper($periode->status ?? 'N/A') }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Deskripsi</div>
                <div class="info-value">: {{ $periode->deskripsi ?? 'Tidak ada deskripsi' }}</div>
            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="stats-container">
        <div class="stat-card blue">
            <div class="stat-value">{{ $stats['total_kandidat'] ?? 0 }}</div>
            <div class="stat-label">Total Kandidat</div>
        </div>
        <div class="stat-card green">
            <div class="stat-value">{{ $stats['layak'] ?? 0 }}</div>
            <div class="stat-label">Dinyatakan Layak</div>
        </div>
        <div class="stat-card red">
            <div class="stat-value">{{ $stats['tidak_layak'] ?? 0 }}</div>
            <div class="stat-label">Tidak Layak</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-value">{{ number_format($stats['rata_rata_skor'] ?? 0, 3) }}</div>
            <div class="stat-label">Skor Rata-rata</div>
        </div>
    </div>

    {{-- Summary Box --}}
    <div class="summary-box">
        <h4>📊 Ringkasan Hasil</h4>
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
            <span class="legend-color" style="background: linear-gradient(135deg, #FFD700, #FFA500);"></span>
            Peringkat 1 (Emas)
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: linear-gradient(135deg, #C0C0C0, #A8A8A8);"></span>
            Peringkat 2 (Perak)
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: linear-gradient(135deg, #CD7F32, #B87333);"></span>
            Peringkat 3 (Perunggu)
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #d4edda;"></span>
            Status Layak
        </div>
        <div class="legend-item">
            <span class="legend-color" style="background: #f8d7da;"></span>
            Status Tidak Layak
        </div>
    </div>

    {{-- Table Header --}}
    <div class="table-header">
        📑 DAFTAR HASIL PERHITUNGAN SELEKSI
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
                        <span class="rank-badge rank-top1">🥇</span>
                    @elseif($item->peringkat == 2)
                        <span class="rank-badge rank-top2">🥈</span>
                    @elseif($item->peringkat == 3)
                        <span class="rank-badge rank-top3">🥉</span>
                    @else
                        <span class="rank-badge rank-normal">{{ $item->peringkat }}</span>
                    @endif
                </td>
                
                {{-- Nama --}}
                <td>
                    <strong style="color: #2d3748;">{{ $item->calonPenerima->nama_kepala_keluarga ?? 'N/A' }}</strong>
                </td>
                
                {{-- No KK --}}
                <td style="font-family: 'Courier New', monospace; font-size: 8px;">
                    {{ $item->calonPenerima->no_kk ?? 'N/A' }}
                </td>
                
                {{-- Alamat --}}
                <td style="font-size: 7px; color: #4a5568;">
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
                <td style="text-align: center; font-weight: bold; color: #667eea;">
                    {{ number_format(($item->skor_akhir_smart ?? 0) * 100, 2) }}%
                </td>
                
                {{-- Status --}}
                <td style="text-align: center;">
                    @if($item->status_rekomendasi === 'Layak')
                        <span class="status-badge status-layak">✓ Layak</span>
                    @else
                        <span class="status-badge status-tidak-layak">✗ Tidak</span>
                    @endif
                </td>
                
                {{-- Tanggal --}}
                <td style="text-align: center; font-size: 7px; color: #718096;">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 30px; color: #cbd5e0;">
                    <strong>Tidak ada data hasil perhitungan</strong>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Additional Statistics --}}
    @if($hasilPerhitungan->count() > 0)
    <div style="margin-top: 15px; padding: 10px; background: #f7fafc; border-radius: 5px; border: 1px solid #e2e8f0;">
        <table style="width: 100%; font-size: 8px;">
            <tr>
                <td style="width: 25%; padding: 5px;">
                    <strong>Skor Tertinggi:</strong> {{ number_format($stats['skor_tertinggi'] ?? 0, 4) }}
                </td>
                <td style="width: 25%; padding: 5px;">
                    <strong>Skor Terendah:</strong> {{ number_format($stats['skor_terendah'] ?? 0, 4) }}
                </td>
                <td style="width: 25%; padding: 5px;">
                    <strong>Skor Rata-rata:</strong> {{ number_format($stats['rata_rata_skor'] ?? 0, 4) }}
                </td>
                <td style="width: 25%; padding: 5px;">
                    <strong>Persentase Layak:</strong> 
                    {{ $stats['total_kandidat'] > 0 ? number_format(($stats['layak'] / $stats['total_kandidat']) * 100, 1) : 0 }}%
                </td>
            </tr>
        </table>
    </div>
    @endif

    {{-- Method Info --}}
    <div style="margin-top: 15px; padding: 10px; background: #edf2f7; border-left: 4px solid #4299e1; border-radius: 5px;">
        <strong style="font-size: 9px; color: #2c5282;">Metode SMART (Simple Multi-Attribute Rating Technique):</strong>
        <p style="font-size: 8px; color: #4a5568; margin-top: 5px; line-height: 1.4;">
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
        <p style="font-style: italic; color: #a0aec0;">
            Untuk informasi lebih lanjut, hubungi administrator sistem
        </p>
    </div>

    {{-- Page Number --}}
    <div class="page-number"></div>
</body>
</html> Layak</p>
        </div>
        <div class="stat-box">
            <h3 style="color: #6f42c1;">{{ number_format($stats['rata_rata_skor'] ?? 0, 2) }}</h3>
            <p>Skor Rata-rata</p>
        </div>
    </div>

    {{-- Data Table --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">PERINGKAT</th>
                <th style="width: 22%;">NAMA KEPALA KELUARGA</th>
                <th style="width: 15%;">NO. KK</th>
                <th style="width: 30%;">ALAMAT</th>
                <th style="width: 10%; text-align: center;">SKOR</th>
                <th style="width: 15%; text-align: center;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasilPerhitungan as $item)
            <tr>
                <td style="text-align: center;">
                    @if($item->peringkat <= 3)
                        <span class="rank-badge rank-top3">{{ $item->peringkat }}</span>
                    @else
                        <span class="rank-badge rank-normal">{{ $item->peringkat }}</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $item->calonPenerima->nama_kepala_keluarga ?? 'N/A' }}</strong>
                </td>
                <td style="font-family: 'Courier New', monospace;">{{ $item->calonPenerima->no_kk ?? 'N/A' }}</td>
                <td style="font-size: 9px;">{{ $item->calonPenerima->alamat ?? 'N/A' }}</td>
                <td style="text-align: center;">
                    <strong>{{ number_format($item->skor_akhir_smart ?? 0, 3) }}</strong>
                </td>
                <td style="text-align: center;">
                    @if($item->status_rekomendasi === 'Layak')
                        <span class="status-badge status-layak">✓ LAYAK</span>
                    @else
                        <span class="status-badge status-tidak-layak">✗ TIDAK LAYAK</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px; color: #999;">
                    Tidak ada data hasil perhitungan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Sistem Seleksi Calon Penerima Bantuan</p>
        <p>© {{ date('Y') }} - Confidential Document</p>
    </div>
</body>
</html>