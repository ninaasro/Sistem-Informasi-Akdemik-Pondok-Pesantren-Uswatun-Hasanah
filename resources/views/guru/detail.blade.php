@extends('template.master')

@section('title', 'Detail Guru')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detail Guru</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                @if ($guru->foto)
                    <div class="col-md-3 text-center">
                        <img src="{{ asset('storage/guru/' . $guru->foto) }}" class="img-fluid rounded" alt="Foto Guru">
                    </div>
                @endif
                <div class="col-md-9">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">NIP</th>
                            <td>{{ $guru->nip }}</td>
                        </tr>
                        <tr>
                            <th>Nama Guru</th>
                            <td>{{ $guru->nama_guru }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $guru->jk }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $guru->alamat }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $guru->no_hp }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $guru->user ? $guru->user->email : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Aktif</th>
                            <td>
                                <span class="badge badge-{{ $guru->status_aktif == 'aktif' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($guru->status_aktif) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Kelas yang Diampu</th>
                            <td>
                                @if($guru->kelas->count() > 0)
                                    @foreach($guru->kelas as $kelas)
                                        <span class="badge badge-info mr-1">{{ $kelas->kelas }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">Belum ada kelas</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>
                                @if($guru->mapels->count() > 0)
                                    @foreach($guru->mapels as $mapel)
                                        <span class="badge badge-warning mr-1">{{ $mapel->nama_mapel }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">Belum ada mata pelajaran</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('guru.index') }}" class="btn btn-secondary">← Kembali</a>
            <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-warning">
                <i class="fa fa-edit"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection