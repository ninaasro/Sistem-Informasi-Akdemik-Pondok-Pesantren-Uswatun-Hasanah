@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Ubah Data Kelas</h3>
            </div>
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="{{ $kelas->kelas }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Jenjang</label>
                            <select name="jenjang" class="form-control">
                                <option value="MI" {{ $kelas->jenjang == 'MI' ? 'selected' : '' }}>MI</option>
                                <option value="MTs" {{ $kelas->jenjang == 'MTs' ? 'selected' : '' }}>MTs</option>
                                <option value="MA" {{ $kelas->jenjang == 'MA' ? 'selected' : '' }}>MA</option>
                                <!-- Tambahkan opsi jenjang lain jika perlu -->
                            </select>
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
