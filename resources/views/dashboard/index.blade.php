@extends('template.master')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-9">
        <div class="jumbotron" style="background-color: white; border: 1px solid #ccc;">
            <h1 class="display-5">Selamat Datang, {{ Auth::user()->role ?? 'User' }}</h1>
            <p class="lead">di Sistem Informasi Akademik Pondok Pesantren Uswatun Hasanah</p>
            <hr class="my-4">
        </div>
    </div>
</div>
@endsection
