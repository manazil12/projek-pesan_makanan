<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <!-- Title -->
    <title>Masuk Akun - Sego</title>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="DexignZone">
    <meta name="robots" content="">
    <meta name="format-detection" content="telephone=no">

    <!-- Mobile Specific -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.png') }}">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
</head>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <a href="{{ route('admin.dashboard') }}">
                                            <img src="{{ asset('assets/images/logo-full-dark.png') }}" alt="Logo Sego">
                                        </a>
                                    </div>
                                    <h4 class="text-center mb-4">Masuk ke Akun Anda</h4>
                                    <form action="{{ route('admin.dashboard') }}" method="GET">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" placeholder="nama@gmail.com">
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Password</label>
                                            <div class="position-relative">
                                                <input type="password" name="password" id="dz-password" class="form-control" placeholder="Masukkan password">
                                                <span class="show-pass eye">
                                                    <i class="fa fa-eye-slash"></i>
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between mt-4 mb-3 align-items-center">
                                            <div class="form-group me-3 py-1">
                                                <div class="form-check custom-checkbox mb-0">
                                                    <input type="checkbox" name="remember" class="form-check-input" id="customCheckBox1">
                                                    <label class="form-check-label" for="customCheckBox1">Ingat preferensi saya</label>
                                                </div>
                                            </div>
                                            <div class="form-group py-1">
                                                <a href="#">Lupa Password?</a>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>Belum punya akun? <a class="text-primary" href="{{ route('admin.page-register') }}">Daftar</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('js/custom.min.js') }}"></script>
    <script src="{{ asset('js/deznav-init.js') }}"></script>

</body>

</html>