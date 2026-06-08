<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="Sistem Diagnosa Penyakit Bebek - Platform untuk mendiagnosa penyakit bebek secara akurat">
        <meta name="author" content="SIDA BEBEK">
        <meta name="keywords" content="diagnosa, penyakit, bebek, sistem pakar, kesehatan hewan">
        <meta name="robots" content="index, follow">
        <meta property="og:title" content="{{ $title }} - SIDA BEBEK">
        <meta property="og:description" content="Sistem Diagnosa Penyakit Bebek">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('dist/img/logo/logo.png') }}">
        
        <title>{{ $title }} - SIDA BEBEK</title>
        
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
        
        <!-- Custom CSS for optimizations -->
        <style>
            /* Performance optimizations */
            * {
                box-sizing: border-box;
            }
            
            /* Smooth scrolling */
            html {
                scroll-behavior: smooth;
            }
            
            /* Optimized loading states */
            .loading {
                opacity: 0;
                transition: opacity 0.3s ease-in-out;
            }
            
            .loaded {
                opacity: 1;
            }
            
            /* Improved focus states for accessibility */
            .btn:focus,
            .form-control:focus,
            .nav-link:focus {
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
                outline: none;
            }
            
            /* Better mobile responsiveness */
            @media (max-width: 768px) {
                .container-fluid {
                    padding-left: 1rem;
                    padding-right: 1rem;
                }
                
                .card {
                    margin-bottom: 1rem;
                }
            }
            
            /* Enhanced card shadows */
            .card {
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
                transition: box-shadow 0.3s ease-in-out;
            }
            
            .card:hover {
                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.25);
            }
            
            /* Improved sidebar */
            .sidebar {
                transition: all 0.3s ease-in-out;
            }
            
            /* Better table responsiveness */
            .table-responsive {
                border-radius: 0.35rem;
            }
            
            /* Enhanced buttons */
            .btn {
                transition: all 0.2s ease-in-out;
                border-radius: 0.35rem;
            }
            
            .btn:hover {
                transform: translateY(-1px);
            }
            
            /* Loading animation */
            .loading-spinner {
                display: inline-block;
                width: 20px;
                height: 20px;
                border: 3px solid rgba(255,255,255,.3);
                border-radius: 50%;
                border-top-color: #fff;
                animation: spin 1s ease-in-out infinite;
            }
            
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        </style>
        
        {{ ($head) ?? '' }}
    </head>

    <body id="page-top" class="loading">
        <div id="wrapper">

            {{-- sidebar --}}
            <x-sidebar></x-sidebar>
            
            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content" class="pb-5">
                    {{-- topbar --}}
                    <x-topbar></x-topbar>

                    {{-- container fluid --}}
                    <div class="container-fluid" id="container-wrapper">
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">
                            <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                                </ol>
                            </nav>
                        </div>

                        {{-- Main content --}}
                        {{ $slot }}

                        {{-- Modal Logout --}}
                        <x-modal-logout/>
                    </div>
                </div>

            </div>
        </div>

        {{-- Scroll to top --}}
        <a class="scroll-to-top rounded" href="#page-top" aria-label="Scroll to top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Scripts with optimizations -->
        <script src="{{ asset('dist/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('dist/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('dist/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
        <script src="{{ asset('dist/js/ruang-admin.min.js') }}"></script>
        <script src="{{ asset('dist/vendor/chart.js/Chart.min.js') }}"></script>
        <script src="{{ asset('js/dashboard-modern.js') }}"></script>
        
        <!-- Performance optimization script -->
        <script>
            // Remove loading class when page is loaded
            document.addEventListener('DOMContentLoaded', function() {
                document.body.classList.remove('loading');
                document.body.classList.add('loaded');
            });
            
            // Optimize scroll to top button
            window.addEventListener('scroll', function() {
                const scrollBtn = document.querySelector('.scroll-to-top');
                if (window.pageYOffset > 300) {
                    scrollBtn.style.display = 'block';
                } else {
                    scrollBtn.style.display = 'none';
                }
            });
            
            // Add loading states to forms
            document.addEventListener('submit', function(e) {
                if (e.target.tagName === 'FORM') {
                    const submitBtn = e.target.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<span class="loading-spinner"></span> Loading...';
                        submitBtn.disabled = true;
                        
                        // Reset after 5 seconds if no response
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 5000);
                    }
                }
            });
            
            // Optimize table responsiveness
            function optimizeTables() {
                const tables = document.querySelectorAll('.table');
                tables.forEach(table => {
                    if (!table.parentElement.classList.contains('table-responsive')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'table-responsive';
                        table.parentNode.insertBefore(wrapper, table);
                        wrapper.appendChild(table);
                    }
                });
            }
            
            // Run optimizations
            document.addEventListener('DOMContentLoaded', optimizeTables);
        </script>
        
        {{ ($script) ?? '' }}
    </body>
    
</html>