<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Nilai Santri</title>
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

        .grade-display {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 9px;
            color: white;
        }

        .grade-excellent { background-color: #28a745; }
        .grade-good { background-color: #17a2b8; }
        .grade-average { background-color: #ffc107; color: #212529; }
        .grade-poor { background-color: #dc3545; }
        .grade-none { background-color: #6c757d; }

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

        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN NILAI SANTRI</h1>
        <p>Sistem Informasi Akademik Pesantren</p>
    </div>

    <div class="info-section">
        <div class="info-item">
            <strong>Filter Diterapkan:</strong><br>
            @if(isset($filters['kelas']) && $filters['kelas'])
                Kelas: {{ $filters['kelas'] }}<br>
            @endif
            @if(isset($filters['mapel']) && $filters['mapel'])
                Mata Pelajaran: {{ $filters['mapel'] }}<br>
            @endif
            @if(!isset($filters['kelas']) && !isset($filters['mapel']))
                Semua Data
            @endif
        </div>
        <div class="info-item">
            <strong>Total Data:</strong> {{ $nilais->count() }} record
        </div>
    </div>

    @if($nilais->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Santri</th>
                    <th width="10%">Kelas</th>
                    <th width="20%">Mata Pelajaran</th>
                    <th width="11%">Nilai Harian</th>
                    <th width="11%">Nilai UTS</th>
                    <th width="11%">Nilai UAS</th>
                    <th width="12%">Rata-Rata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilais as $index => $nilai)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: left;">{{ $nilai->santri->nama_santri ?? '-' }}</td>
                        <td>{{ $nilai->kelas->kelas ?? '-' }}</td>
                        <td style="text-align: left;">{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                        <td>
                            @php
                                $nilaiHarian = $nilai->nilai_harian;
                                $gradeClass = 'grade-none';
                                if($nilaiHarian >= 90) $gradeClass = 'grade-excellent';
                                elseif($nilaiHarian >= 80) $gradeClass = 'grade-good';
                                elseif($nilaiHarian >= 70) $gradeClass = 'grade-average';
                                elseif($nilaiHarian > 0) $gradeClass = 'grade-poor';
                            @endphp
                            @if($nilaiHarian)
                                <span class="grade-display {{ $gradeClass }}">{{ $nilaiHarian }}</span>
                            @else
                                <span class="grade-display grade-none">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $nilaiUts = $nilai->nilai_uts;
                                $gradeClass = 'grade-none';
                                if($nilaiUts >= 90) $gradeClass = 'grade-excellent';
                                elseif($nilaiUts >= 80) $gradeClass = 'grade-good';
                                elseif($nilaiUts >= 70) $gradeClass = 'grade-average';
                                elseif($nilaiUts > 0) $gradeClass = 'grade-poor';
                            @endphp
                            @if($nilaiUts)
                                <span class="grade-display {{ $gradeClass }}">{{ $nilaiUts }}</span>
                            @else
                                <span class="grade-display grade-none">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $nilaiUas = $nilai->nilai_uas;
                                $gradeClass = 'grade-none';
                                if($nilaiUas >= 90) $gradeClass = 'grade-excellent';
                                elseif($nilaiUas >= 80) $gradeClass = 'grade-good';
                                elseif($nilaiUas >= 70) $gradeClass = 'grade-average';
                                elseif($nilaiUas > 0) $gradeClass = 'grade-poor';
                            @endphp
                            @if($nilaiUas)
                                <span class="grade-display {{ $gradeClass }}">{{ $nilaiUas }}</span>
                            @else
                                <span class="grade-display grade-none">-</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $rataRata = $nilai->rata_rata;
                                $gradeClass = 'grade-none';
                                if($rataRata >= 90) $gradeClass = 'grade-excellent';
                                elseif($rataRata >= 80) $gradeClass = 'grade-good';
                                elseif($rataRata >= 70) $gradeClass = 'grade-average';
                                elseif($rataRata > 0) $gradeClass = 'grade-poor';
                            @endphp
                            @if($rataRata)
                                <span class="grade-display {{ $gradeClass }}">{{ number_format($rataRata, 2) }}</span>
                            @else
                                <span class="grade-display grade-none">-</span>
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
                    $excellent = $nilais->filter(fn($n) => $n->rata_rata >= 90)->count();
                    $good = $nilais->filter(fn($n) => $n->rata_rata >= 80 && $n->rata_rata < 90)->count();
                    $average = $nilais->filter(fn($n) => $n->rata_rata >= 70 && $n->rata_rata < 80)->count();
                    $poor = $nilais->filter(fn($n) => $n->rata_rata < 70 && $n->rata_rata > 0)->count();
                    $noGrade = $nilais->filter(fn($n) => !$n->rata_rata)->count();
                @endphp
                <span class="summary-item"><strong>Sangat Baik (90-100):</strong> {{ $excellent }}</span>
                <span class="summary-item"><strong>Baik (80-89):</strong> {{ $good }}</span>
                <span class="summary-item"><strong>Cukup (70-79):</strong> {{ $average }}</span>
                <span class="summary-item"><strong>Kurang (<70):</strong> {{ $poor }}</span>
                @if($noGrade > 0)
                    <span class="summary-item"><strong>Belum Ada Nilai:</strong> {{ $noGrade }}</span>
                @endif
            </div>
        </div>
    @else
        <div class="no-data">
            <h3>Tidak ada data nilai yang ditemukan</h3>
            <p>Silakan periksa filter yang diterapkan atau pastikan data nilai sudah diinputkan.</p>
        </div>
    @endif

    <div class="footer">
        <p>--- Akhir Laporan ---</p>
    </div>
</body>
</html>
