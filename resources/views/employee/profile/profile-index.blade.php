@extends('layouts.employee.app')
@section('styles')
@endsection
@section('content')
    <div class="card" style="border-color: #33b0f3; background: #33b0f3; margin-top: -8px; ">
        <div class="card-body" style="background:white">
            <div class="text-center" style="">
                <img src="{{ asset('assets/images/default.jpg') }}" class="" style=" border-radius: 50%; border: 14px solid #33b0f3;  width: 148px;height: 148px; margin-top: 28px; position: relative; z-index: 2;">
            </div>
            <br><br><br><br><br>
        </div>
    </div>
    <div class="card" style="margin-top: -182px; background: #33b0f3; border-top-right-radius: 48px; border-top-left-radius: 48px; border-color: transparent ">
        <div class="p-4 text-center" style="margin-top:34px">
            <p class="" style="font-size: 28px; font-weight: 500; color: white">{{ Auth::user()->name }}</p>
            <p class="" style="font-size: 18px; font-weight: 400; color:whitesmoke; margin-top: -14px">{{ Auth::user()->email }}</p>
        </div>
        <div class="card-body" style="">
            <div class="text-center " style="margin-top:-34px">
                <a href="/karyawan/informasi" style="text-decoration: none">
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button class="btn" type="button" style="background: white; color: #33b0f3">Detail Informasi</button>
                    </div>
                </a>
                <br><br><br>
            </div>
            <div class="container p-2" style="margin-top: -66px">
                <a href="/karyawan/pengajuan-riwayat" style="text-decoration: none">
                    <div class="card rounded-4" style="margin-top: 14px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                        <div class="card-body">
                            <div class="container text-center">
                                <div class="row align-items-start">
                                    <div class="col-2">
                                        <i class="fa-light fa-envelope-open-text fa-xl " style="color: #33b0f3"></i>
                                    </div>
                                    <div class="col-8 text-start" style=" margin-top:-4px; font-size:22px; color: #33b0f3">
                                        Riwayat Izin
                                    </div>
                                    <div class="col-2 text-end">
                                        <i class="fa-solid fa-angle-right" style="color: #33b0f3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="/karyawan/riwayat-catatan" style="text-decoration: none">
                    <div class="card rounded-4" style="margin-top: 14px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                        <div class="card-body">
                            <div class="container text-center">
                                <div class="row align-items-start">
                                    <div class="col-2">
                                        <i class="fa-light fa-memo-pad fa-xl " style="color: #33b0f3"></i>
                                    </div>
                                    <div class="col-8 text-start" style=" margin-top:-4px; font-size:22px; color: #33b0f3">
                                        Riwayat Catatan
                                    </div>
                                    <div class="col-2 text-end">
                                        <i class="fa-solid fa-angle-right" style="color: #33b0f3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="#" onclick="event.preventDefault(); logout();" style="text-decoration: none">
                    <div class="card rounded-4" style="margin-top: 14px; border-color: transparent; box-shadow: rgba(0, 0, 0, 0.1) 0px 10px 50px;">
                        <div class="card-body">
                            <div class="container text-center">
                                <div class="row align-items-start">
                                    <div class="col-2">
                                        <i class="fa-light fa-arrow-right-from-bracket fa-xl " style="color: #33b0f3"></i>
                                    </div>
                                    <div class="col-8 text-start" style=" margin-top:-4px; font-size:22px; color: #33b0f3">
                                        Keluar
                                    </div>
                                    <div class="col-2 text-end">
                                        <i class="fa-solid fa-angle-right" style="color: #33b0f3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <br><br><br><br><br>
    </div>
@endsection
@push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
@endpush
