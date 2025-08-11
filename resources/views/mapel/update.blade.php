@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Ubah Data Mata Pelajaran</h3>
            </div>
            <form action="{{ route('mapel.update', $mapel->kode_mapel) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Kode Mapel</label>
                            <input type="text" name="kode_mapel" class="form-control" value="{{ $mapel->kode_mapel }}" readonly>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nama Mapel</label>
                            <input type="text" name="nama_mapel" class="form-control" value="{{ $mapel->nama_mapel }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Jenjang</label>
                            <select name="jenjang" class="form-control">
                                <option value="MI" {{ $mapel->jenjang == 'MI' ? 'selected' : '' }}>MI</option>
                                <option value="MTS" {{ $mapel->jenjang == 'MTS' ? 'selected' : '' }}>MTS</option>
                                <option value="MA" {{ $mapel->jenjang == 'MA' ? 'selected' : '' }}>MA</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">

                        <div class="col-md-6 form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control">{{ $mapel->keterangan }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
