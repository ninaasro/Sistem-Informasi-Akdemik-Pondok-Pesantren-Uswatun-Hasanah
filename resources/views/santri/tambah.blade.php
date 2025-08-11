@extends('template.master')

@section('content')
    <br>
    {{-- Tampilkan pesan sukses atau error --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Data Santri</h3>
            </div>
            <form action="{{ route('admin.santri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="nis">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                   id="nis" name="nis" value="{{ old('nis') }}"
                                   placeholder="Masukkan NIS">
                            @error('nis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="nama_santri">Nama Santri <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_santri') is-invalid @enderror"
                                   id="nama_santri" name="nama_santri" value="{{ old('nama_santri') }}"
                                   placeholder="Masukkan Nama Santri">
                            @error('nama_santri')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="jk">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-control @error('jk') is-invalid @enderror" id="jk" name="jk">
                                <option value="" disabled {{ old('jk') ? '' : 'selected' }}>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jk') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jk') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="tempat_lahir">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                   id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                                   placeholder="Masukkan Tempat Lahir">
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="alamat">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      id="alamat" name="alamat" rows="2"
                                      placeholder="Masukkan Alamat">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="no_hp">No HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                   id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                   placeholder="Masukkan Nomor HP">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="jenjang">Jenjang</label>
                            <select class="form-control" id="jenjang" name="jenjang">
                                <option value="" disabled selected>Pilih Jenjang</option>
                                <option value="MI" {{ old('jenjang') == 'MI' ? 'selected' : '' }}>MI</option>
                                <option value="MTs" {{ old('jenjang') == 'MTs' ? 'selected' : '' }}>MTs</option>
                                <option value="MA" {{ old('jenjang') == 'MA' ? 'selected' : '' }}>MA</option>
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="kelas_id">Kelas</label>
                            <select class="form-control" id="kelas_id" name="kelas_id">
                                <option value="" disabled selected>Pilih Kelas</option>
                                {{-- Options akan ditambahkan via JS --}}
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="status_aktif">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif" required>
                                <option value="" disabled {{ old('status_aktif') ? '' : 'selected' }}>Pilih Status</option>
                                <option value="Aktif" {{ old('status_aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" {{ old('status_aktif') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="Pindah" {{ old('status_aktif') == 'Pindah' ? 'selected' : '' }}>Pindah</option>
                                <option value="Lulus" {{ old('status_aktif') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                <option value="Tidak Lulus" {{ old('status_aktif') == 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                            </select>
                            @error('status_aktif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="foto">Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('foto') is-invalid @enderror"
                                           id="foto" name="foto" accept="image/*">
                                    <label class="custom-file-label" for="foto">Pilih Foto</label>
                                </div>
                            </div>
                            @error('foto')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Tambah
                    </button>
                    <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('plugins/summernote/summernote-bs4.min.css') }}">
@endsection

@section('js')
    <script src="{{ url('plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{ url('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script>
        $(function () {
            bsCustomFileInput.init();

            const kelasData = @json($kelas);

            $('#jenjang').change(function () {
                const selectedJenjang = $(this).val();
                const kelasSelect = $('#kelas_id');

                // Kosongkan dan reset select
                kelasSelect.html('<option value="" disabled selected>Pilih Kelas</option>');

                // Filter dan tambahkan kelas yang sesuai
                const filteredKelas = kelasData.filter(k => k.jenjang === selectedJenjang);
                filteredKelas.forEach(k => {
                    kelasSelect.append(`<option value="${k.id}">${k.kelas}</option>`);
                });

                // Jika ada old value, kembalikan pilihan sebelumnya
                @if(old('kelas_id'))
                    kelasSelect.val('{{ old('kelas_id') }}');
                @endif
            });

            // Trigger ketika ada old value untuk jenjang
            @if(old('jenjang'))
                $('#jenjang').trigger('change');
            @endif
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
