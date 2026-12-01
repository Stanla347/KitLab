<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KitLab - Peminjaman & Sewa Kit Praktikum')</title>

    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/slick.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/slick-theme.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/nouislider.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('css/style.css') }}"/>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div id="top-header">
            <div class="container">
                <ul class="header-links pull-left">
                    <li><a href="#"><i class="fa fa-microchip"></i> Sistem Peminjaman & Sewa Kit Praktikum Mandiri</a></li>
                </ul>
                <ul class="header-links pull-right">
                    @auth
<li><a href="/profil"><i class="fa fa-user-o"></i> {{ Auth::user()->name }} ({{ strtoupper(Auth::user()->role) }})</a></li>                        <li>
    <form action="/logout" method="POST" class="js-confirm-logout" style="display:inline;">
                                @csrf
                                <button type="submit" style="background:none; border:none; color:#FFF; font-size:12px;">
                                    <i class="fa fa-sign-out"></i> Keluar
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="/login"><i class="fa fa-sign-in"></i> Masuk</a></li>
                        <li><a href="/register"><i class="fa fa-user-plus"></i> Daftar Mahasiswa</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div id="header">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="header-logo">
                            <a href="/katalog" class="logo" style="color:#FFF; font-size:28px; font-weight:700; text-decoration:none;">
                                Kit<span style="color:#D10024;">Lab</span><span style="color:#D10024;">.</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- NAVIGATION -->
    <nav id="navigation">
        <div class="container">
            <div id="responsive-nav">
                <ul class="main-nav nav navbar-nav">
                    <li><a href="/katalog">Katalog Kit</a></li>
                    @auth
                        @if (Auth::user()->role === 'admin')
                            <li><a href="/admin/alat">Kelola Kit (Admin)</a></li>
                            <li><a href="/admin/pinjam">Data Peminjaman</a></li>
                        @else
    <li>
        <a href="/keranjang">
            Keranjang
            @if (session('keranjang') && count(session('keranjang')) > 0)
                <span class="badge" style="background:#D10024;">{{ count(session('keranjang')) }}</span>
            @endif
        </a>
    </li>
    <li><a href="/riwayat">Riwayat Peminjaman Saya</a></li>
@endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div class="section">
        <div class="container">
            @if (session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer id="footer">
        <div class="footer-main">
            <div class="container">
                <div class="row">
                    <div class="col-sm-5 footer-column">
                        <a href="/katalog" class="footer-logo">Kit<span>Lab</span>.</a>
                        <p class="footer-description">Sistem peminjaman dan sewa kit praktikum mandiri untuk mendukung kegiatan laboratorium.</p>
                    </div>
                    <div class="col-xs-6 col-sm-3 footer-column">
                        <h4 class="footer-title">Jelajahi</h4>
                        <ul class="footer-links">
                            <li><a href="/katalog">Katalog Kit</a></li>
                            @auth
                                @if (Auth::user()->role === 'mahasiswa')
                                    <li><a href="/keranjang">Keranjang Peminjaman</a></li>
                                    <li><a href="/riwayat">Riwayat Peminjaman</a></li>
                                @else
                                    <li><a href="/admin/alat">Kelola Kit</a></li>
                                    <li><a href="/admin/pinjam">Data Peminjaman</a></li>
                                @endif
                            @endauth
                        </ul>
                    </div>
                    <div class="col-xs-6 col-sm-4 footer-column">
                        <h4 class="footer-title">Akun</h4>
                        <ul class="footer-links">
                            @auth
                                <li><a href="/profil">Profil {{ Auth::user()->name }}</a></li>
                            @else
                                <li><a href="/login">Masuk</a></li>
                                <li><a href="/register">Daftar Mahasiswa</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div id="bottom-footer">
            <div class="container text-center">
                <span class="copyright">
                    Copyright &copy; {{ date('Y') }} <strong>KitLab</strong> - Sistem Peminjaman & Sewa Kit Praktikum Mandiri.
                </span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/nouislider.min.js') }}"></script>
    <script src="{{ asset('js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.js-confirm-logout, .js-confirm-checkout').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.Swal) {
                    if (!window.confirm(form.classList.contains('js-confirm-logout')
                        ? 'Apakah Anda yakin ingin keluar dari akun?'
                        : 'Apakah Anda yakin ingin checkout peminjaman ini?')) {
                        event.preventDefault();
                    }

                    return;
                }

                event.preventDefault();
                const isLogout = form.classList.contains('js-confirm-logout');

                window.Swal.fire({
                    title: isLogout ? 'Keluar dari akun?' : 'Lanjutkan checkout?',
                    text: isLogout
                        ? 'Anda perlu masuk kembali untuk mengakses akun.'
                        : 'Pastikan jumlah dan durasi setiap kit sudah benar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#D10024',
                    cancelButtonColor: '#8D99AE',
                    confirmButtonText: isLogout ? 'Ya, keluar' : 'Ya, checkout',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
</html>