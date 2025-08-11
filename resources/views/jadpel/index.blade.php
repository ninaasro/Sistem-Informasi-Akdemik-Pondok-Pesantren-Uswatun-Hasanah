@extends('template.master')

@section('css')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="{{ url('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Bootstrap Modal -->
    <link rel="stylesheet" href="{{ url('plugins/bootstrap/css/bootstrap.min.css') }}">
    
    <style>
        .preview-frame {
            width: 100%;
            height: 600px;
            border: none;
        }
        .file-info-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .readonly-info {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
    </style>
@endsection

@section('content')
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Data Jadwal Pelajaran</h3>
        </div>
        <div class="card-body">

            {{-- Cek apakah user adalah wali santri --}}
            @if(auth()->user()->role == 'wali_santri')
               <div>
                
               </div>
            @else
                <!-- Form Upload Excel - Hanya untuk non-wali santri -->
                <form action="{{ route('jadpel.store') }}" method="POST" enctype="multipart/form-data" class="form-inline mb-4">
                    @csrf
                    <div class="form-group mr-2">
                        <input type="file" name="nama_file" class="form-control" accept="file" required>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-upload"></i> Upload File
                    </button>
                </form>
            @endif

            <!-- Tabel / Info -->
            @if (count($jadpels) > 0)
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadpels as $key => $jadpel)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $jadpel->original_name ?? $jadpel->nama_file }}</td>
                                <td>{{ $jadpel->created_at->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    {{-- Tombol Lihat Data - Semua role bisa akses --}}
                                    <button class="btn btn-info btn-sm" onclick="previewFile({{ $jadpel->id }}, '{{ $jadpel->original_name }}', '{{ $jadpel->file_path }}')">
                                        <i class="fa fa-eye"></i> Lihat Data
                                    </button>
                                    
                                    {{-- Tombol Download - Semua role bisa akses --}}
                                    <a href="{{ route('jadpel.download', $jadpel->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-download"></i> Download
                                    </a>

                                    {{-- Tombol Hapus - Hanya untuk non-wali santri --}}
                                    @if(auth()->user()->role != 'wali_santri')
                                        <form action="{{ route('jadpel.destroy', $jadpel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">Belum ada data Jadwal Pelajaran yang ditampilkan.</p>
            @endif

        </div>
    </div>

    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header file-info-header">
                    <div class="row w-100 align-items-center">
                        <div class="col-md-1">
                            <i id="file-icon" class="fas fa-file fa-2x"></i>
                        </div>
                        <div class="col-md-8">
                            <h5 class="modal-title mb-0" id="previewModalLabel">Preview File</h5>
                            <small id="file-info">File information</small>
                        </div>
                        <div class="col-md-3 text-right">
                            <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">
                                <i class="fas fa-times"></i> Tutup
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <div id="preview-content">
                        <!-- Content will be loaded here -->
                    </div>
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
    <script src="{{ url('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="{{ url('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        $(function () {
            // Konfigurasi DataTable berdasarkan role user
            let tableConfig = {
                responsive: true,
                lengthChange: false,
                autoWidth: false,
            };

            // Jika bukan wali santri, tampilkan tombol export
            @if(auth()->user()->role != 'wali_santri')
                tableConfig.buttons = ["copy", "csv", "excel", "pdf", "print", "colvis"];
            @endif

            let table = $("#example1").DataTable(tableConfig);

            // Append buttons jika ada
            @if(auth()->user()->role != 'wali_santri')
                table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            @endif
        });

        function previewFile(id, fileName, filePath) {
            // Set modal title
            $('#previewModalLabel').text('Preview: ' + fileName);
            
            // Get file extension
            const extension = fileName.split('.').pop().toLowerCase();
            // Full URL file, pastikan ini public dan bisa diakses Office Viewer
            const fileUrl = "{{ url('storage') }}/" + filePath;

            // Set file icon based on extension
            let iconClass = 'fas fa-file';
            if (['pdf'].includes(extension)) {
                iconClass = 'fas fa-file-pdf text-danger';
            } else if (['doc', 'docx'].includes(extension)) {
                iconClass = 'fas fa-file-word text-primary';
            } else if (['xls', 'xlsx'].includes(extension)) {
                iconClass = 'fas fa-file-excel text-success';
            } else if (['ppt', 'pptx'].includes(extension)) {
                iconClass = 'fas fa-file-powerpoint text-warning';
            }
            $('#file-icon').attr('class', iconClass + ' fa-2x');

            // Set file info
            $('#file-info').text(extension.toUpperCase() + ' File');

            // Generate preview content
            let previewContent = '';

            if (extension === 'pdf') {
                previewContent = `<iframe class="preview-frame" src="${fileUrl}"></iframe>`;
            } else if (['doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'csv'].includes(extension)) {
                const encodedFileUrl = encodeURIComponent(fileUrl);
                previewContent = `
                    <iframe 
                        class="preview-frame" 
                        src="https://docs.google.com/gview?url=${encodedFileUrl}&embedded=true"
                        frameborder="0"
                    ></iframe>
                `;
            } else {
                previewContent = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        File tidak dapat dipreview. Silakan download file untuk melihat isinya.
                        <br><br>
                        <a href="/jadpel/${id}/download" class="btn btn-primary">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </div>
                `;
            }

            // Load content and show modal
            $('#preview-content').html(previewContent);
            $('#previewModal').modal('show');
        }

    </script>
    
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection