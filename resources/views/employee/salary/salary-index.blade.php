@extends('layouts.employee.app')
@section('styles')
    <style>
        th:nth-child(1) {
            position: sticky;
            left: -2px;
            background: white;
        }

        .dropdown-toggle-1::after {
            display: inline-block;
            margin-left: 44px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }

        .dropdown-toggle-2::after {
            display: inline-block;
            margin-left: 72px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }
    </style>
@endsection
@section('content')
    <div class="container p-4" style="margin-top: -66px">
        <div class="card" style="border-bottom-left-radius: 35px; border-bottom-right-radius: 35px; border-color: white ; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
            <div class="card-body" style="margin-top: 40px">
                <h3 class="text-center" style="color: #33b0f3; font-weight: 400">Riwayat Gaji</h3>
            </div>
        </div>
    </div>
    <div class="container p-2" style="margin-top: -12px;">
        <div class="row" style="margin-left: 4px">
            <div class="col-6">
                <div class="dropdown">
                    <button class="btn dropdown-toggle-1 text-start" style="background: white; border-color: #33b0f3; color: #33b0f3;  width: 160px" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Pilih tahun
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">2023</a></li>
                        <li><a class="dropdown-item" href="#">2022</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-6" style="margin-left: -10px">
                <div class="dropdown">
                    <button class="btn dropdown-toggle-2" style="background: white; border-color: #33b0f3; color: #33b0f3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Status
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Belum terbayar</a></li>
                        <li><a class="dropdown-item" href="#">Terbayar</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div style="margin-top: -2px; height: 620px;overflow-y: auto;overflow-x: hidden;">
        <div class="container p-4" style="margin-top: -10px">
            <a href="/karyawan/detail" style="text-decoration: none">
                <div class="card mb-3 rounded-5 p-1" style="background: white; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p style="color: black; font-weight: 500; font-size: 20px">Mei</p>
                            </div>
                            <div class="col-8 text-end">
                                <p class="badge" style="background:rgb(252, 220, 220); color: rgb(237, 80, 80); ">Belum terbayar</p>
                            </div>
                        </div>
                        <div class="row" style="margin-top: -10px;">
                            <div class="col-4">
                                <p style="color: #a8a7aa; font-size: 14px">2023-05-05</p>
                            </div>
                            <div class="col-8 text-end">
                                <p style="color: #a8a7aa; ">Rp. 0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            <a href="/karyawan/details" style="text-decoration: none">
                <div class="card mb-3 rounded-5 p-1" style="background: white; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p style="color: black; font-weight: 500; font-size: 20px">April</p>
                            </div>
                            <div class="col-8 text-end">
                                <p class="badge" style="background:rgb(185, 214, 185); color:  rgb(47, 150, 57); ">Terbayar</p>
                            </div>
                        </div>
                        <div class="row" style="margin-top: -10px;">
                            <div class="col-4">
                                <p style="color: #a8a7aa; font-size: 14px">2023-04-05</p>
                            </div>
                            <div class="col-8 text-end">
                                <p style="color: #a8a7aa; ">Rp. 19. 950. 000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            <a href="/karyawan/details" style="text-decoration: none">
                <div class="card mb-3 rounded-5 p-1" style="background: white; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p style="color: black; font-weight: 500; font-size: 20px">Maret</p>
                            </div>
                            <div class="col-8 text-end">
                                <p class="badge" style="background:rgb(185, 214, 185); color:  rgb(47, 150, 57); ">Terbayar</p>
                            </div>
                        </div>
                        <div class="row" style="margin-top: -10px;">
                            <div class="col-4">
                                <p style="color: #a8a7aa; font-size: 14px">2023-03-05</p>
                            </div>
                            <div class="col-8 text-end">
                                <p style="color: #a8a7aa; ">Rp. 18. 000. 000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            <a href="/karyawan/details" style="text-decoration: none">
                <div class="card mb-3 rounded-5 p-1" style="background: white; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p style="color: black; font-weight: 500; font-size: 20px">Februari</p>
                            </div>
                            <div class="col-8 text-end">
                                <p class="badge" style="background:rgb(185, 214, 185); color:  rgb(47, 150, 57); ">Terbayar</p>
                            </div>
                        </div>
                        <div class="row" style="margin-top: -10px;">
                            <div class="col-4">
                                <p style="color: #a8a7aa; font-size: 14px">2023-02-05</p>
                            </div>
                            <div class="col-8 text-end">
                                <p style="color: #a8a7aa; ">Rp. 17. 950. 000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
            <a href="/karyawan/details" style="text-decoration: none">
                <div class="card mb-3 rounded-5 p-1" style="background: white; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p style="color: black; font-weight: 500; font-size: 20px">Januari</p>
                            </div>
                            <div class="col-8 text-end">
                                <p class="badge" style="background:rgb(185, 214, 185); color:  rgb(47, 150, 57); ">Terbayar</p>
                            </div>
                        </div>
                        <div class="row" style="margin-top: -10px;">
                            <div class="col-4">
                                <p style="color: #a8a7aa; font-size: 14px">2023-01-05</p>
                            </div>
                            <div class="col-8 text-end">
                                <p style="color: #a8a7aa; ">Rp. 19. 000. 000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>

        </div>
    </div>
@endsection
