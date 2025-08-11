@extends('template.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <div class="card-header">Import Data Guru dari Excel</div>
                <div class="card-body">
                    <form action="{{ route('guru.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="file">Pilih File Excel</label>
                            <input type="file" class="form-control" name="file" required accept=".xls,.xlsx">
                            <small class="form-text text-muted">
                                Download template: <a href="{{ url('template-import-guru.xlsx') }}" download>Download di sini</a>
                            </small>
                        </div>
                        <button class="btn btn-primary" type="submit">
                            <i class="fa fa-upload"></i> Import
                        </button>
                        <a href="{{ route('guru.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
