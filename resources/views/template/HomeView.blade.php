<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>{{ $siteSettings['system_name'] ?: $siteSettings['campus_name'] }} - {{ $title ?? 'Home' }}</title>
    <meta name="author" content="Ricky Martin Ginting">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('favicon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('home/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('home/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('home/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('portal/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Template Main CSS File -->
    <link href="{{ asset('home/css/style.css') }}?v={{ filemtime(public_path('home/css/style.css')) }}"
        rel="stylesheet">


    @stack('styles')
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="d-flex align-items-center">
        <div class="container d-flex align-items-center">

            <a href="{{ route('home') }}" class="logo me-auto d-flex align-items-center">
                <img src="{{ \App\SiteSetting::imageUrl($siteSettings, 'logo_path') }}"
                    onerror="this.onerror=null;this.src='{{ asset('home/img/favicon.png') }}';"
                    alt="Logo {{ $siteSettings['campus_name'] }}" class="img-fluid me-2">
            </a>

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto {{ request()->is('/') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li><a class="nav-link scrollto {{ request()->is('diagram*') ? 'active' : '' }}"
                            href="{{ route('diagram') }}">Diagram
                            Pencapaian</a></li>
                    <li><a class="nav-link scrollto {{ request()->is('akreditasi') ? 'active' : '' }}"
                            href="{{ route('akreditasi.public') }}">Akreditasi</a></li>
                    <li class="dropdown"><a href="#"><span>Search</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="{{ route('multipleSearch') }}">Multiple Search</a></li>
                            <li><a href="{{ route('singleSearch') }}">Single Search</a></li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#"><span>Dokumen</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            @foreach ($data['p'] as $pr)
                                <li><a href="{{ url('tabel/' . $pr->kode) }}">{{ $pr->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li>
                        @if (Auth::guest())
                            <a class="getstarted scrollto" href="{{ route('login') }}">Login Admin</a>
                        @else
                            <a class="getstarted scrollto" href="{{ route('dashboard') }}">Dashboard</a>
                        @endif
                    </li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
            <!-- .navbar -->

        </div>
    </header>
    <!-- End Header -->
    @yield('content')

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="container">
            <div class="copyright">
                &copy; Copyright
                @if ($siteSettings['system_name'])
                    <strong><span>{{ $siteSettings['system_name'] }}</span></strong>.
                @endif
                {{ $siteSettings['campus_name'] }}
            </div>
            <div class="credits">
                Created by <a target="_blank" href="https://rickyginting.github.io/">RMG</a> & Developed by <a target="_blank" href="https://inkamedia.id/">Inkamedia</a>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('home/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('home/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('home/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('home/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('home/vendor/php-email-form/validate.js') }}"></script>


    <!-- Template Main JS File -->
    <script src="{{ asset('home/js/main.js') }}"></script>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('portal/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('portal/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('portal/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('portal/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('portal/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('dist/ckeditor/ckeditor.js') }}"></script>

    <!-- Load file library Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('portal/js/demo/datatables-demo.js') }}"></script>

    @yield('script')
</body>

</html>
