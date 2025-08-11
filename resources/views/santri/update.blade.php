@extends('template.master')
@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Ubah Data Santri</h3>
            </div>
            <form action="{{ route('santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>NIS</label>
                            <input type="text" name="nis" class="form-control" value="{{ $santri->nis }}" readonly>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Santri</label>
                            <input type="text" name="nama_santri" class="form-control"
                                value="{{ $santri->nama_santri }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jk" class="form-control">
                                <option value="Laki-laki" {{ $santri->jk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="Perempuan" {{ $santri->jk == 'Perempuan' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control"
                                value="{{ $santri->tempat_lahir }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ $santri->tanggal_lahir }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control">{{ $santri->alamat }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ $santri->no_hp }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="jenjang">Jenjang</label>
                            <select class="form-control" id="jenjang" name="jenjang">
                                <option value="" disabled>Pilih Jenjang</option>
                                <option value="MI" {{ ($santri->jenjang ?? old('jenjang')) == 'MI' ? 'selected' : '' }}>
                                    MI</option>
                                <option value="MTs"
                                    {{ ($santri->jenjang ?? old('jenjang')) == 'MTs' ? 'selected' : '' }}>MTs</option>
                                <option value="MA"
                                    {{ ($santri->jenjang ?? old('jenjang')) == 'MA' ? 'selected' : '' }}>MA</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kelas</label>
                            <select name="kelas_id" id="kelas_id" class="form-control">
                                <option value="" disabled>Pilih Kelas</option>
                                @foreach ($kelas as $kls)
                                    <option value="{{ $kls->id }}" data-jenjang="{{ $kls->jenjang }}"
                                        {{ $santri->kelas_id == $kls->id ? 'selected' : '' }}>
                                        {{ $kls->kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Status</label>
                            <select name="status_aktif" class="form-control" required>
                                <option value="Aktif" {{ $santri->status_aktif == 'Aktif' ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="Tidak Aktif" {{ $santri->status_aktif == 'Tidak Aktif' ? 'selected' : '' }}>
                                    Tidak Aktif</option>
                                <option value="Pindah" {{ $santri->status_aktif == 'Pindah' ? 'selected' : '' }}>Pindah
                                </option>
                                <option value="Lulus" {{ $santri->status_aktif == 'Lulus' ? 'selected' : '' }}>Lulus
                                </option>
                                <option value="Tidak Lulus" {{ $santri->status_aktif == 'Tidak Lulus' ? 'selected' : '' }}>
                                    Tidak Lulus</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="foto">Foto</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto" name="foto">
                                <label class="custom-file-label" for="foto">Pilih Foto</label>
                            </div>
                            @if ($santri->foto)
                                <div class="mt-2">
                                    <img src="{{ Storage::url('santri/' . $santri->foto) }}" width="100"
                                        class="img-thumbnail">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ url('plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script>
        $(function() {
            bsCustomFileInput.init();

            const kelasData = @json($kelas);
            const currentKelasId = {{ $santri->kelas_id ?? 'null' }};

            function filterKelasByJenjang(jenjang) {
                const kelasSelect = $('#kelas_id');

                // Simpan nilai yang sudah dipilih
                const currentSelected = kelasSelect.val();

                // Kosongkan select kelas
                kelasSelect.html('<option value="" disabled>Pilih Kelas</option>');

                // Filter kelas berdasarkan jenjang
                const filteredKelas = kelasData.filter(k => k.jenjang === jenjang);

                // Tambahkan option kelas yang sesuai
                filteredKelas.forEach(k => {
                    const selected = (currentSelected == k.id) ? 'selected' : '';
                    kelasSelect.append(`<option value="${k.id}" ${selected}>${k.kelas}</option>`);
                });

                // Jika tidak ada yang terpilih, kembalikan ke kelas sebelumnya jika masih sesuai jenjang
                if (!kelasSelect.val() && currentKelasId) {
                    const currentKelas = kelasData.find(k => k.id == currentKelasId);
                    if (currentKelas && currentKelas.jenjang === jenjang) {
                        kelasSelect.val(currentKelasId);
                    }
                }
            }

            // Event handler untuk perubahan jenjang
            $('#jenjang').change(function() {
                const selectedJenjang = $(this).val();
                if (selectedJenjang) {
                    filterKelasByJenjang(selectedJenjang);
                } else {
                    // Jika jenjang dikosongkan, tampilkan semua kelas
                    const kelasSelect = $('#kelas_id');
                    kelasSelect.html('<option value="" disabled selected>Pilih Kelas</option>');
                    kelasData.forEach(k => {
                        const selected = (currentKelasId == k.id) ? 'selected' : '';
                        kelasSelect.append(
                            `<option value="${k.id}" ${selected}>${k.kelas}</option>`);
                    });
                }
            });

            // Inisialisasi saat halaman dimuat
            const initialJenjang = $('#jenjang').val();
            if (initialJenjang) {
                filterKelasByJenjang(initialJenjang);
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
