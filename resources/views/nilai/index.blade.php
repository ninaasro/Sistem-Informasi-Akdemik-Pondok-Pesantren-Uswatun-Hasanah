@extends('template.master')

@section('css')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

    <style>
        .button-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-container {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background-color: #f8f9fa;
        }

        .filter-container .form-inline .form-group {
            margin-right: 15px;
        }

        /* Grade display styling */
        .grade-display {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 500;
            font-size: 0.875rem;
            min-width: 50px;
            text-align: center;
        }

        .grade-excellent {
            background-color: #28a745;
            color: white;
        }

        .grade-good {
            background-color: #17a2b8;
            color: white;
        }

        .grade-average {
            background-color: #ffc107;
            color: #212529;
        }

        .grade-poor {
            background-color: #dc3545;
            color: white;
        }

        .grade-none {
            background-color: #6c757d;
            color: white;
        }

        /* Predicate display styling */
        .predicate-display {
            display: inline-block;
            padding: 0.35rem 0.8rem;
            border-radius: 15px;
            font-weight: bold;
            font-size: 0.85rem;
            min-width: 40px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .predicate-a {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
        }

        .predicate-b {
            background: linear-gradient(135deg, #17a2b8, #20c997);
            color: white;
            box-shadow: 0 2px 4px rgba(23, 162, 184, 0.3);
        }

        .predicate-c {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: #212529;
            box-shadow: 0 2px 4px rgba(255, 193, 7, 0.3);
        }

        .predicate-d {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            color: white;
            box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
        }

        .predicate-none {
            background: linear-gradient(135deg, #6c757d, #868e96);
            color: white;
            box-shadow: 0 2px 4px rgba(108, 117, 125, 0.3);
        }

        /* Tab styling */
        .nav-tabs .nav-link {
            color: #495057;
            padding: 0.75rem 1.5rem;
        }

        .nav-tabs .nav-link.active {
            color: #007bff;
            border-color: #007bff #007bff #fff;
        }

        .tab-content {
            padding: 20px 0;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }

        /* Predicate legend */
        .predicate-legend {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .predicate-legend h6 {
            margin-bottom: 12px;
            color: #495057;
            font-weight: 600;
        }

        .predicate-items {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .predicate-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .predicate-sample {
            width: 35px;
            height: 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .filter-container .form-inline {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-container .form-group {
                margin-bottom: 10px;
                margin-right: 0;
            }

            .predicate-items {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
@endsection

@section('content')
    @if (session()->has('success') && Auth::user()->role !== 'wali_santri')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session()->get('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                @if (Auth::user()->role === 'wali_santri')
                    Laporan Nilai Santri
                @else
                    Daftar Nilai Santri
                @endif
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            @if (Auth::user()->role !== 'wali_santri')
                <div class="button-container">
                    <a href="{{ route('nilai.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Nilai
                    </a>
                </div>
            @endif

            <!-- Predicate Legend -->
            <div class="predicate-legend">
                <h6><i class="fas fa-info-circle"></i> Keterangan Predikat Nilai</h6>
                <div class="predicate-items">
                    <div class="predicate-item">
                        <span class="predicate-sample predicate-a">A</span>
                        <span>Sangat Baik (86-100)</span>
                    </div>
                    <div class="predicate-item">
                        <span class="predicate-sample predicate-b">B</span>
                        <span>Baik (71-85)</span>
                    </div>
                    <div class="predicate-item">
                        <span class="predicate-sample predicate-c">C</span>
                        <span>Cukup (56-70)</span>
                    </div>
                    <div class="predicate-item">
                        <span class="predicate-sample predicate-d">D</span>
                        <span>Kurang (≤55)</span>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-container">
                <h6 class="mb-3">Filter Data</h6>
                <form method="GET" action="{{ route('nilai.index') }}" class="form-inline" id="filterForm">
                    <div class="form-group">
                        <label for="kelas_id" class="mr-2">Kelas:</label>
                        <select name="kelas_id" id="kelas_id" class="form-control">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kode_mapel" class="mr-2">Mata Pelajaran:</label>
                        <select name="kode_mapel" id="kode_mapel" class="form-control">
                            <option value="">Semua Mapel</option>
                            @foreach ($mapels as $m)
                                <option value="{{ $m->kode_mapel }}"
                                    {{ request('kode_mapel') == $m->kode_mapel ? 'selected' : '' }}>
                                    {{ $m->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="santri_id" class="mr-2">Santri:</label>
                        <select name="santri_id" id="santri_id" class="form-control">
                            <option value="">Semua Santri</option>
                            @foreach ($siswa as $anak)
                                <option value="{{ $anak->id }}"
                                    {{ request('santri_id') == $anak->id ? 'selected' : '' }}>
                                    {{ $anak->nama_santri }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab ?? 'semester-1' }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </form>
            </div>

            <!-- Tab Navigation untuk Semester -->
            <ul class="nav nav-tabs" id="semesterTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ ($activeTab ?? 'semester-1') === 'semester-1' ? 'active' : '' }}"
                        id="semester-1-tab" data-toggle="tab" href="#semester-1" role="tab">
                        Semester 1
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ ($activeTab ?? 'semester-1') === 'semester-2' ? 'active' : '' }}"
                        id="semester-2-tab" data-toggle="tab" href="#semester-2" role="tab">
                        Semester 2
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="semesterTabContent">
                <!-- Semester 1 Tab -->
                <div class="tab-pane fade {{ ($activeTab ?? 'semester-1') === 'semester-1' ? 'show active' : '' }}"
                    id="semester-1" role="tabpanel">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Data Nilai Semester 1</h6>
                        <span class="badge badge-info">
                            Total: {{ $nilaisSemester1->count() }} data
                        </span>
                    </div>

                    @if ($nilaisSemester1->count() > 0)
                        <div class="table-responsive">
                            <table id="semester1-table" class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="4%">No</th>
                                        <th width="18%">Santri</th>
                                        <th width="18%">Mata Pelajaran</th>
                                        <th width="8%">Kelas</th>
                                        <th width="10%">Nilai Harian</th>
                                        <th width="10%">Nilai UTS</th>
                                        <th width="10%">Nilai UAS</th>
                                        <th width="10%">Rata-Rata</th>
                                        <th width="8%">Predikat</th>
                                        @if (Auth::user()->role !== 'wali_santri')
                                            <th width="14%">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nilaisSemester1 as $nilai)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $nilai->santri->nama_santri ?? '-' }}</td>
                                            <td>{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                                            <td>
                                                <span class="badge badge-secondary">
                                                    {{ $nilai->kelas->kelas ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiHarian = $nilai->nilai_harian;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiHarian >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiHarian >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiHarian >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiHarian > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiHarian ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiUts = $nilai->nilai_uts;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiUts >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiUts >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiUts >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiUts > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiUts ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiUas = $nilai->nilai_uas;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiUas >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiUas >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiUas >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiUas > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiUas ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $rataRata = $nilai->rata_rata;
                                                    $gradeClass = 'grade-none';
                                                    if ($rataRata >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($rataRata >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($rataRata >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($rataRata > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $rataRata ? number_format($rataRata, 2) : '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $predicate = '-';
                                                    $predicateClass = 'predicate-none';

                                                    if ($rataRata) {
                                                        if ($rataRata >= 86) {
                                                            $predicate = 'A';
                                                            $predicateClass = 'predicate-a';
                                                        } elseif ($rataRata >= 71) {
                                                            $predicate = 'B';
                                                            $predicateClass = 'predicate-b';
                                                        } elseif ($rataRata >= 56) {
                                                            $predicate = 'C';
                                                            $predicateClass = 'predicate-c';
                                                        } else {
                                                            $predicate = 'D';
                                                            $predicateClass = 'predicate-d';
                                                        }
                                                    }
                                                @endphp
                                                <span class="predicate-display {{ $predicateClass }}">
                                                    {{ $predicate }}
                                                </span>
                                            </td>
                                            @if (Auth::user()->role !== 'wali_santri')
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('nilai.edit', $nilai->id) }}"
                                                            class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('nilai.destroy', $nilai->id) }}"
                                                            method="POST" style="display:inline;"
                                                            onsubmit="return confirm('Yakin mau hapus data ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger"
                                                                title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h6>Tidak ada data nilai</h6>
                            <p class="text-muted">Belum ada data nilai untuk Semester 1</p>
                        </div>
                    @endif
                </div>

                <!-- Semester 2 Tab -->
                <div class="tab-pane fade {{ ($activeTab ?? 'semester-1') === 'semester-2' ? 'show active' : '' }}"
                    id="semester-2" role="tabpanel">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">Data Nilai Semester 2</h6>
                        <span class="badge badge-success">
                            Total: {{ $nilaisSemester2->count() }} data
                        </span>
                    </div>

                    @if ($nilaisSemester2->count() > 0)
                        <div class="table-responsive">
                            <table id="semester2-table" class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="4%">No</th>
                                        <th width="18%">Santri</th>
                                        <th width="18%">Mata Pelajaran</th>
                                        <th width="8%">Kelas</th>
                                        <th width="10%">Nilai Harian</th>
                                        <th width="10%">Nilai UTS</th>
                                        <th width="10%">Nilai UAS</th>
                                        <th width="10%">Rata-Rata</th>
                                        <th width="8%">Predikat</th>
                                        @if (Auth::user()->role !== 'wali_santri')
                                            <th width="14%">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nilaisSemester2 as $nilai)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $nilai->santri->nama_santri ?? '-' }}</td>
                                            <td>{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                                            <td>
                                                <span class="badge badge-secondary">
                                                    {{ $nilai->kelas->kelas ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiHarian = $nilai->nilai_harian;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiHarian >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiHarian >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiHarian >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiHarian > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiHarian ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiUts = $nilai->nilai_uts;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiUts >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiUts >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiUts >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiUts > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiUts ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $nilaiUas = $nilai->nilai_uas;
                                                    $gradeClass = 'grade-none';
                                                    if ($nilaiUas >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($nilaiUas >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($nilaiUas >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($nilaiUas > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $nilaiUas ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $rataRata = $nilai->rata_rata;
                                                    $gradeClass = 'grade-none';
                                                    if ($rataRata >= 90) {
                                                        $gradeClass = 'grade-excellent';
                                                    } elseif ($rataRata >= 80) {
                                                        $gradeClass = 'grade-good';
                                                    } elseif ($rataRata >= 70) {
                                                        $gradeClass = 'grade-average';
                                                    } elseif ($rataRata > 0) {
                                                        $gradeClass = 'grade-poor';
                                                    }
                                                @endphp
                                                <span class="grade-display {{ $gradeClass }}">
                                                    {{ $rataRata ? number_format($rataRata, 2) : '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $predicate = '-';
                                                    $predicateClass = 'predicate-none';

                                                    if ($rataRata) {
                                                        if ($rataRata >= 86) {
                                                            $predicate = 'A';
                                                            $predicateClass = 'predicate-a';
                                                        } elseif ($rataRata >= 71) {
                                                            $predicate = 'B';
                                                            $predicateClass = 'predicate-b';
                                                        } elseif ($rataRata >= 56) {
                                                            $predicate = 'C';
                                                            $predicateClass = 'predicate-c';
                                                        } else {
                                                            $predicate = 'D';
                                                            $predicateClass = 'predicate-d';
                                                        }
                                                    }
                                                @endphp
                                                <span class="predicate-display {{ $predicateClass }}">
                                                    {{ $predicate }}
                                                </span>
                                            </td>
                                            @if (Auth::user()->role !== 'wali_santri')
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="{{ route('nilai.edit', $nilai->id) }}"
                                                            class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('nilai.destroy', $nilai->id) }}"
                                                            method="POST" style="display:inline;"
                                                            onsubmit="return confirm('Yakin mau hapus data ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger"
                                                                title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h6>Tidak ada data nilai</h6>
                            <p class="text-muted">Belum ada data nilai untuk Semester 2</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- DataTables & Plugins -->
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
    <script src="{{ url('plugins/datatables-buttons/js/buttons.colvis.min.js') }}"></script>

    <script>
        $(function() {
            // Initialize DataTables for both semester tables
            function initializeDataTable(tableId) {
                @if (Auth::user()->role !== 'wali_santri')
                    $(tableId).DataTable({
                        responsive: true,
                        lengthChange: false,
                        autoWidth: false,
                        buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
                        language: {
                            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                        }
                    }).buttons().container().appendTo(tableId + '_wrapper .col-md-6:eq(0)');
                @else
                    $(tableId).DataTable({
                        responsive: true,
                        lengthChange: false,
                        autoWidth: false,
                        searching: true,
                        paging: true,
                        info: true,
                        language: {
                            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                        }
                    });
                @endif
            }

            // Initialize tables
            initializeDataTable('#semester1-table');
            initializeDataTable('#semester2-table');

            // Handle tab changes
            $('#semesterTab a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var target = $(e.target).attr("href");
                var tabName = target.replace('#', '');

                // Update hidden input for form submission
                $('#activeTabInput').val(tabName);

                // Update URL without page reload
                var url = new URL(window.location);
                url.searchParams.set('active_tab', tabName);
                window.history.pushState({}, '', url);

                // Redraw DataTables to handle responsive issues
                setTimeout(function() {
                    $.fn.dataTable.tables({
                        visible: true,
                        api: true
                    }).columns.adjust().responsive.recalc();
                }, 100);
            });

            // Handle filter form submission
            $('#kelas_id, #kode_mapel').on('change', function() {
                $('#filterForm').submit();
            });

            // Handle browser back/forward buttons
            window.addEventListener('popstate', function(event) {
                var urlParams = new URLSearchParams(window.location.search);
                var activeTab = urlParams.get('active_tab') || 'semester-1';
                $('#' + activeTab + '-tab').tab('show');
            });

            // Show success message with auto-hide
            @if (session('success'))
                setTimeout(function() {
                    $('.alert-success').fadeOut('slow');
                }, 5000);
            @endif
        });
    </script>
@endsection
