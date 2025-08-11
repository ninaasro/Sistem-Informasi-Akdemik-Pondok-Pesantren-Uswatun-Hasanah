@extends('template.master')

@section('css')
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .statistic-modern-container {
            width: 100%;
            max-width: 100%;
            margin: 0 auto 24px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 3px 16px rgba(60, 60, 60, .08);
            padding: 32px 24px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .stat-card-header {
            font-size: 1.17rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 14px;
            color: #2e3a4b;
            letter-spacing: .01em;
        }

        .stat-chart-card {
            width: 220px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .stat-info-card {
            width: 100%;
            background: #f8f8fc;
            border-radius: 12px;
            box-shadow: 0 1px 7px rgba(60, 60, 60, .07);
            padding: 14px 10px;
        }

        .stat-info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 1.07rem;
            padding: 8px 0;
            border-bottom: 1px solid #ededf3;
        }

        .stat-info-row:last-child {
            border-bottom: 0;
        }

        .stat-label {
            font-weight: 500;
            color: #50546c;
        }

        .stat-value {
            font-weight: 700;
            letter-spacing: .02em;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .badge-hadir {
            background: #e9fbe7;
            color: #34b233;
            border-radius: 10px;
            font-size: .99rem;
            padding: 2px 14px;
        }

        .badge-tdkhadir {
            background: #feeaea;
            color: #ea2d2d;
            border-radius: 10px;
            font-size: .99rem;
            padding: 2px 14px;
        }

        .badge-total {
            background: #ececec;
            color: #4d4d4d;
            border-radius: 10px;
            font-size: .99rem;
            padding: 2px 14px;
        }

        .statistic-explanation {
            text-align: center;
            font-size: .93rem;
            color: #6a6f8c;
            margin-top: 12px;
            letter-spacing: .02em;
        }

        .dashboard-stat-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: stretch;
            gap: 40px;
            margin-bottom: 28px;
        }

        .piechart-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(70, 70, 140, .09);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 16px 16px;
            min-width: 320px;
        }

        .gender-table-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(70, 70, 140, .09);
            min-width: 260px;
            padding: 24px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .gender-table-title {
            font-weight: 600;
            font-size: 20px;
            color: #282861;
            margin-bottom: 10px;
            text-align: center;
        }

        .table-gender {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            font-size: 1.15rem;
        }

        .table-gender th,
        .table-gender td {
            padding: 9px 18px;
        }

        .table-gender th {
            background: #f5f7fb;
            color: #282861;
            border-radius: 8px 8px 0 0;
            font-weight: 500;
        }

        .table-gender tr {
            background: #f9f9fc;
            border-radius: 8px;
        }

        .table-gender tr:last-child td {
            font-weight: 700;
            background: #eef1fb;
        }

        .gender-desc {
            text-align: center;
            font-size: 1.18rem;
            color: #4a4a7c;
            margin: 18px 0 28px;
            font-weight: 500;
        }

        .gender-highlight {
            color: #36A2EB;
            font-weight: 700;
        }

        .gender-highlight2 {
            color: #F45B69;
            font-weight: 700;
        }

        .gender-total {
            color: #222;
            font-weight: 700;
            font-size: 1.18rem;
        }

        @media (max-width: 991px) {
            .dashboard-stat-row {
                flex-direction: column;
                gap: 20px;
            }

            .piechart-box,
            .gender-table-box {
                min-width: unset;
                width: 100%;
                max-width: 480px;
                margin: auto;
            }
        }

        .filter-section {
            margin-bottom: 20px;
        }

        .filter-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
            margin-bottom: 15px;
        }

        .filter-item {
            flex: 1 1 200px;
            min-width: 180px;
        }

        .filter-item label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: .9rem;
        }

        .export-header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }

        .export-header .btn {
            margin-left: 10px;
        }

        .card-tabs {
            border-bottom: 1px solid #dee2e6;
        }

        .nav-tabs .nav-link {
            border: none;
            font-weight: 500;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            border-bottom: 3px solid #007bff;
            color: #007bff;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: .9rem;
        }

        .table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }

        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .table tr:hover td {
            background: #f8fafc;
        }

        .grade-display {
            display: inline-block;
            padding: .25rem .5rem;
            border-radius: .25rem;
            font-weight: 500;
            font-size: .875rem;
            min-width: 50px;
            text-align: center;
        }

        .grade-excellent {
            background: #28a745;
            color: #fff;
        }

        .grade-good {
            background: #17a2b8;
            color: #fff;
        }

        .grade-average {
            background: #ffc107;
            color: #212529;
        }

        .grade-poor {
            background: #dc3545;
            color: #fff;
        }

        .grade-none {
            background: #6c757d;
            color: #fff;
        }

        .status-display {
            padding: .25rem .5rem;
            border-radius: .2rem;
            font-size: .875rem;
            font-weight: 500;
            display: inline-block;
            min-width: 100px;
            text-align: center;
        }

        .status-display.present {
            background: #28a745;
            color: #fff;
        }

        .status-display.absent {
            background: #dc3545;
            color: #fff;
        }

        .status-display.not-set {
            background: #6c757d;
            color: #fff;
        }

        .stat-card {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, .1);
        }

        .stat-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .pagination {
            justify-content: center;
        }

        /* Hilangkan zebra odd/even DataTables (biar gak bentrok styling) */
        #tabel-absensi.dataTable tbody tr.odd,
        #tabel-absensi.dataTable tbody tr.even,
        #tabel-absensi.dataTable.stripe tbody tr.odd,
        #tabel-absensi.dataTable.stripe tbody tr.even,
        #tabel-absensi.dataTable.display tbody tr.odd,
        #tabel-absensi.dataTable.display tbody tr.even,
        #tabel-absensi tbody tr.odd td,
        #tabel-absensi tbody tr.even td {
            background-color: transparent !important;
        }

        /* Sembunyikan paginate DataTables */
        #tabel-nilai_wrapper .dataTables_paginate,
        #tabel-absensi_wrapper .dataTables_paginate {
            display: none !important;
        }

        /* Sembunyikan tombol Prev/Next Laravel paginate */
        .pagination .page-item:first-child,
        .pagination .page-item:last-child {
            display: none !important;
        }

        nav[role="navigation"][aria-label="Pagination Navigation"] a[rel="prev"],
        nav[role="navigation"][aria-label="Pagination Navigation"] a[rel="next"],
        nav[role="navigation"][aria-label="Pagination Navigation"] span[aria-disabled="true"][aria-label*="Previous"],
        nav[role="navigation"][aria-label="Pagination Navigation"] span[aria-disabled="true"][aria-label*="Next"] {
            display: none !important;
        }

        /* Equal height cols */
        .equal-col {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .equal-card {
            flex: 1;
        }
    </style>
@endsection

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-primary">{{ session()->get('success') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session()->get('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Laporan Gabungan Nilai dan Absensi Santri</h3>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs card-tabs" id="laporanTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="nilai-tab" data-toggle="tab" href="#nilai" role="tab">Nilai
                        Santri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="absensi-tab" data-toggle="tab" href="#absensi" role="tab">Absensi Santri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="statistik-tab" data-toggle="tab" href="#statistik" role="tab">Statistik</a>
                </li>
            </ul>

            <div class="tab-content" id="laporanTabsContent">
                {{-- TAB NILAI --}}
                <div class="tab-pane fade show active" id="nilai" role="tabpanel">
                    <div class="mt-3">
                        <div class="export-header">
                            <a href="{{ route('laporan.export.nilai', [
                                'kelas' => request('kelas'),
                                'mapel' => request('mapel'),
                            ]) }}"
                                class="btn btn-danger" target="_blank">
                                Export Nilai PDF
                            </a>
                        </div>

                        <div class="filter-section mt-3">
                            <form method="GET" action="" id="filter-nilai-form">
                                <div class="filter-container">
                                    <div class="filter-item">
                                        <label for="kelas">Kelas</label>
                                        <select name="kelas" id="filter-kelas-nilai" class="form-control">
                                            <option value="">Semua Kelas</option>
                                            @php $allKelas = \App\Models\Kelas::all(); @endphp
                                            @foreach ($allKelas as $kelas)
                                                <option value="{{ $kelas->kelas }}"
                                                    {{ request('kelas') == $kelas->kelas ? 'selected' : '' }}>
                                                    {{ $kelas->kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="filter-item">
                                        <label for="mapel">Mata Pelajaran</label>
                                        <select name="mapel" id="filter-mapel" class="form-control">
                                            <option value="">Semua Mapel</option>
                                            @foreach ($nilais->unique('kode_mapel')->pluck('mapel') as $mapel)
                                                @if ($mapel)
                                                    <option value="{{ $mapel->nama_mapel }}"
                                                        {{ request('mapel') == $mapel->nama_mapel ? 'selected' : '' }}>
                                                        {{ $mapel->nama_mapel }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="filter-item d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary">Terapkan Filter Untuk Export PDF</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="table-container mt-3">
                            <table id="tabel-nilai" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Santri</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Nilai Harian</th>
                                        <th>Nilai UTS</th>
                                        <th>Nilai UAS</th>
                                        <th>Rata-Rata</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nilais as $nilai)
                                        <tr>
                                            <td data-label="No">{{ $loop->iteration }}</td>
                                            <td data-label="Santri">{{ $nilai->santri->nama_santri ?? '-' }}</td>
                                            <td data-label="Kelas">{{ $nilai->kelas->kelas ?? '-' }}</td>
                                            <td data-label="Mata Pelajaran">{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                                            @php
                                                $nilaiHarian = $nilai->nilai_harian;
                                                $nilaiUts = $nilai->nilai_uts;
                                                $nilaiUas = $nilai->nilai_uas;
                                                $rataRata = $nilai->rata_rata;
                                                $cls = function ($v) {
                                                    if ($v >= 90) {
                                                        return 'grade-excellent';
                                                    }
                                                    if ($v >= 80) {
                                                        return 'grade-good';
                                                    }
                                                    if ($v >= 70) {
                                                        return 'grade-average';
                                                    }
                                                    if ($v > 0) {
                                                        return 'grade-poor';
                                                    }
                                                    return 'grade-none';
                                                };
                                            @endphp
                                            <td data-label="Nilai Harian"><span
                                                    class="grade-display {{ $cls($nilaiHarian) }}">{{ $nilaiHarian ?? '-' }}</span>
                                            </td>
                                            <td data-label="Nilai UTS"><span
                                                    class="grade-display {{ $cls($nilaiUts) }}">{{ $nilaiUts ?? '-' }}</span>
                                            </td>
                                            <td data-label="Nilai UAS"><span
                                                    class="grade-display {{ $cls($nilaiUas) }}">{{ $nilaiUas ?? '-' }}</span>
                                            </td>
                                            <td data-label="Rata-Rata"><span
                                                    class="grade-display {{ $cls($rataRata) }}">{{ $rataRata ? number_format($rataRata, 2) : '-' }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- TAB ABSENSI --}}
                <div class="tab-pane fade" id="absensi" role="tabpanel">
                    <div class="mt-3">
                        <div class="export-header">
                            <a href="{{ route('laporan.export.absensi', [
                                'bulan' => request('bulan'),
                                'tahun' => request('tahun'),
                                'start_date' => request('start_date'),
                                'end_date' => request('end_date'),
                                'kelas' => request('kode_kelas'),
                                'status' => request('status'),
                            ]) }}"
                                class="btn btn-danger" target="_blank">
                                Export Absensi PDF
                            </a>

                        </div>

                        <div class="filter-section">
                            <div class="filter-container">
                                <div class="filter-item">
                                    <label>Bulan</label>
                                    <select id="filter-bulan" class="form-control">
                                        <option value="">Semua Bulan</option>
                                        @php
                                            for ($i = 1; $i <= 12; $i++) {
                                                $selected = request('bulan') == $i ? 'selected' : '';
                                                echo "<option value=\"$i\" $selected>" .
                                                    \Carbon\Carbon::create()->month($i)->translatedFormat('F') .
                                                    '</option>';
                                            }
                                        @endphp
                                    </select>
                                </div>
                                <div class="filter-item">
                                    <label>Tahun</label>
                                    <select id="filter-tahun" class="form-control">
                                        @php
                                            $tahunAwal = 2022;
                                            $tahunAkhir = date('Y');
                                        @endphp
                                        @for ($thn = $tahunAkhir; $thn >= $tahunAwal; $thn--)
                                            <option value="{{ $thn }}"
                                                {{ request('tahun', date('Y')) == $thn ? 'selected' : '' }}>
                                                {{ $thn }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="filter-item">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" id="filter-tanggal-mulai" class="form-control"
                                        value="{{ request('start_date') }}">
                                </div>
                                <div class="filter-item">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" id="filter-tanggal-selesai" class="form-control"
                                        value="{{ request('end_date') }}">
                                </div>
                                <div class="filter-item">
                                    <label>Kelas</label>
                                    <select id="filter-kelas-absensi" class="form-control">
                                        <option value="">Semua Kelas</option>
                                        @php $allKelas = \App\Models\Kelas::all(); @endphp
                                        @foreach ($allKelas as $kelas)
                                            <option value="{{ $kelas->kelas }}"
                                                {{ request('kode_kelas') == $kelas->kelas ? 'selected' : '' }}>
                                                {{ $kelas->kelas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-item">
                                    <label>Status</label>
                                    <select id="filter-status" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir
                                        </option>
                                        <option value="Tidak Hadir"
                                            {{ request('status') == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table id="tabel-absensi" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Santri</th>
                                        <th>Kelas</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($absensi as $absen)
                                        @php
                                            $santri = $santris->where('id', $absen->id_santri)->first();
                                            $kelas = $santri->kelas ?? null;
                                        @endphp
                                        <tr>
                                            <td data-label="No">
                                                {{ ($absensi->currentPage() - 1) * $absensi->perPage() + $loop->iteration }}
                                            </td>
                                            <td data-label="Santri">{{ $santri->nama_santri ?? '-' }}</td>
                                            <td data-label="Kelas">{{ $kelas->kelas ?? '-' }}</td>
                                            <td data-label="Tanggal">
                                                {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}
                                            </td>
                                            <td data-label="Status">
                                                @if ($absen->keterangan == 'Hadir')
                                                    <span class="status-display present"><i
                                                            class="fas fa-check-circle"></i> Hadir</span>
                                                @elseif($absen->keterangan == 'Tidak Hadir')
                                                    <span class="status-display absent"><i
                                                            class="fas fa-times-circle"></i> Tidak Hadir</span>
                                                @else
                                                    <span class="status-display not-set"><i
                                                            class="fas fa-question-circle"></i> Belum Dicatat</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $absensi->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                </div>

                {{-- TAB STATISTIK --}}
                <div class="tab-pane fade" id="statistik" role="tabpanel">

                    {{-- ==== FILTER PER-BULAN DI TAB STATISTIK (PARAM BARU: stat_*) ==== --}}
                    <div class="filter-section">
                        <div class="filter-container">
                            <div class="filter-item">
                                <label>Bulan</label>
                                <select id="stat-bulan" class="form-control">
                                    <option value="">Bulan ini</option>
                                    @php
                                        for ($i = 1; $i <= 12; $i++) {
                                            $selected = request('stat_bulan') == $i ? 'selected' : '';
                                            echo "<option value=\"$i\" $selected>" .
                                                \Carbon\Carbon::create()->month($i)->translatedFormat('F') .
                                                '</option>';
                                        }
                                    @endphp
                                </select>
                            </div>
                            <div class="filter-item">
                                <label>Tahun</label>
                                <select id="stat-tahun" class="form-control">
                                    @php
                                        $tahunAwal = 2022;
                                        $tahunAkhir = date('Y');
                                    @endphp
                                    @for ($thn = $tahunAkhir; $thn >= $tahunAwal; $thn--)
                                        <option value="{{ $thn }}"
                                            {{ request('stat_tahun', date('Y')) == $thn ? 'selected' : '' }}>
                                            {{ $thn }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="filter-item">
                                <label>Kelas</label>
                                <select id="stat-kelas" class="form-control">
                                    <option value="">Semua Kelas</option>
                                    @php $allKelas = \App\Models\Kelas::all(); @endphp
                                    @foreach ($allKelas as $kelas)
                                        <option value="{{ $kelas->kelas }}"
                                            {{ request('stat_kelas') == $kelas->kelas ? 'selected' : '' }}>
                                            {{ $kelas->kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="filter-item" style="min-width:140px;">
                                <button id="stat-apply" class="btn btn-primary btn-block">
                                    Terapkan
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- ==== /FILTER PER-BULAN DI TAB STATISTIK ==== --}}

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="stat-card bg-info text-white">
                                <h3>Total Santri</h3>
                                <div class="stat-value">{{ $totalSantri }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card bg-success text-white">
                                <h3>Total Hadir</h3>
                                <div class="stat-value">{{ $totalHadir }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card bg-danger text-white">
                                <h3>Total Tidak Hadir</h3>
                                <div class="stat-value">{{ $totalTidakHadir }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- ====== DUA KOLOM: (Kiri) Statistik Kehadiran Bulan  |  (Kanan) Statistik Gender ====== --}}
                    <div class="row">
                        {{-- KIRI: Statistik Kehadiran Bulan --}}
                        <div class="col-md-6 equal-col">
                            <div class="statistic-modern-container equal-card">
                                <div class="stat-card-header">Statistik Kehadiran Bulan {{ $labelBulanStat }}</div>
                                <div class="stat-chart-card">
                                    <canvas id="pieStatKehadiranLaporan" width="220" height="220"></canvas>
                                </div>
                                <div class="stat-info-card">
                                    <div class="stat-info-row">
                                        <span class="stat-label"><i class="fas fa-check-circle"></i> Hadir</span>
                                        <span class="stat-value badge-hadir"
                                            id="infoHadirLaporan">{{ $totalHadirBulan }}</span>
                                    </div>
                                    <div class="stat-info-row">
                                        <span class="stat-label"><i class="fas fa-times-circle"></i> Tidak Hadir</span>
                                        <span class="stat-value badge-tdkhadir"
                                            id="infoTidakHadirLaporan">{{ $totalTidakHadirBulan }}</span>
                                    </div>
                                    <div class="stat-info-row">
                                        <span class="stat-label"><i class="fas fa-list"></i> Total Data Absensi</span>
                                        <span class="stat-value badge-total"
                                            id="infoTotalAbsenLaporan">{{ $totalAbsenBulan }}</span>
                                    </div>
                                </div>
                                <div class="statistic-explanation">
                                    Statistik dihitung berdasarkan <b>stat_bulan/stat_tahun</b> (atau bulan ini) dan bisa
                                    difilter per kelas.
                                </div>
                            </div>
                        </div>

                        {{-- KANAN: Statistik Santri Berdasarkan Jenis Kelamin --}}
                        <div class="col-md-6 equal-col">
                            <div class="equal-card">
                                <h3
                                    style="text-align:center; font-weight:700; color:#292968; margin:12px 0 8px; letter-spacing:1px;">
                                    Statistik Santri Berdasarkan Jenis Kelamin
                                </h3>
                                <div class="dashboard-stat-row" style="gap:20px; justify-content:center;">
                                    <div class="piechart-box">
                                        <canvas id="genderPieChart" style="max-width:320px;max-height:320px;"></canvas>
                                    </div>
                                    <div class="gender-table-box">
                                        <div class="gender-table-title">Data Jumlah Santri</div>
                                        <table class="table-gender">
                                            <thead>
                                                <tr>
                                                    <th>Jenis Kelamin</th>
                                                    <th>Jumlah</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($genderLabels as $i => $lbl)
                                                    <tr>
                                                        <td>{{ $lbl }}</td>
                                                        <td>
                                                            <span
                                                                class="{{ $lbl === 'Laki-laki' ? 'gender-highlight' : ($lbl === 'Perempuan' ? 'gender-highlight2' : '') }}">
                                                                {{ $genderData[$i] }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td>Total</td>
                                                    <td class="gender-total">{{ $totalSantri }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="gender-desc">
                                    Data di atas menggambarkan persebaran <span class="gender-highlight">Laki-laki</span>
                                    dan
                                    <span class="gender-highlight2">Perempuan</span>. Total santri saat ini adalah
                                    <span class="gender-total">{{ $totalSantri }}</span> siswa.
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- ====== /DUA KOLOM ====== --}}

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Distribusi Nilai Rata-Rata</h3>
                                </div>
                                <div class="card-body"><canvas id="nilaiChart" height="250"></canvas></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Persentase Kehadiran</h3>
                                </div>
                                <div class="card-body"><canvas id="absensiChart" height="250"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>{{-- /tab statistik --}}
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ url('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ url('plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ url('plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ url('plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ url('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ url('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script>
        $(function() {
            // DataTable Nilai
            $("#tabel-nilai").DataTable({
                responsive: true,
                lengthChange: false,
                autoWidth: false,
                paging: false,
                info: false,
                buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#tabel-nilai_wrapper .col-md-6:eq(0)');

            var tableNilai = $('#tabel-nilai').DataTable();
            $('#filter-kelas-nilai').on('change', function() {
                var v = this.value;
                tableNilai.column(2).search(v ? '^' + v + '$' : '', true, false).draw();
            });
            $('#filter-mapel').on('change', function() {
                var v = this.value;
                tableNilai.column(3).search(v ? '^' + v + '$' : '', true, false).draw();
            });

            // DataTable Absensi
            var tableAbsensi = $('#tabel-absensi').DataTable({
                responsive: true,
                autoWidth: false,
                paging: false,
                searching: true,
                info: false,
                ordering: false,
                stripeClasses: [] // nonaktif zebra
            });

            // Helper: build query string & navigate
            function goWithParams(anchor) {
                var p = {};
                // ==== Filter ABSENSI (tetap pakai bulan/tahun) ====
                if ($('#filter-bulan').val()) p['bulan'] = $('#filter-bulan').val();
                if ($('#filter-tahun').val()) p['tahun'] = $('#filter-tahun').val();
                if ($('#filter-tanggal-mulai').val()) p['start_date'] = $('#filter-tanggal-mulai').val();
                if ($('#filter-tanggal-selesai').val()) p['end_date'] = $('#filter-tanggal-selesai').val();
                if ($('#filter-kelas-absensi').val()) p['kode_kelas'] = $('#filter-kelas-absensi').val();
                if ($('#filter-status').val()) p['status'] = $('#filter-status').val();

                // ==== Filter STATISTIK (PARAM BARU: stat_*) ====
                if ($('#stat-bulan').length && $('#stat-bulan').val()) p['stat_bulan'] = $('#stat-bulan').val();
                if ($('#stat-tahun').length && $('#stat-tahun').val()) p['stat_tahun'] = $('#stat-tahun').val();
                if ($('#stat-kelas').length && $('#stat-kelas').val()) p['stat_kelas'] = $('#stat-kelas').val();

                var qs = Object.keys(p).map(k => k + '=' + encodeURIComponent(p[k])).join('&');
                var url = window.location.pathname + (qs ? '?' + qs : '');
                window.location.href = url + (anchor || '');
            }

            function updateTanggalByBulanTahun() {
                let b = $('#filter-bulan').val(),
                    t = $('#filter-tahun').val();
                if (b && t) {
                    let start = new Date(t, b - 1, 1);
                    let end = new Date(t, b, 0);
                    $('#filter-tanggal-mulai').val(start.toISOString().slice(0, 10));
                    $('#filter-tanggal-selesai').val(end.toISOString().slice(0, 10));
                }
            }

            // Apply Absensi: ubah bulan/tahun langsung apply
            $('#filter-bulan, #filter-tahun').on('change', function() {
                updateTanggalByBulanTahun();
                goWithParams('#absensi');
            });
            if ($('#filter-bulan').val()) updateTanggalByBulanTahun();

            // Apply filter Absensi lainnya
            $('#filter-tanggal-mulai, #filter-tanggal-selesai, #filter-kelas-absensi, #filter-status').on('change',
                function() {
                    goWithParams('#absensi');
                });

            // Apply filter STATISTIK
            $('#stat-apply').on('click', function(e) {
                e.preventDefault();
                goWithParams('#statistik');
            });
            // (opsional) auto-apply saat berubah
            $('#stat-bulan, #stat-tahun, #stat-kelas').on('change', function() {
                goWithParams('#statistik');
            });

            // ===== Chart.js =====
            const pieStatDataLaporan = [{{ $totalHadirBulan }}, {{ $totalTidakHadirBulan }}];
            const ctxPieLaporan = document.getElementById('pieStatKehadiranLaporan').getContext('2d');
            window.pieStatKehadiranLaporan = new Chart(ctxPieLaporan, {
                type: 'pie',
                data: {
                    labels: ['Hadir', 'Tidak Hadir'],
                    datasets: [{
                        data: pieStatDataLaporan,
                        backgroundColor: ['#34b233', '#ea2d2d'],
                        borderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 15,
                                    weight: 'bold'
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(c) {
                                    let t = c.dataset.data.reduce((a, b) => a + b, 0),
                                        v = c.parsed,
                                        p = t ? Math.round(v / t * 100) : 0;
                                    return c.label + ': ' + v + ' (' + p + '%)';
                                }
                            }
                        }
                    }
                }
            });

            var ctxNilai = document.getElementById('nilaiChart').getContext('2d');
            window.nilaiChart = new Chart(ctxNilai, {
                type: 'bar',
                data: {
                    labels: ['90-100', '80-89', '70-79', '60-69', '0-59'],
                    datasets: [{
                        label: 'Jumlah Santri',
                        data: [
                            {{ $nilais->filter(fn($n) => $n->rata_rata >= 90)->count() }},
                            {{ $nilais->filter(fn($n) => $n->rata_rata >= 80 && $n->rata_rata < 90)->count() }},
                            {{ $nilais->filter(fn($n) => $n->rata_rata >= 70 && $n->rata_rata < 80)->count() }},
                            {{ $nilais->filter(fn($n) => $n->rata_rata >= 60 && $n->rata_rata < 70)->count() }},
                            {{ $nilais->filter(fn($n) => $n->rata_rata < 60)->count() }}
                        ],
                        backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#fd7e14', '#dc3545'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Santri'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Rentang Nilai'
                            }
                        }
                    }
                }
            });

            var ctxAbsensi = document.getElementById('absensiChart').getContext('2d');
            window.absensiChart = new Chart(ctxAbsensi, {
                type: 'pie',
                data: {
                    labels: ['Hadir', 'Tidak Hadir'],
                    datasets: [{
                        data: [{{ $totalHadir }}, {{ $totalTidakHadir }}],
                        backgroundColor: ['#28a745', '#dc3545']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(c) {
                                    var t = c.dataset.data.reduce((a, b) => a + b, 0);
                                    var v = c.raw || 0;
                                    var p = Math.round(v / t * 100);
                                    return `${c.label}: ${v} (${p}%)`;
                                }
                            }
                        }
                    }
                }
            });

            let genderChartInitialized = false,
                genderChartInstance = null;
            const genderLabels = @json($genderLabels),
                genderData = @json($genderData);
            const pieColors = ['#36A2EB', '#F45B69', '#FFCE56', '#00b894', '#e17055', '#a29bfe', '#00bcd4',
                '#6c5ce7'
            ];

            function initGenderChartOnce() {
                if (genderChartInitialized) return;
                const cvs = document.getElementById('genderPieChart');
                if (!cvs) return;
                genderChartInstance = new Chart(cvs.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: genderLabels,
                        datasets: [{
                            data: genderData,
                            backgroundColor: pieColors,
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(c) {
                                        let t = c.dataset.data.reduce((a, b) => a + b, 0),
                                            v = c.parsed,
                                            p = t ? Math.round(v / t * 100) : 0;
                                        return c.label + ': ' + v + ' (' + p + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
                genderChartInitialized = true;
            }

            // Perbaiki resize saat pindah tab
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('href');
                if (window.nilaiChart?.resize) window.nilaiChart.resize(0);
                if (window.absensiChart?.resize) window.absensiChart.resize(0);
                if (window.pieStatKehadiranLaporan?.resize) window.pieStatKehadiranLaporan.resize(0);
                if (target === '#statistik') initGenderChartOnce();
            });
            if (window.location.hash === '#statistik') {
                $('#statistik-tab').tab('show');
                setTimeout(initGenderChartOnce, 50);
            }
        });
    </script>
@endsection
