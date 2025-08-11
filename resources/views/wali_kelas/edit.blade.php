@extends('template.master')

@section('content')
<div class="col">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Data Wali Kelas</h3>
        </div>
        <form action="{{ route('admin.wali_kelas.update', $waliKelas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="guru_id">Guru</label>
                    <select class="form-control" id="guru_id" name="guru_id" required>
                        <option value="">Pilih Guru</option>
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" 
                                {{ $waliKelas->guru_id == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama_guru }} ({{ $guru->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="kelas_id">Kelas</label>
                    <select class="form-control" id="kelas_id" name="kelas_id" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($kelas as $kelasItem)
                            <option value="{{ $kelasItem->id }}" 
                                {{ $waliKelas->kelas_id == $kelasItem->id ? 'selected' : '' }}>
                                {{ $kelasItem->kelas }} - {{ $kelasItem->jenjang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tahun_ajaran">Tahun Ajaran</label>
                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                           value="{{ old('tahun_ajaran', $waliKelas->tahun_ajaran) }}" 
                           placeholder="Contoh: 2023/2024" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.wali_kelas.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection