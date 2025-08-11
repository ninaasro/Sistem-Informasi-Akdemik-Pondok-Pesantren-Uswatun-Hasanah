<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Santri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .header p {
            margin: 5px 0;
            font-size: 10px;
            color: #666;
        }

        .info-section {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }

        .info-item {
            font-size: 10px;
        }

        .info-item strong {
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #34495e;
            color: white;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
        }

        td {
            padding: 6px;
            text-align: center;
            vertical-align: middle;
        }

        td:nth-child(2) {
            text-align: left;
        }

        .status-display {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
            color: white;
            min-width: 60px;
        }

        .status-display.present {
            background-color: #28a745;
        }

        .status-display.absent {
            background-color: #dc3545;
        }

        .status-display.not-set {
            background-color: #6c757d;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }

        .summary {
            margin-top: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            font-size: 10px;
        }

        .summary-item {
            display: inline-block;
            margin-right: 20px;
        }

        .period-info {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 11px;
        }

        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI SANTRI</h1>
        <p>Sistem Informasi Akademik Pesantren</p>
    </div>

    @if(isset($filters['start_date']) || isset($filters['end_date']))
        <div class="period-info">
            <strong>Periode Laporan:</strong>
            @if(isset($filters['start_date']) && isset($filters['end_date']))
                {{ \Carbon\Carbon::parse($filters['start_date'])->translatedFormat('d F Y') }} -
                {{ \Carbon\Carbon::parse($filters['end_date'])->translatedFormat('d F Y') }}
            @elseif(isset($filters['start_date']))
                Mulai {{ \Carbon\Carbon::parse($filters['start_date'])->translatedFormat('d F Y') }}
            @elseif(isset($filters['end_date']))
                Sampai {{ \Carbon\Carbon::parse($filters['end_date'])->translatedFormat('d F Y') }}
            @endif
        </div>
    @endif

    <div class="info-section">
        <div class="info-item">
            <strong>Filter Diterapkan:</strong><br>
            @if(isset($filters['kelas']) && $filters['kelas'])
                Kelas: {{ $filters['kelas'] }}<br>
            @endif
            @if(isset($filters['status']) && $filters['status'])
                Status: {{ $filters['status'] }}<br>
            @endif
            @if(!isset($filters['kelas']) && !isset($filters['status']))
                Semua Data
            @endif
        </div>
        <div class="info-item">
            <strong>Total Data:</strong> {{ $absensi->count() }} record
        </div>
    </div>

    @if($absensi->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="30%">Nama Santri</th>
                    <th width="15%">Kelas</th>
                    <th width="25%">Tanggal</th>
                    <th width="22%">Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($absensi as $index => $absen)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: left;">{{ $absen->santri->nama_santri ?? '-' }}</td>
                        <td>{{ $absen->santri->kelas->kelas ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>
                            @if($absen->keterangan == 'Hadir')
                                <span class="status-display present">Hadir</span>
                            @elseif($absen->keterangan == 'Tidak Hadir')
                                <span class="status-display absent">Tidak Hadir</span>
                            @else
                                <span class="status-display not-set">Belum Dicatat</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Summary Statistics --}}
        <div class="summary">
            <strong>Ringkasan Statistik:</strong>
            <div style="margin-top: 10px;">
                @php
                    $totalHadir = $absensi->where('keterangan', 'Hadir')->count();
                    $totalTidakHadir = $absensi->where('keterangan', 'Tidak Hadir')->count();
                    $totalBelumDicatat = $absensi->whereNotIn('keterangan', ['Hadir', 'Tidak Hadir'])->count();
                    $total = $absensi->count();

                    $persentaseHadir = $total > 0 ? round(($totalHadir / $total) * 100, 1) : 0;
                    $persentaseTidakHadir = $total > 0 ? round(($totalTidakHadir / $total) * 100, 1) : 0;
                @endphp
                <span class="summary-item"><strong>Total Hadir:</strong> {{ $totalHadir }} ({{ $persentaseHadir }}%)</span>
                <span class="summary-item"><strong>Total Tidak Hadir:</strong> {{ $totalTidakHadir }} ({{ $persentaseTidakHadir }}%)</span>
                @if($totalBelumDicatat > 0)
                    <span class="summary-item"><strong>Belum Dicatat:</strong> {{ $totalBelumDicatat }}</span>
                @endif
            </div>

            @if(isset($filters['start_date']) && isset($filters['end_date']))
                @php
                    $startDate = \Carbon\Carbon::parse($filters['start_date']);
                    $endDate = \Carbon\Carbon::parse($filters['end_date']);
                    $totalHari = $startDate->diffInDays($endDate) + 1;
                @endphp
                <div style="margin-top: 10px;">
                    <strong>Informasi Periode:</strong>
                    <span class="summary-item">Total Hari: {{ $totalHari }} hari</span>
                    <span class="summary-item">Rata-rata Kehadiran Harian: {{ $totalHari > 0 ? round($totalHadir / $totalHari, 1) : 0 }} santri/hari</span>
                </div>
            @endif
        </div>

        {{-- Breakdown by Class if no class filter applied --}}
        @if(!isset($filters['kelas']) || !$filters['kelas'])
            @php
                $kelasSummary = $absensi->groupBy(function($item) {
                    return $item->santri->kelas->kelas ?? 'Tidak Diketahui';
                });
            @endphp
            @if($kelasSummary->count() > 1)
                <div class="summary" style="margin-top: 15px;">
                    <strong>Ringkasan Per Kelas:</strong>
                    <div style="margin-top: 10px;">
                        @foreach($kelasSummary as $kelas => $absensiKelas)
                            @php
                                $hadirKelas = $absensiKelas->where('keterangan', 'Hadir')->count();
                                $tidakHadirKelas = $absensiKelas->where('keterangan', 'Tidak Hadir')->count();
                                $totalKelas = $absensiKelas->count();
                                $persentaseKelas = $totalKelas > 0 ? round(($hadirKelas / $totalKelas) * 100, 1) : 0;
                            @endphp
                            <div style="margin-bottom: 5px;">
                                <strong>{{ $kelas }}:</strong>
                                {{ $hadirKelas }}/{{ $totalKelas }} hadir ({{ $persentaseKelas }}%)
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    @else
        <div class="no-data">
            <h3>Tidak ada data absensi yang ditemukan</h3>
            <p>Silakan periksa filter yang diterapkan atau pastikan data absensi sudah diinputkan.</p>
        </div>
    @endif

    <div class="footer">
        <p>--- Akhir Laporan ---</p>
    </div>
</body>
</html>
