<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>Informasi</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-iscon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <style>
        .form-control1 {
            display: block;
            width: 101%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--bs-body-color);
            background-color: var(--bs-form-control1-bg);
            background-clip: padding-box;
            border: var(--bs-border-width) solid #33b0f3;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border-radius: 1.375rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }
    </style>
</head>

<body style="user-select: none; ">
    @include('employee.profile.view-profile-modal')
    <div class="card" style="background: radial-gradient(475px at 8.9% -25%, rgb(17, 130, 193) 0%, rgb(67, 166, 238) 56%, rgb(126, 203, 244) 114.2%); border-color: transparent; margin-top: -4px">
        <div class="card-body">
            <a href="/karyawan/profil"><i class="fa-solid fa-angle-left fa-2xl" style="color: white; margin-left: 6px; margin-top: 26px"></i></a>
            <div style="color: white; margin-left: 316px; margin-top: -24px">
                <a data-bs-target="#edit-profil" data-bs-toggle="modal"><i class="fa-regular fa-pen-to-square fa-2xl"></i></a>
            </div>
            <div class="text-center" style="">
                <img src="{{ asset('assets/images/default.jpg') }}" class="" style=" border-radius: 50%; border: 14px solid #ffffff;  width: 148px;height: 148px; margin-top: 22px; position: relative; z-index: 2;">
            </div>
        </div>
    </div>
    <div class="card" style="margin-top: -48px; background: rgb(255, 255, 255); border-top-right-radius: 48px; border-top-left-radius: 48px; border-color: transparent">
        <p class="text-center" style="margin-top: 60px; font-size: 28px; color:#33b0f3;">Informasi profil</p>
        <div class="container p-4" style=" margin-top: -18px">

            <div class="card rounded-4" style="margin-top: 10px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-image-user fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:0px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                Nama
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3">
                                {{ Auth::user()->name }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-calendar-days fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:2px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                Tanggal lahir
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3; margin-top: 2px">
                                {{ Auth::user()->tanggal_lahir }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-venus-mars fa " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:10x; font-size:16px; color: #b0bac0; margin-left: 8px">
                                Jenis kelamin
                            </div>
                            <div class="col text-start" style="margin-left: -42px; font-size: 16px; color: #33b0f3">
                                {{ Auth::user()->jenis_kelamin }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-house-user fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:2px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                Alamat
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3">
                                {{ Auth::user()->alamat }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-square-envelope fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:0px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                Email
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3">
                                {{ Auth::user()->email }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-square-phone-flip fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:0px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                No. Telepon
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3">
                                {{ Auth::user()->no_telp }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card rounded-4" style="margin-top: 12px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                <div class="card-body">
                    <div class="container text-center">
                        <div class="row align-items-start">
                            <div class="col-1" style="margin-left: -14px">
                                <i class="fa-light fa-briefcase fa-lg " style="color: #b0bac0;"></i>
                            </div>
                            <div class="col-6 text-start" style=" margin-top:-1px; font-size:16px; color: #b0bac0; margin-left: 12px">
                                Jabatan
                            </div>
                            <div class="col text-start" style="margin-left: -48px; font-size: 16px; color: #33b0f3; ">
                                {{ Auth::user()->jabatan }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</body>

</html>
