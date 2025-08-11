@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Data Mata Pelajaran</h3>
            </div>
            <form action="{{ route('mapel.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="nama_mapel">Nama Mapel</label>
                            <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" placeholder="Masukkan Nama Mata Pelajaran">
                        </div>
                    </div>

                    <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="jenjang">Jenjang</label>
                        <select class="form-control" id="jenjang" name="jenjang">
                            <option value="" disabled selected>Pilih Jenjang</option>
                            <option value="MI">MI</option>
                            <option value="MTs">MTS</option>
                            <option value="MA">MA</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="kelas">Kelas</label>
                        <div class="row" id="checkbox-kelas">
                            @foreach($kelas as $k)
                                <div class="col-md-2 kelas-checkbox-wrapper jenjang-{{ $k->jenjang }}" style="display:none;">
                                    <div class="form-check">
                                        <input class="form-check-input kelas-checkbox" type="checkbox" name="kelas_id[]" value="{{ $k->id }}" id="kelas{{ $k->id }}">
                                        <label class="form-check-label" for="kelas{{ $k->id }}">
                                            {{ $k->kelas }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Masukkan Keterangan (opsional)"></textarea>
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('css')
    <!-- Tambahkan plugin CSS jika dibutuhkan -->
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jenjangSelect = document.getElementById('jenjang');
        const allKelasWrappers = document.querySelectorAll('.kelas-checkbox-wrapper');

        jenjangSelect.addEventListener('change', function () {
            const selectedJenjang = jenjangSelect.value;

            allKelasWrappers.forEach(wrapper => {
                if (wrapper.classList.contains('jenjang-' + selectedJenjang)) {
                    wrapper.style.display = 'block';
                } else {
                    wrapper.style.display = 'none';
                    wrapper.querySelector('input').checked = false;
                }
            });
        });
    });
</script>
@endsection

