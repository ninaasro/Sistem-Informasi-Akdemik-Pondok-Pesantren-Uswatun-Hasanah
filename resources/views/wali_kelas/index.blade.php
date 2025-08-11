@extends('template.master')

@section('content')
    <div class="col">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Wali Kelas</h3>
            </div>
            <div class="card-body">
                <div class="button-container">
                    <a href="{{ route('admin.wali_kelas.create') }}">
                        <button type="button" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Wali Kelas</button>
                    </a>
                </div>
                <br>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($waliKelas as $index => $wali)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $wali->guru->nama_guru }}</td>
                                <td>{{ $wali->kelas->kelas }} - {{ $wali->kelas->jenjang }}</td>
                                <td>{{ $wali->tahun_ajaran }}</td>
                                <td>
                                    <form onsubmit="return confirm('Apakah Anda yakin ingin menghapus?');"
                                        action="{{ route('admin.wali_kelas.destroy', $wali->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    &nbsp;
                                    <a href="{{ route('admin.wali_kelas.edit', $wali->id) }}"
                                        class="btn btn-outline-warning btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
