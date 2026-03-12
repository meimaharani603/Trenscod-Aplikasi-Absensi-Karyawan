<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>Trenscod</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-iscon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>

    {{-- FONT AWESOME ICONS --}}
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
    {{-- leaflet --}}

    <style>
        /* --- START CUSTOM NAVIGATION BAR --- */
        .bg-default {
            background-color: #33b0f3;
        }

        .navigator {
            border-top: 6px solid #33b0f3;
            background: white;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 30px 30px 0 0;
        }

        .navigator ul {
            display: flex;
            padding-left: 0em !important;
        }

        .navigator ul li {
            position: relative;
            list-style: none;
            width: 70px;
            height: 70px;
            z-index: 1;
        }

        .navigator ul li a {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            width: 100%;
            text-align: center;
            font-weight: 500;
            padding-top: 30px;
            text-decoration: none;
        }

        .navigator ul li a .icon {
            position: relative;
            display: flex;
            /* line-height: 89px; */
            font-size: 1.5em;
            text-align: center;
            transition: 0.5s;
            color: #33b0f3;
        }

        .navigator ul li.list.active a .icon {
            color: #33b0f3;
        }

        .navigator ul li.active a .icon {
            transform: translateY(-40px);
        }

        .navigator ul li a .text {
            position: absolute;
            color: #33b0f3;
            font-weight: 400;
            font-size: 0.75em;
            letter-spacing: 0.05em;
            transition: 0.5s;
            opacity: 0;
            transform: translateY(20px);
        }

        .navigator ul li.active a .text {
            opacity: 1;
            transform: translateY(10px);
        }

        .indicator {
            top: -35%;
            position: absolute;
            width: 70px;
            height: 70px;
            background: white;
            border-radius: 50%;
            border: 6px solid #33b0f3;
            transition: 0.5s;
        }

        .indicator::before {
            content: '';
            position: absolute;
            top: 41%;
            left: -21.5px;
            width: 16px;
            height: 12px;
            background: transparent;
            border-top-right-radius: 19px;
            box-shadow: 5px -3px 0 0 #33b0f3;
        }

        .indicator::after {
            content: '';
            position: absolute;
            top: 40%;
            right: -18px;
            width: 13px;
            height: 13px;
            background: transparent;
            border-top-left-radius: 19px;
            box-shadow: -5px -3px 0 0 #33b0f3;
        }

        .navigator ul li:nth-child(1).active~.indicator {
            transform: translateX(calc(70px * 0));
        }

        .navigator ul li:nth-child(2).active~.indicator {
            transform: translateX(calc(70px * 1));
        }

        .navigator ul li:nth-child(3).active~.indicator {
            transform: translateX(calc(70px * 2));
        }

        .navigator ul li:nth-child(4).active~.indicator {
            transform: translateX(calc(70px * 3));
        }

        .navigator ul li:nth-child(5).active~.indicator {
            transform: translateX(calc(70px * 4));
        }

        /* --- END CUSTOM NAVIGATION BAR --- */
    </style>
    @yield('styles')
</head>


<body style="margin: auto;max-width: 100vw;width: 640px; user-select: none;">
    @yield('content')
    <div class="navigator sticky-bottom position-fixed w-100" style="z-index: 999;">
        <ul>
            <li class="list {{ Request::is('karyawan/beranda') ? 'active' : '' }}">
                <a href="/karyawan/beranda">
                    <span class="icon"><i class="fa-light fa-house"></i></span>
                    <span class="text">Beranda</span>
                </a>
            </li>
            <li class="list {{ Request::is('karyawan/aktivitas', 'karyawan/aktivitas/*') ? 'active' : '' }}">
                <a href="/karyawan/aktivitas">
                    <span class="icon"><i class="fa-light fa-clipboard-list-check"></i></span>
                    <span class="text">Aktivitas</span>
                </a>
            </li>
            <li class="list {{ Request::is('karyawan/absensi') ? 'active' : '' }}">
                <a href="/karyawan/absensi">
                    <span class="icon">
                        <i class="fa-light fa-clipboard-user"></i>
                    </span>
                    <span class="text">Absensi</span>
                </a>
            </li>
            <li class="list {{ Request::is('karyawan/gaji') ? 'active' : '' }}">
                <a href="/karyawan/gaji">
                    <span class="icon"><i class="fa-light fa-file-invoice-dollar"></i></span>
                    <span class="text">Gaji</span>
                </a>
            </li>
            <li class="list {{ Request::is('karyawan/profil') ? 'active' : '' }}">
                <a href="/karyawan/profil">
                    <span class="icon"><i class="fa-light fa-user"></i></span>
                    <span class="text">Profil</span>
                </a>
            </li>
            <div class="indicator"></div>
        </ul>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-mQ93GR66B00ZXjt0YO5KlohRA5SY2XofN4zfuZxLkoj1gXtW8ANNCe9d5Y3eG5eD" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function logout() {
            Swal.fire({
                title: 'Keluar',
                text: 'Yakin ingin keluar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#33b0f3',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Keluar',
                cancelButtonText: 'Batal',
                width: '302'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with logout
                    window.location.href = '/logout';
                }
            });
        }
    </script>
    <script>
        // SCRIPT CUSTOM NAVBAR
        const list = document.querySelectorAll('.list');

        function activeLink() {
            list.forEach((item) => item.classList.remove('active'));
            this.classList.add('active');
        }
        list.forEach((item) => item.addEventListener('click', activeLink));
    </script>
    @stack('scripts')
    @if (session('script'))
        {!! session('script') !!}
    @endif
</body>

</html>
