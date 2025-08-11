@extends('template.master')

@section('content')
    <br>
    <div class="col">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Ubah Data Wali Santri</h3>
            </div>
            <form action="{{ route('wali.update', $wali->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Wali</label>
                            <input type="text" name="nama_wali" class="form-control" value="{{ $wali->nama_wali }}">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ $wali->no_hp }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control">{{ $wali->alamat }}</textarea>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Status Aktif</label>
                            <select name="status_aktif" class="form-control">
                                <option value="aktif" {{ $wali->status_aktif == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="tidak aktif" {{ $wali->status_aktif == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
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
