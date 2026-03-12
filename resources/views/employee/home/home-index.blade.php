@extends('layouts.employee.app')
@section('styles')
    <style>
        .btn-primary.absent {
            --bs-btn-bg: #33b0f3;
            --bs-btn-border-color: white;
            --bs-btn-border-width: 7px;
            --bs-btn-hover-color: #33b0f3;
            --bs-btn-hover-bg: white;
            --bs-btn-hover-border-color: #6fb9e1;
            --bs-btn-focus-shadow-rgb: 49, 132, 253;
            --bs-btn-active-color: #33b0f3;
            --bs-btn-active-bg: white;
            --bs-btn-active-border-color: #c0d6e1;
            --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
            --bs-btn-disabled-color: #fff;
            --bs-btn-disabled-bg: #33b0f3;
            --bs-btn-disabled-border-color: #33b0f3;
        }

        #my_camera {
            height: 915px !important;
        }

        #my_camera video {
            width: 1630.4px !important;
            height: 915px !important;
        }

        .map {
            height: 90vh;
        }

        .map-history {
            height: 42vh;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 0 0 0;
            margin-left: 20px;
        }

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

        .fancybox__container {
            z-index: 999999999999999999999999 !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
@endsection

@section('content')
    @include('employee.home.home-modal')
    {{-- header --}}
    <div class="sticky-top position-fixed mb-0">
        <div class="d-flex gap-0 bg-white p-3" style="gap: 14rem!important;">
            <div>
                <img src="{{ asset('assets/images/logo.png') }}" style="width:186px;  object-fit: contain">
            </div>
            <div class="ms-auto">
                <img src="{{ asset('assets/images/default.jpg') }}" class="rounded-circle" data-bs-toggle="dropdown" data-bs-display="static" style="width:50px; height:50px; object-fit: cover;border: 4px solid #33b0f3; margin-left: -114px">
                <div class="dropdown">
                    <ul class="dropdown-menu dropdown-menu-end" style="margin-right:64px;">
                        <li>
                            <div class="dropdown-header">
                                <p class="mb-0 text-dark fst-italic" style="font-size: 12px">Selamat Datang</p>
                                <span class="mb-0 text-dark">{{ Auth::user()->name }}</span> <i class="fa-solid fa-user" style="color: #aecee0; margin-left: 84px; margin-top: 4px"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- content --}}
    <div style="background-color: #33b0f3;border-top-left-radius: 35px;border-top-right-radius: 35px;">
        <div class="position-relative">
            {{-- attendance button --}}
            <div class="p-4" style="margin-top: 84px;">
                <div style="z-index: 2; position: relative;" class="mt-3 text-center text-white">
                    <h3 class="mb-0" style="font-weight: 10;">Silahkan Absensi</h3>
                    <p id="p1" class="mb-1" style="font-size: 70px; text-decoration-line: underline; text-underline-offset: 16px; text-decoration-thickness: 2px"></p>
                    <p id="tampil" class="mb-3" style="font-size: 28px"></p>
                    <button class="btn btn-primary absent" onclick="getLocationAndDate()" style="--bs-btn-padding-x: 2.7rem;--bs-btn-padding-y: 3rem;--bs-btn-border-radius: 76%;" data-bs-toggle="modal" data-bs-target="#modalMap">
                        <i class="fa-light fa-arrow-right-to-arc fa-fw" style="font-size: 44px; color: #white"></i>
                    </button>
                </div>
            </div>
            {{-- attendance information --}}
            <div class="p-4">
                @if ($absents)
                    <div class="card rounded-4">
                        <div class="card-body">
                            <div class="d-flex gap-3 align-items-center p-1">
                                <div>
                                    <p class="mb-0 fw-semibold" style="font-size: 20px; color: #33b0f3">Kehadiran Hari Ini</p>
                                    <p class="mb-0" style="font-size: 14px">{{ $absents->tanggal_masuk->translatedFormat('D, d F Y') }}</p>
                                </div>
                                <div class="ms-auto">
                                    @if ($absents->status === 'Baik')
                                        <span class="btn status-sangat-baik" style="color: rgba(38, 81, 48, 0.842); background: #ffffff;border-color:rgba(38, 81, 48, 0.842); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                    @elseif($absents->status === 'Kurang')
                                        <span class="btn status-baik" style="color:  rgba(200, 202, 36, 0.881); background: #ffffff;border-color: rgba(200, 202, 36, 0.881); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                    @elseif($absents->status === 'Telat')
                                        <span class="btn status-kurang" style="color:rgba(211, 138, 35, 0.881); background: #ffffff;border-color: rgba(211, 138, 35, 0.881); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                    @else
                                        <span class="btn status-alpha" style="color: red; background: #ffffff; border-color: red; width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="row">
                                <div class="col-6" data-bs-toggle="modal" data-bs-target="#detail_absen_masuk_on">
                                    <div class="d-flex gap-3 align-items-center">
                                        <img src="{{ $absents->foto_masuk }}" class="rounded-circle" data-bs-toggle="dropdown" data-bs-display="static" style="width:44px; height:44px; object-fit: cover;border: 4px solid #33b0f3;">
                                        <div>
                                            <p class="mb-0 fw-semibold" style="font-size: 12px;color:#33b0f3">Absen Masuk</p>
                                            <h5 class="mb-0">{{ Carbon\Carbon::parse($absents->jam_masuk)->format('H:i') }} WIB</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 align-items-center mt-2">
                                        <div>
                                            <i class="fa-solid fa-location-dot fa-fw text-danger"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0" style="font-size: 18px;   display: -webkit-box;-webkit-line-clamp: 1; -webkit-box-orient: vertical;overflow: hidden;">{{ $absents->lokasi_masuk }}</p>
                                        </div>
                                    </div>
                                </div>
                                @if ($absents->foto_pulang && $absents->jam_pulang && $absents->lokasi_pulang)
                                    <div class="col-6" data-bs-toggle="modal" data-bs-target="#tes111">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div>
                                                <img src="{{ $absents->foto_pulang }}" class="rounded-circle" data-bs-toggle="dropdown" data-bs-display="static" style="width:44px; height:44px; object-fit: cover;border: 4px solid #33b0f3;">
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold" style="font-size: 12px;color:#33b0f3">Absen Pulang</p>
                                                <h5 class="mb-0">{{ Carbon\Carbon::parse($absents->jam_pulang)->format('H:i') }} WIB</h5>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-1 align-items-center mt-2">
                                            <div>
                                                <i class="fa-solid fa-location-dot fa-fw text-danger"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0" style="font-size: 18px;   display: -webkit-box;-webkit-line-clamp: 1; -webkit-box-orient: vertical;overflow: hidden;">{{ $absents->lokasi_pulang }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-6">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div>
                                                <div class="rounded-circle" style="border: 3px solid rgb(227, 227, 227);padding: 7px 11px 7px 11px;">
                                                    <i class="fa-light fa-user"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold" style="font-size: 12px;color:#33b0f3">Absen Pulang</p>
                                                <h5 class="mb-0">00:00 WIB</h5>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-1 align-items-center mt-2">
                                            <div>
                                                <i class="fa-solid fa-location-dot fa-fw text-danger"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0" style="font-size: 24px;">-------</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card rounded-4">
                        <div class="card-body">
                            <div class="d-flex gap-3 align-items-center p-1">
                                <div>
                                    <p class="mb-0 fw-semibold" style="font-size: 20px; color: #33b0f3">Kehadiran Hari Ini</p>
                                    <p class="mb-0" style="font-size: 14px;">----</p>
                                </div>
                                <div class="ms-auto">
                                    <span class="badge text-right" style=" background-color: #33b0f3; color: white; font-size: 18px">--</span>
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="row">
                                <div class="col-6">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="rounded-circle" style="border: 3px solid rgb(227, 227, 227);padding: 7px 11px 7px 11px;">
                                            <i class="fa-light fa-user"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-semibold" style="font-size: 12px;color:#33b0f3">Absen Datang</p>
                                            <h5 class="mb-0">00:00 WIB</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 align-items-center mt-2">
                                        <div>
                                            <i class="fa-solid fa-location-dot fa-fw text-danger"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0" style="font-size: 24px;">-------</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div>
                                            <div class="rounded-circle" style="border: 3px solid rgb(227, 227, 227);padding: 7px 11px 7px 11px;">
                                                <i class="fa-light fa-user"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-semibold" style="font-size: 12px;color:#33b0f3">Absen Pulang</p>
                                            <h5 class="mb-0">00:00 WIB</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 align-items-center mt-2">
                                        <div>
                                            <i class="fa-solid fa-location-dot fa-fw text-danger"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0" style="font-size: 24px;">-------</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            {{-- permit section --}}
            <div class="text-center " style="font-size: 16px">
                {{-- permit trigger modal form --}}
                <p class="fw-normal" style="color: 	#f4f0ec">Ingin ajukan izin?
                    <a data-bs-toggle="modal" data-bs-target="#permit" class="fst-italic" style="color:white;">Ajukan sekarang</a>
                </p>
            </div>
            {{-- notes --}}
            <div>
                <div class="todo2 p-4">
                    <div class="d-flex gap-3 align-items-center p-1 mb-2">
                        <div>
                            <h2 class="mb-0" style="font-size: 24px; color: white; font-weight: 600;">Catatan</h2>
                        </div>
                        {{-- link riwayat --}}
                        <div class="ms-auto">
                            <a href="/karyawan/riwayat-catatan" style="text-decoration: none">
                                <span class="text-right" style=" color:#ccedff; font-size: 14px">Lihat semua</span>
                            </a>
                        </div>
                    </div>
                    {{-- notes card --}}
                    @foreach ($notes as $note)
                        <div class="card rounded-5 mt-2" style=" background: white; border-color: transparent">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-auto me-auto">
                                        <p class="" style="color: #33b0f3; font-size: 22px;  display: -webkit-box; -webkit-line-clamp:1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $note->judulc }}</p>
                                    </div>
                                    {{-- <div class="col-auto">
                                        <a href="#"><i class="fa-light fa-pencil fa-sm" style="color: #33b0f3;"></i></a>
                                    </div> --}}
                                    <p class="" style="color: #848b93; font-size: 18px; margin-top: -18px; display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $note->deskripsic }}</p>
                                </div>
                                <div class="row">
                                    <div class="col-auto">
                                        <p class="mb-1" style=" color: #848b93; font-size: 14px; margin-left: -1px"><i class="fa-regular fa-clock-three" style="color: #bcd7f1"></i> {{ $note->jamc }}</p>
                                        <p class="mb-0" style="color: #848b93; font-size: 14px;"><i class="fa-regular fa-calendar-range " style="color: #bcd7f1"></i> {{ $note->tanggalc }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col align-items-end">
                            {{-- modal trigger --}}
                            <div style="margin-bottom: 20px">
                                <div class="" style="border: 6px solid #e9f0f8; padding: 4px; background-repeat: no-repeat; background-size: 35% 60%; background:#e9f0f8; border-top-left-radius: 26px; border-bottom-right-radius: 14px;position: absolute;
                                width: 100px;margin-top: -64px; margin-left: 208px; height: 44px">
                                    {{-- <span class="badge text-right" style=" background-color: #33b0f3; color: white; font-size: 18px">-</span> --}}
                                    <a data-bs-toggle="modal" data-bs-target="#notes-{{ $note->id }}" style="text-decoration: none; color: #33b0f3; margin-left: 16px">Detail</a>
                                </div>
                            </div>
                            {{-- button link --}}
                            <div style="margin-bottom: 20px">
                                <div class="" style=" padding: 10px; background-repeat: no-repeat; background-size: 35% 60%;  background:#33b0f3;border-top-left-radius: 26px; border-bottom-right-radius: 32px; position: absolute; width: 42px; margin-top: -64px; margin-left: 286px; height: 45px">
                                    {{-- <span class="badge text-right" style=" background-color: #33b0f3; color: white; font-size: 18px">-</span> --}}
                                    {{-- <input class="form-check-input" type="checkbox" value="" id="my-checkbox" style="width: 30px; height: 30px; border-radius: 50%">
                                <label class="form-check-label" for="flexCheckDefault"> --}}
                                    <a href="#" onclick="confirmMove('{{ $note->id }}')" style="color: white; margin-left: 4px">
                                        <i class="fa-regular fa-arrow-right fa-lg "></i>
                                        {{-- <i class="fa-light fa-circle-check fa-xl"></i> --}}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- trigger modal create notes --}}
            <span class="fa-stack fa-lg" style=" text-shadow: 0px 1px 4px rgba(0, 0, 0, 0.16);margin-left: 308px;
            margin-top: -28px;" data-bs-toggle="modal" data-bs-target="#tambahcatatan">
                <i class="fa-solid fa-circle fa-stack-2x" style="color: white;"></i>
                <i class="fa-solid fa-plus-large fa-xs fa-stack-1x fa-inverse" style="color: #33b0f3"></i>
            </span>
        </div>
        <br>
        <br>
        <br>
        <br>
    </div>
    {{-- alert pengajuan --}}

    {{-- gambar peta --}}
    <div class="position-absolute" style="top: 160px;z-index: 1; left: -20px">
        <img class="img-fluid" src="{{ asset('assets/images/surabaya.png') }}" style="opacity: 0.1;">
    </div>
@endsection

@push('scripts')
    <script>
        // Get the current date
        var today = new Date().toISOString().split('T')[0];

        // Set the min attribute of the date input to the current date
        document.getElementById('exampleFormControlInput1').setAttribute('min', today);
    </script>
    <script>
        // Confirm delete action using SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-note');

            deleteButtons.forEach(function(button) {
                button.addEventListener('click', function(event) {
                    event.preventDefault();

                    const deleteUrl = button.getAttribute('href');

                    swal.fire({
                        title: 'Apakah anda yakin?',
                        text: 'Anda tidak akan dapat memulihkan catatan ini!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DC143C',
                        confirmButtonText: 'Iya, hapus!',
                        cancelButtonText: 'Batal',
                        width: '360',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redirect to delete URL
                            window.location.href = deleteUrl;
                        }
                    });
                });
            });
        });
        document.getElementById('permitForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent form submission

            Swal.fire({
                title: 'Apakah anda yakin?',
                text: 'Apakah anda yakin ingin mengirimkan pengajuan?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Iya, kirim pengajuan!',
                cancelButtonColor: '#d33'
                confirmButtonColor: '#33b0f3',
                cancelButtonText: 'Batal',
                width: '294'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('permitForm').submit(); // Submit the form
                }
            });
        });

        function confirmMove(noteId) {
            Swal.fire({
                icon: 'warning',
                text: 'Apakah yakin ingin memindahkan?',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Iya, pindahkan',
                cancelButtonText: 'Batal',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the desired page
                    window.location.href = "/karyawan/riwayat-catatan/" + noteId + "/status-catatan/selesai";
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Your custom options
        });
    </script>
    {{-- day, month, years --}}
    <script>
        var date = new Date();
        var tahun = date.getFullYear();
        var bulan = date.getMonth();
        var tanggal = date.getDate();
        var hari = date.getDay();

        switch (hari) {
            case 0:
                hari = "Minggu";
                break;
            case 1:
                hari = "Senin";
                break;
            case 2:
                hari = "Selasa";
                break;
            case 3:
                hari = "Rabu";
                break;
            case 4:
                hari = "Kamis";
                break;
            case 5:
                hari = "Jum'at";
                break;
            case 6:
                hari = "Sabtu";
                break;
        }
        switch (bulan) {
            case 0:
                bulan = "Januari";
                break;
            case 1:
                bulan = "Februari";
                break;
            case 2:
                bulan = "Maret";
                break;
            case 3:
                bulan = "April";
                break;
            case 4:
                bulan = "Mei";
                break;
            case 5:
                bulan = "Juni";
                break;
            case 6:
                bulan = "Juli";
                break;
            case 7:
                bulan = "Agustus";
                break;
            case 8:
                bulan = "September";
                break;
            case 9:
                bulan = "Oktober";
                break;
            case 10:
                bulan = "November";
                break;
            case 11:
                bulan = "Desember";
                break;
        }
        var tampilTanggal = hari + ", " + tanggal + " " + bulan + " " + tahun;

        document.getElementById("tampil").innerHTML = tampilTanggal;
    </script>
    {{-- webcam cdn --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js" integrity="sha512-dQIiHSl2hr3NWKKLycPndtpbh5iaHLo6MwrXm7F0FM5e+kL2U16oE9uIwPHUl6fQBeCthiEuV/rzP3MiAB8Vfw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{-- getHours,Minutes,Second --}}
    <script>
        function getTimeNow() {
            var date = new Date();
            minutes = date.getMinutes();
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = date.getSeconds();
            seconds = seconds < 10 ? "0" + seconds : seconds;
            hours = date.getHours();
            hours = hours < 10 ? "0" + hours : hours;
            var current_time = hours + ":" + minutes + ":" + seconds;
            document.getElementById("p1").innerHTML = current_time;
        }

        setInterval(getTimeNow, 1000);
    </script>
    {{-- webcam capture --}}
    <script>
        // -------------------------------- FOR CHECK IN & CHECK OUT ABSENT ----------------------------------

        // Webcam.set({
        //     force_flash: false,
        //     width: window.innerWidth > 768 ? 720 : 320,
        //     height: window.innerWidth > 768 ? 420 : 240,
        //     image_format: 'jpeg',
        //     jpeg_quality: 100
        // });


        // Webcam.attach('#my_camera');
        Webcam.set({
            force_flash: false,
            width: 720,
            height: 420,
            image_format: 'jpeg',
            jpeg_quality: 100
        });

        Webcam.attach('#my_camera');

        function getLocationAndDate() {

            if (navigator.geolocation) {

                navigator.geolocation.getCurrentPosition(position => {
                    var latitude = position.coords.latitude;
                    var longitude = position.coords.longitude;

                    let url_preview = 'https://maps.google.com/maps?width=100%25&height=1000&hl=en&q=' + latitude + ',' + longitude + '&t=&z=14&ie=UTF8&iwloc=B&output=embed'

                    document.getElementById('map-preview').src = url_preview;

                    let url_history = 'https://maps.google.com/maps?width=100%25&height=1000&hl=en&q=' + latitude + ',' + longitude + '&t=&z=14&ie=UTF8&iwloc=B&output=embed'

                    document.getElementById('map-history').src = url_history;

                    // let url_masuk = 'https://maps.google.com/maps?width=100%25&height=1000&hl=en&q=' + latitude + ',' + longitude + '&t=&z=14&ie=UTF8&iwloc=B&output=embed'

                    // document.getElementById('map-masuk').src = url_masuk;

                    // let url_pulang = 'https://maps.google.com/maps?width=100%25&height=1000&hl=en&q=' + latitude + ',' + longitude + '&t=&z=14&ie=UTF8&iwloc=B&output=embed'

                    // document.getElementById('map-pulang').src = url_pulang;


                    $.get('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + latitude + '&lon=' + longitude, function(data) {
                        $('.address').text(data.display_name);
                        $('#address_input').val(data.display_name);
                    });

                    $('#latitude').val(latitude);
                    $('#longitude').val(longitude);

                }, error => {

                    alert(error);

                });

                var date = new Date();
                var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
                $('#current_day').text(days[date.getDay()]);
                var month = (date.getMonth() + 1).toString().padStart(2, '0');
                $('#current_date').text(date.getDate() + "/" + month + "/" + date.getFullYear());
                $('#tanggal_input').val(date.getFullYear() + "/" + (date.getMonth() + 1) + "/" + date.getDate());
                hours = date.getHours();
                minutes = date.getMinutes();
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = date.getSeconds();
                seconds = seconds < 10 ? "0" + seconds : seconds;
                $('#current_time').text(hours + ":" + minutes);
                $('#jam_input').val(hours + ":" + minutes);

            } else {
                alert("Not Supported");
            }

        }

        function take_snapshot() {
            Webcam.snap(function(data_uri) {
                $(".image-tag").val(data_uri);
                $('#preview_img').css('background-image', `url(${data_uri})`);
                $('#preview_img').css('display', 'block');
                document.querySelector('#snapshot_result_link').href = data_uri;
                document.querySelector('#snapshot_result').src = data_uri;
                document.querySelector('#snapshot_result_input').value = data_uri;
            });
        }
    </script>
    <script>
        function getStatus(hours, minutes) {
            var now = new Date();
            now.setHours(hours);
            now.setMinutes(minutes);

            var status = '';

            if (isBetween(now, '08:00', '09:00')) {
                status = 'Baik';
            } else if (isBetween(now, '09:01', '09:05')) {
                status = 'Kurang';
            } else if (isBetween(now, '09:06', '09:15')) {
                status = 'Telat';
            } else {
                status = 'Alpha';
            }

            return status;
        }

        function isBetween(time, start, end) {
            var startTime = new Date();
            var endTime = new Date();

            startTime.setHours(start.split(':')[0]);
            startTime.setMinutes(start.split(':')[1]);

            endTime.setHours(end.split(':')[0]);
            endTime.setMinutes(end.split(':')[1]);

            return time >= startTime && time <= endTime;
        }
    </script>
@endpush
