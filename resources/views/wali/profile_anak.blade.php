@extends('template.master')
@section('title', 'Profil Anak Saya')

@section('content')
<div class="container">
    <h2 class="mb-4">Profil Anak</h2>
    @foreach($santris as $santri)
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <strong>{{ $santri->nama_santri }}</strong> ({{ $santri->nis }})
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <img src="{{ Storage::url('santri/' . $santri->foto) }}" style="width:90px; height:90px; object-fit:cover; border-radius:12px">
                    </div>
                    <div class="col-md-9">
                        <p><b>Jenis Kelamin:</b> {{ $santri->jk }}</p>
                        <p><b>Tempat, Tanggal Lahir:</b> {{ $santri->tempat_lahir }}, {{ $santri->tanggal_lahir }}</p>
                        <p><b>Kelas Aktif:</b> {{ $santri->kelas ? $santri->kelas->kelas : '-' }}</p>
                        <p><b>Status:</b> {{ $santri->status_aktif }}</p>
                    </div>
                </div>
                <div>
                    <b>Riwayat Kelas:</b>
                    <ul class="list-group mt-2">
                        @forelse($santri->riwayatKelas as $rk)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $rk->kelas ? $rk->kelas->kelas : '-' }}
                                <span>
                                    <small>
                                        {{ $rk->mulai ? \Carbon\Carbon::parse($rk->mulai)->format('M Y') : '?' }}
                                        -
                                        {{ $rk->selesai ? \Carbon\Carbon::parse($rk->selesai)->format('M Y') : 'Sekarang' }}
                                    </small>
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item">Belum ada riwayat kelas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
