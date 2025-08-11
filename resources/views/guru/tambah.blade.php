@extends('template.master')

@section('content')
    <br>
    <div class="col">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Data Guru</h3>
            </div>
            <form action="{{ route('guru.store') }}" method="POST">
    @csrf
    <div class="card-body">

        <div class="row">
            <div class="col-md-6 form-group">
                <label for="nip">NIP</label>
                <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukkan NIP" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="nama_guru">Nama Guru</label>
                <input type="text" class="form-control" id="nama_guru" name="nama_guru" placeholder="Masukkan Nama Guru" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 form-group">
                <label for="jk">Jenis Kelamin</label>
                <select class="form-control" id="jk" name="jk" required>
                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label for="no_hp">No HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan Nomor HP" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan Alamat" required></textarea>
            </div>
        </div>

        <!-- Checkbox untuk Kelas -->
        <div class="row">
            <div class="col-md-12 form-group">
                <label>Kelas yang diajar</label>
                <div class="checkbox-container" id="kelas-container">
                    <div class="select-buttons mb-2">
                        <button type="button" class="btn btn-sm btn-outline-primary me-2" id="select-all-kelas">Pilih Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-all-kelas">Hapus Semua</button>
                    </div>
                    @foreach($kelas as $k)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="kelas[]" value="{{ $k->id }}" id="kelas_{{ $k->id }}">
                            <label class="form-check-label" for="kelas_{{ $k->id }}">
                                {{ $k->kelas }} - {{ $k->jenjang }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted">Pilih satu atau lebih kelas</small>
            </div>
        </div>

        <!-- Checkbox untuk Mata Pelajaran -->
        <div class="row">
            <div class="col-md-12 form-group">
                <label>Mata Pelajaran yang diajar</label>
                <div class="checkbox-container" id="mapel-container">
                    <div class="select-buttons mb-2">
                        <button type="button" class="btn btn-sm btn-outline-primary me-2" id="select-all-mapel">Pilih Semua</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-all-mapel">Hapus Semua</button>
                    </div>
                    @foreach($mapels as $m)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="mapel[]" value="{{ $m->kode_mapel }}" id="mapel_{{ $m->kode_mapel }}">
                            <label class="form-check-label" for="mapel_{{ $m->kode_mapel }}">
                                {{ $m->nama_mapel }} ({{ $m->jenjang }})
                            </label>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted">Pilih satu atau lebih mata pelajaran</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
            </div>
            <div class="col-md-6 form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required minlength="6">
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <label for="status_aktif">Status Aktif</label>
                <select class="form-control" id="status_aktif" name="status_aktif" required>
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="tidak aktif">Tidak Aktif</option>
                </select>
            </div>
        </div>

    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Tambah</button>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

        </div>
    </div>
@endsection

@section('css')
    <style>
        .form-check {
            margin-bottom: 8px;
        }
        .form-check-input {
            margin-top: 4px;
        }
        .form-check-label {
            margin-left: 5px;
            cursor: pointer;
        }
        .checkbox-container {
            max-height: 250px;
            overflow-y: auto;
            border: 1px solid #ced4da;
            padding: 15px;
            border-radius: 4px;
            background-color: #fff;
        }
        .checkbox-container:focus-within {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .select-buttons {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .select-buttons .btn {
            font-size: 12px;
            padding: 4px 8px;
        }
        
        /* Styling untuk scrollbar */
        .checkbox-container::-webkit-scrollbar {
            width: 6px;
        }
        .checkbox-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        .checkbox-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        .checkbox-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#select-all-kelas').on('click', function() {
                $('input[name="kelas[]"]').prop('checked', true);
                $(this).removeClass('btn-outline-primary').addClass('btn-primary');
                $('#clear-all-kelas').removeClass('btn-secondary').addClass('btn-outline-secondary');
            });
            
            $('#clear-all-kelas').on('click', function() {
                $('input[name="kelas[]"]').prop('checked', false);
                $(this).removeClass('btn-outline-secondary').addClass('btn-secondary');
                $('#select-all-kelas').removeClass('btn-primary').addClass('btn-outline-primary');
            });
            
            // Select All / Clear All untuk Mata Pelajaran
            $('#select-all-mapel').on('click', function() {
                $('input[name="mapel[]"]').prop('checked', true);
                $(this).removeClass('btn-outline-primary').addClass('btn-primary');
                $('#clear-all-mapel').removeClass('btn-secondary').addClass('btn-outline-secondary');
            });
            
            $('#clear-all-mapel').on('click', function() {
                $('input[name="mapel[]"]').prop('checked', false);
                $(this).removeClass('btn-outline-secondary').addClass('btn-secondary');
                $('#select-all-mapel').removeClass('btn-primary').addClass('btn-outline-primary');
            });
            
            // Update button states when individual checkboxes are clicked
            $('input[name="kelas[]"]').on('change', function() {
                updateButtonState('kelas[]', 'select-all-kelas', 'clear-all-kelas');
            });
            
            $('input[name="mapel[]"]').on('change', function() {
                updateButtonState('mapel[]', 'select-all-mapel', 'clear-all-mapel');
            });
            
            function updateButtonState(checkboxName, selectAllId, clearAllId) {
                const checkboxes = $('input[name="' + checkboxName + '"]');
                const checkedCount = checkboxes.filter(':checked').length;
                const totalCount = checkboxes.length;
                
                if (checkedCount === 0) {
                    $('#' + selectAllId).removeClass('btn-primary').addClass('btn-outline-primary');
                    $('#' + clearAllId).removeClass('btn-secondary').addClass('btn-outline-secondary');
                } else if (checkedCount === totalCount) {
                    $('#' + selectAllId).removeClass('btn-outline-primary').addClass('btn-primary');
                    $('#' + clearAllId).removeClass('btn-outline-secondary').addClass('btn-secondary');
                } else {
                    $('#' + selectAllId).removeClass('btn-primary').addClass('btn-outline-primary');
                    $('#' + clearAllId).removeClass('btn-outline-secondary').addClass('btn-secondary');
                }
            }
        });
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