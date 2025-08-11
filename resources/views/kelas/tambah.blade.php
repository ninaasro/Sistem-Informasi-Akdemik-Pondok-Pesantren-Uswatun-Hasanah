@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Tambah Data Kelas</h3>
            </div>
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="kelas">Nama Kelas</label>
                            <input type="text" class="form-control" id="kelas" name="kelas" placeholder="Masukkan Nama Kelas">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="jenjang">Jenjang</label>
                            <select class="form-control" id="jenjang" name="jenjang">
                                <option value="" disabled selected>Pilih Jenjang</option>
                                <option value="MI">MI</option>
                                <option value="MTs">MTs</option>
                                <option value="MA">MA</option>
                                <!-- Sesuaikan pilihan jenjang sesuai kebutuhan -->
                            </select>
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
    <!-- Tambahkan plugin JS jika dibutuhkan -->
@endsection
