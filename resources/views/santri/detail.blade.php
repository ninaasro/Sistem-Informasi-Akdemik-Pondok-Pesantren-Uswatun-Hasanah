@extends('template.master')

@section('title', 'Detail Santri')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detail Santri</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                @if ($santri->foto)
                    <div class="col-md-3 text-center">
                        <img src="{{ asset('storage/santri/' . $santri->foto) }}" class="img-fluid rounded" alt="Foto Santri">
                    </div>
                @endif
                <div class="col-md-9">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">NIS</th>
                            <td>{{ $santri->nis }}</td>
                        </tr>
                        <tr>
                            <th>Nama Santri</th>
                            <td>{{ $santri->nama_santri }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $santri->jk }}</td>
                        </tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>{{ $santri->tempat_lahir }}, {{ \Carbon\Carbon::parse($santri->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $santri->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Nama Wali</th>
                            <td>{{ $santri->wali ? $santri->wali->nama_wali : '-' }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Wali</th>
                            <td>{{ $santri->wali ? $santri->wali->no_hp : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenjang</th>
                            <td>{{ $santri->jenjang }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $santri->kelas->kelas}}</td>
                        </tr>
                        <tr>
                            <th>Status Aktif</th>
                            <td>{{ $santri->status_aktif }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.santri.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>
</div>
@endsection
