<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Diagnosa Penyakit - User Dashboard">
    <meta name="author" content="SIDA BEBEK">
    <meta name="keywords" content="diagnosa, penyakit, bebek, sistem pakar, kesehatan hewan">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $title ?? 'User Dashboard' }} - SIDA BEBEK">
    <meta property="og:description" content="Sistem Diagnosa Penyakit Bebek">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('dist/img/logo/logo.png') }}">
    <title>{{ $title ?? 'User Dashboard' }} - SIDA BEBEK</title>
    <!-- Favicon -->
    <link href="{{ asset('dist/img/logo/logo.png') }}" rel="shortcut icon" type="image/x-icon">
    <link href="{{ asset('dist/img/logo/logo.png') }}" rel="icon" type="image/png" sizes="32x32">
    <!-- Preload critical resources -->
    <link rel="preload" href="{{ asset('dist/vendor/fontawesome-free/css/all.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('dist/vendor/bootstrap/css/bootstrap.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('dist/css/ruang-admin.min.css') }}" as="style">
    <!-- Stylesheets -->
    <link href="{{ asset('dist/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('dist/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('dist/css/ruang-admin.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/css/optimizations.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard-modern.css') }}" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        .card { box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15); transition: box-shadow 0.3s; }
        .card:hover { box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.25); }
        .btn, .form-control, .nav-link { border-radius: 0.35rem; transition: all 0.2s; }
        .btn:focus, .form-control:focus, .nav-link:focus { box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); outline: none; }
        @media (max-width: 768px) { .container-fluid { padding-left: 1rem; padding-right: 1rem; } .card { margin-bottom: 1rem; } }
    </style>
    {{ ($head) ?? '' }}
</head>
<body id="page-top" class="loading">
    <div id="wrapper">
        <x-user-sidebar />
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" class="pb-5">
                <x-topbar />
                <div class="container-fluid" id="container-wrapper">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">{{ $title ?? 'User Dashboard' }}</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $title ?? '' }}</li>
                            </ol>
                        </nav>
                    </div>
                    {{ $slot }}
                    <x-modal-logout/>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Sistem Diagnosa Penyakit {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top" aria-label="Scroll to top">
        <i class="fas fa-angle-up"></i>
    </a>
    <script src="{{ asset('dist/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('dist/js/ruang-admin.min.js') }}"></script>
    <script src="{{ asset('js/dashboard-modern.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.remove('loading');
            document.body.classList.add('loaded');
        });
        window.addEventListener('scroll', function() {
            const scrollBtn = document.querySelector('.scroll-to-top');
            if (window.pageYOffset > 300) {
                scrollBtn.style.display = 'block';
            } else {
                scrollBtn.style.display = 'none';
            }
        });
    </script>
    {{ ($script) ?? '' }}
</body>
</html> 