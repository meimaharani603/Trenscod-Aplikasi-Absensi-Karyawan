<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <title>Trenscod</title>
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-aFq/bzH65dt+w6FI2ooMVUpc+21e0SRygnTpmBvdBgSdnuTN7QbdgL+OapgHtvPp" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">

    <style>
        body {
            /* height: 100vh;
            background: linear-gradient(#33b0f3 0%, #33b0f3 58%, white 20%); */
            background: #f3f2f2;

        }

        .container1 {
            margin-top: 10px;
            padding: 44px;

        }

        img {
            margin-top: 40px;
            height: 140px;
            width: 140px;
        }

        .card1 {
            margin-top: -276px;
            padding: 20px;
            border-radius: 40px;
            height: 400px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
            background: white;
        }


        input[type=password] {
            width: 100%;
            padding: 12px 2px;
            margin: 8px 0;
            box-sizing: border-box;
            border: 2px solid #33b0f3;
            border-width: 0px 0px 2px 0px;
            margin-top: 2px;
        }

        input[type=password]:focus {
            outline: none;
            border-width: 0px 0px 2px 0px;
        }

        input[type=email] {
            width: 100%;
            padding: 12px 2px;
            margin: 8px 0;
            box-sizing: border-box;
            border: 2px solid #33b0f3;
            border-width: 0px 0px 2px 0px;

        }

        input[type=email]:focus {
            outline: none;
            border-width: 0px 0px 2px 0px;
        }

        span {
            font-size: 16px;
            color: white;
            display: flex;
            justify-content: center;
        }

        .cardbg {
            background: hsla(217, 100%, 50%, 1);
            background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);
            background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);
            background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);
            height: 58vh;
            /* border-bottom-left: 90px;
            border-bottom-right-radius: 90px; */
        }

        .triangle {
            margin-top: -243px;
            border-bottom: 10 solid transparent;
            border-left: 44px solid #f3f2f2;
            border-right: 44px solid #f3f2f2;
            border-top: 22px solid transparent;

        }

        a {
            text-decoration: none;
            color: #33b0f3;
            margin-bottom: 30px;
        }

        .copyright {
            color: #B0B0B0;
            text-align: center;
            margin-top: -6px;
        }

        .cp2 {
            color: #B0B0B0;
            text-align: center;
            margin-top: 228px;
        }
    </style>
</head>

<body style="user-select: none">
    <div class="cardbg">
        <div class="text-center">
            <img src="{{ asset('assets/images/logob.png') }}">
        </div>
        {{-- <span class="mt-4">Isi Informasi Di Bawah Ini Untuk Masuk</span> --}}
    </div>
    <div class="container1">
        <div class="card1">
            <h5 class="text-center mt-3 mb-4">Silahkan login terlebih dahulu</h5>
            {{-- <form action="/login/submit" method="POST">
                @csrf
                <input type="email" id="test" name="email" placeholder="Email" class="mb-4" required>
                <input type="password" id="test" name="password" placeholder="Password" class="mt-2" required>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn mt-4 " style="background: #33b0f3; color: white; border-radius: 40px; font-size: 26px">Masuk</button>
                </div>
            </form> --}}
            {{-- <form action="/login/submit" method="POST" id="loginForm"> --}}
            <form action="/login/submit" method="POST">
                @csrf
                <input type="email" id="test" name="email" placeholder="Email" class="mb-4" required>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder="Password" class="mt-2" required style="width: 204px">
                    <button type="button" id="togglePassword" class="btn" style="height: 50px;margin-top: 8px; background: #33b0f3; color: white">
                        <i class="fa-thin fa-eye"></i>
                    </button>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn mt-4 " style="background: #33b0f3; color: white; border-radius: 40px; font-size: 26px">Masuk</button>
                </div>
            </form>
            <div class=" text-center" style="margin-top: 40px">
                <p style="color: #a5a5a5">Lupa password ? <a href="/forgot-password" class="fst-italic" style="text-decoration-line:underline">Klik disini</a></p>
            </div>
        </div>
    </div>
    <div class="triangle">
    </div>
    <div class="container2 p-4">
        <h6 class="cp2">Copyright © 2023</h6>
        <span class="copyright">Powered by Trenscod. All rights reserved. </span>
    </div>
    {{-- 
    <script src="https://kit.fontawesome.com/your-font-awesome-kit.js" crossorigin="anonymous"></script> --}}


    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');

        togglePasswordButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePasswordButton.classList.toggle('active');
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js" integrity="sha384-qKXV1j0HvMUeCBQ+QVp7JcfGl760yU08IQ+GpUo5hlbpg51QRiuqHAJz8+BrxE/N" crossorigin="anonymous"></script>
</body>

</html>
