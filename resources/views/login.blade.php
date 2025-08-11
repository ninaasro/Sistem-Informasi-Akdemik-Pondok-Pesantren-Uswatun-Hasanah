<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Nilai Santri</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
    <!-- iCheck Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.32/sweetalert2.min.css">
</head>
<body class="hold-transition login-page" style="background-color: #f4f6f9;">

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-12 col-sm-10 col-md-6 col-lg-5">
            <div class="card card-outline" style="border-top: 3px solid #D3E671;">
                <div class="card-header text-center" style="background-color: #D3E671; color: #333;">
                    <div class="d-flex justify-content-center">
                        <div style="width: 70px; height: 70px; background-color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                            <i class="fas fa-graduation-cap" style="font-size: 32px; color: #D3E671;"></i>
                        </div>
                    </div>
                    <p class="mb-0 font-weight-bold">Selamat Datang di <br> ANISA - Aplikasi Nilai Santri</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('actionlogin') }}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-lock"></span></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-2">
                                <div class="icheck-primary">
                                    <input type="checkbox" id="remember">
                                    <label for="remember">Ingat Saya</label>
                                </div>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-block" style="background-color: #D3E671; color: #333;">
                                    <i class="fas fa-sign-in-alt mr-2"></i> MASUK
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- <p class="mt-3 mb-1 text-center">
                        Belum punya akun? <a href="{{ route('register') }}" style="color: #88b62d; font-weight: bold;">Daftar Sekarang</a>
                    </p> --}}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.32/sweetalert2.all.min.js"></script>

<script>
    // Tampilkan SweetAlert jika ada session error
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal!',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#D3E671',
            customClass: { popup: 'animated bounceIn' }
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal!',
            text: '{{ $errors->first() }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#D3E671',
            customClass: { popup: 'animated bounceIn' }
        });
    @endif
</script>
</body>
</html>

