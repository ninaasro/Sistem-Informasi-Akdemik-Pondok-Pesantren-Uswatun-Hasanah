@extends('template.master')

@section('css')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

    <style>
        .button-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .santri-list {
            max-height: 150px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 8px;
            background-color: #f8f9fa;
        }

        .santri-item {
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            border-radius: 3px;
            padding: 4px 8px;
            margin: 2px 0;
            font-size: 14px;
        }

        .no-santri {
            color: #6c757d;
            font-style: italic;
            font-size: 12px;
        }
    </style>
@endsection

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-primary">
            {{ session()->get('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Wali Santri</h3>
        </div>
        <div class="card-body">
            @if(Auth::user()->role === 'admin')
                <div class="button-container">
                    <a href="{{ route('wali.create') }}">
                        <button type="button" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Wali</button>
                    </a>
                </div>
            @endif
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama Wali</th>
                        <th>Alamat</th>
                        <th>No.HP</th>
                        <th>Status Aktif</th>
                        <th>Nama Santri</th>
                        <th>Jumlah Santri</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($walis as $wali)
                        <tr>
                            <td>{{ $wali->nama_wali }}</td>
                            <td>{{ $wali->alamat }}</td>
                            <td>{{ $wali->no_hp }}</td>
                            <td>
                                <span class="badge badge-{{ $wali->status_aktif == 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($wali->status_aktif) }}
                                </span>
                            </td>
                            <td>
                                @if($wali->santris && $wali->santris->count() > 0)
                                    <div class="santri-list">
                                        @foreach($wali->santris as $santri)
                                            <div class="santri-item">
                                                <strong>{{ $santri->nama_santri }}</strong><br>
                                                <small>
                                                    NIS: {{ $santri->nis }} | 
                                                    Kelas: {{ $santri->kelas->kelas ?? 'Tidak ada' }} 
                                                </small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="no-santri">Belum ada santri</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $wali->santris ? $wali->santris->count() : 0 }} santri
                                </span>
                            </td>
                            <td>
                                <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus? Semua santri yang diasuh akan kehilangan wali.');"
                                      action="{{ route('wali.destroy', $wali->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                                &nbsp;
                                <a href="{{ route('wali.edit', $wali->id) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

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
    <script src="{{ url('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

    <script>
        $(function () {
            $("#example1").DataTable({
                responsive: true,
                lengthChange: false,
                autoWidth: false,
                buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"],
                columnDefs: [
                    { orderable: false, targets: [4, 6] }, // Disable sorting for santri list and action columns
                    { width: "15%", targets: 0 }, // Nama Wali
                    { width: "20%", targets: 1 }, // Alamat
                    { width: "10%", targets: 2 }, // No HP
                    { width: "8%", targets: 3 },  // Status
                    { width: "25%", targets: 4 }, // Santri
                    { width: "10%", targets: 5 }, // Jumlah
                    { width: "12%", targets: 6 }  // Aksi
                ],
                order: [[0, 'asc']] // Default sort by nama wali
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });
    </script>
@endsection