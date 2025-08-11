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
                <h3 class="card-title">Tambah Data Wali Santri</h3>
            </div>
            <form action="{{ route('wali.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="nama_wali">Nama Wali <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_wali') is-invalid @enderror" 
                                   id="nama_wali" name="nama_wali" value="{{ old('nama_wali') }}"
                                   placeholder="Masukkan Nama Wali">
                            @error('nama_wali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="alamat">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      id="alamat" name="alamat" rows="3" 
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

                        <div class="col-md-6 form-group">
                            <label for="status_aktif">Status Aktif <span class="text-danger">*</span></label>
                            <select class="form-control @error('status_aktif') is-invalid @enderror" id="status_aktif" name="status_aktif">
                                <option value="" disabled {{ old('status_aktif') ? '' : 'selected' }}>Pilih Status</option>
                                <option value="aktif" {{ old('status_aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="tidak aktif" {{ old('status_aktif') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            @error('status_aktif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="password">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" 
                                       placeholder="Masukkan Password">
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="kelas_id">Kelas</label>
                            <select class="form-control @error('kelas_id') is-invalid @enderror" id="kelas_id" name="kelas_id">
                                <option value="" disabled selected>Pilih Kelas</option>
                                @foreach ($kelas as $kls)
                                    <option value="{{ $kls->id }}" {{ old('kelas_id') == $kls->id ? 'selected' : '' }}>
                                        {{ $kls->kelas }} ({{ $kls->jenjang }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kelas_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="santri_id">Nama Santri</label>
                            <select class="form-control @error('santri_id') is-invalid @enderror" id="santri_id" name="santri_id">
                                <option value="" disabled selected>Pilih Kelas Terlebih Dahulu</option>
                            </select>
                            @error('santri_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        Tambah
                    </button>
                    <a href="{{ route('wali.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function() {
            // Data santri dari server
            const santrisData = @json($santris);
            
            // Filter santri berdasarkan kelas yang dipilih
            $('#kelas_id').change(function() {
                const kelasId = $(this).val();
                const santriSelect = $('#santri_id');
                
                // Reset dropdown santri
                santriSelect.html('<option value="" disabled selected>Pilih Santri</option>');
                santriSelect.prop('disabled', true);
                
                if (kelasId) {
                    // Filter santri berdasarkan kelas_id
                    const filteredSantris = santrisData.filter(function(santri) {
                        return santri.kelas_id == kelasId;
                    });
                    
                    if (filteredSantris.length > 0) {
                        $.each(filteredSantris, function(index, santri) {
                            const optionText = santri.nama_santri + ' (' + santri.nis + ')';
                            santriSelect.append('<option value="' + santri.id + '">' + optionText + '</option>');
                        });
                        santriSelect.prop('disabled', false);
                    } else {
                        santriSelect.html('<option value="" disabled selected>Tidak ada santri tersedia di kelas ini</option>');
                    }
                }
            });
            
            // Toggle password visibility
            $('#togglePassword').click(function() {
                const passwordField = $('#password');
                const toggleIcon = $('#toggleIcon');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    toggleIcon.text('Hide');
                } else {
                    passwordField.attr('type', 'password');
                    toggleIcon.text('Show');
                }
            });
            // Jika ada old value, trigger change untuk memuat santri
            @if(old('kelas_id'))
                $('#kelas_id').trigger('change');
                setTimeout(function() {
                    $('#santri_id').val('{{ old('santri_id') }}');
                }, 100);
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