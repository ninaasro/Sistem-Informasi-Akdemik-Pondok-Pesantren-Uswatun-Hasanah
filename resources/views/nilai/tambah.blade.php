@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Data Nilai</h3>
            </div>

            <form action="{{ route('nilai.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    {{-- Mata Pelajaran --}}
                    <div class="form-group">
                        <label for="kode_mapel">Mata Pelajaran</label>
                        <select class="form-control" id="kode_mapel" name="kode_mapel" required>
                            <option disabled selected>Pilih Mata Pelajaran</option>
                            @foreach($mapelDiajar as $mapel)
                                <option value="{{ $mapel->kode_mapel }}">{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kelas --}}
                    <div class="form-group">
                        <label for="kode_kelas">Kelas</label>
                        <select class="form-control" id="kode_kelas" name="kode_kelas" required>
                            <option disabled selected>Pilih Kelas</option>
                            @foreach($kelasDiajar as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->kelas }} ({{ $kelas->jenjang }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Santri --}}
                    <div class="form-group">
                        <label for="id_santri">Santri</label>
                        <select class="form-control" id="id_santri" name="id_santri" required>
                            <option disabled selected>Pilih Santri</option>
                            @foreach($santriDiajar as $santri)
                                <option value="{{ $santri->id }}">{{ $santri->nama_santri }} ({{$santri->nis}})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Semester --}}
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester" required>
                            <option disabled selected>Pilih Semester</option>
                            <option value="smt1">Semester 1</option>
                            <option value="smt2">Semester 2</option>
                        </select>
                    </div>

                    {{-- Nilai --}}
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="nilai_harian">Nilai Harian</label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_harian" name="nilai_harian" placeholder="Masukkan Nilai Harian" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="nilai_uts">Nilai UTS</label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uts" name="nilai_uts" placeholder="Masukkan Nilai UTS" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="nilai_uas">Nilai UAS</label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uas" name="nilai_uas" placeholder="Masukkan Nilai UAS" required>
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
<script>
    // Update daftar santri berdasarkan kelas yang dipilih
    $('#kode_kelas').change(function() {
        var kelasId = $(this).val();
        
        $.ajax({
            url: '/get-santri-by-kelas/' + kelasId,
            type: 'GET',
            success: function(data) {
                $('#id_santri').empty();
                $('#id_santri').append('<option disabled selected>Pilih Santri</option>');
                
                $.each(data, function(key, santri) {
                    $('#id_santri').append('<option value="' + santri.id + '">' + santri.nama_santri + '</option>');
                });
            }
        });
    });
</script>
@endsection