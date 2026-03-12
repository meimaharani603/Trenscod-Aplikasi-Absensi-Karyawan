{{-- detail attendance --}}
@if ($absents)
    <div class="modal fade" id="detail_absen_masuk_on" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered p-4 ">
            <div class="modal-content rounded-5">
                <div class="modal-body">
                    <h3 class="text-center" style="color: #33b0f3; font-weight: 600;">Absen Masuk</h3>
                    <div class="card text-center rounded-4" style="border-color: transparent; background: hsla(217, 100%, 50%, 1);background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                        <div class="card-body">
                            <a href="{{ $absents->foto_masuk }}" data-fancybox>
                                <img src="{{ $absents->foto_masuk }}" class="rounded-4" style="width: 90px;height: 90px;object-fit: cover;object-position: center; margin-top: 20px;">
                            </a>
                            <p class="mt-3" style="font-size: 20px; color: rgb(255, 255, 255); font-weight: 500; line-height: 24px">{{ Auth::user()->name }}</p>
                            @if ($absents->status === 'Baik')
                                <span class="btn status-sangat-baik" style="color: rgba(38, 81, 48, 0.842); background: #ffffff; width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">{{ $absents->status }}</span>
                            @elseif($absents->status === 'Kurang')
                                <span class="btn status-baik" style="color:  rgba(200, 202, 36, 0.881); background: #ffffff; width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">{{ $absents->status }}</span>
                            @elseif($absents->status === 'Telat')
                                <span class="btn status-kurang" style="color:rgba(211, 138, 35, 0.881); background: #ffffff; width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">{{ $absents->status }}</span>
                            @else
                                <span class="btn status-alpha" style="color: red; background: #ffffff;  width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">{{ $absents->status }}</span>
                            @endif
                        </div>
                        <br>
                        <br>
                        <br>
                        <br>
                    </div>
                    <div class="card" style="border-top-left-radius: 30px;border-top-right-radius: 30px; border-color: white; margin-top: -100px">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">HARI</p>
                                        <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ $absents->tanggal_masuk->translatedFormat('D') }}</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">TANGGAL</p>
                                        <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ $absents->tanggal_masuk->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">JAM</p>
                                        <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ Carbon\Carbon::parse($absents->jam_masuk)->format('H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-2 text-center">
                                    <i class="fa-solid fa-location-dot fa-fw text-danger fa-lg"></i>
                                </div>
                                <div class="col-10">
                                    <p>{{ $absents->lokasi_masuk }}</p>
                                    <iframe class="map-history" src="https://maps.google.com/maps?width=100%25&height=1000&hl=en&q={{ $absents->latitude_masuk }},{{ $absents->longitude_pulang }}&t=&z=14&ie=UTF8&iwloc=B&output=embed" width="100%" height="1000" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src=""></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($absents->foto_pulang && $absents->jam_pulang && $absents->lokasi_pulang)
        <div class="modal fade" id="tes111" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered p-4">
                <div class="modal-content rounded-5">
                    <div class="modal-body ">
                        <h3 class="text-center" style="color: #33b0f3; font-weight: 600; margin-top: -14px">Absen Pulang</h3>
                        <div class="card text-center rounded-4" style="border-color: transparent; background: hsla(217, 100%, 50%, 1);background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                            <div class="card-body">
                                <a href="{{ $absents->foto_pulang }}" data-fancybox>
                                    <img src="{{ $absents->foto_pulang }}" class="rounded-4" style="width: 90px;height: 90px;object-fit: cover;object-position: center; margin-top: 20px;">
                                </a>
                                <p class="mt-3" style="font-size: 20px; color: rgb(255, 255, 255); font-weight: 500; line-height: 24px">{{ Auth::user()->name }}</p>
                                @if ($absents->status === 'Baik')
                                    <span class="btn status-sangat-baik" style="color: rgba(38, 81, 48, 0.842); background: #ffffff;border-color:rgba(38, 81, 48, 0.842); width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">Baik</span>
                                @elseif($absents->status === 'Kurang')
                                    <span class="btn status-baik" style="color:  rgba(200, 202, 36, 0.881); background: #ffffff;border-color: rgba(200, 202, 36, 0.881); width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">Kurang</span>
                                @elseif($absents->status === 'Telat')
                                    <span class="btn status-kurang" style="color:rgba(211, 138, 35, 0.881); background: #ffffff;border-color: rgba(211, 138, 35, 0.881); width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">Telat</span>
                                @else
                                    <span class="btn status-alpha" style="color: red; background: #ffffff; border-color: red; width: 66px; font-weight: 700; height: 28px; font-size: 12px; margin-top: -4px">Alpha</span>
                                @endif
                            </div>
                            <br>
                            <br>
                            <br>
                            <br>
                        </div>
                        <div class="card" style="border-top-left-radius: 30px;border-top-right-radius: 30px; border-color: white; margin-top: -100px">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <div class="text-center">
                                            <p style="color: #D6D7DD;">HARI</p>
                                            <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ $absents->tanggal_pulang->translatedFormat('D') }}</p>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="text-center">
                                            <p style="color: #D6D7DD;">TANGGAL</p>
                                            <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ $absents->tanggal_pulang->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="text-center">
                                            <p style="color: #D6D7DD;">JAM</p>
                                            <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px">{{ Carbon\Carbon::parse($absents->jam_pulang)->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-2 text-center">
                                        <i class="fa-solid fa-location-dot fa-fw text-danger fa-lg"></i>
                                    </div>
                                    <div class="col-10">
                                        <p>{{ $absents->lokasi_pulang }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered p-4">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="card text-center" style="border-color: transparent; background: hsla(217, 100%, 50%, 1);background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@else
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered p-4">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="card text-center" style="border-color: transparent; background: hsla(217, 100%, 50%, 1);background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                    </div>
                    <div class="card-body">
                        <a href="" data-fancybox>
                            <img src="" class="rounded-4" style="width: 90px;height: 90px;object-fit: cover;object-position: center; margin-top: 20px;">
                        </a>
                        <p class="mt-3" style="font-size: 20px; color: rgb(255, 255, 255); font-weight: 500; line-height: 24px">{{ Auth::user()->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered p-4">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="card text-center" style="border-color: transparent; background: hsla(217, 100%, 50%, 1);background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%);background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                        <div class="card-body">
                            <a href="" data-fancybox>
                                <img src="" class="rounded-4" style="width: 90px;height: 90px;object-fit: cover;object-position: center; margin-top: 20px;">
                            </a>
                            <p class="mt-3" style="font-size: 20px; color: rgb(255, 255, 255); font-weight: 500; line-height: 24px">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <div class="card" style="border-top-left-radius: 30px;border-top-right-radius: 30px; border-color: white; margin-top: -100px">
                        <div class="card-body">
                            <div class="col">
                                <div class="text-center">
                                    <p style="color: #D6D7DD;">HARI</p>
                                    <p id="" style="font-weight:700;color: #33b0f3; font-size: 18px"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif


{{-- modal map --}}
<div class="modal fade" id="modalMap" tabindex="-1" aria-labelledby="modalMap" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            {{-- show map  --}}
            <div class="modal-header">
                <h5 class="modal-title" style="color: #33b0f3">Map Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div style="width: 100%; height: 100%" class="position-relative">
                    <iframe class="map" id="map-preview" width="100%" height="1000" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src=""></iframe>
                </div>
            </div>
            {{-- next / refresh  --}}
            <div class="modal-footer" style="justify-content: center;">
                <div>
                    <button id="attendanceButton" type="button" class="btn" onclick="getLocationAndDate()" style="color: #33b0f3; background:white; border-color: #33b0f3; font-weight: 600; width: 142px; height:48px  ">Muat ulang</button>
                    <button type="button" class="btn" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#absent" style="color: white; background:#33b0f3; border-color: #33b0f3; font-weight: 600; width: 142px; height:48px; margin-left: 8px ">Tentukan lokasi</button>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- capture image --}}
<div class="modal fade" id="absent" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-body position-relative p-0 overflow-hidden">
                <div class="position-absolute overflow-hidden" style="left: -555px;">
                    <div id="my_camera" class="w-100 overflow-hidden"></div>
                </div>
                <div class="position-absolute overflow-hidden" style="left: 142px;bottom: 38px;">
                    <div class="bg-secondary p-4" style="width: 100px;height: 100px;border-radius: 30%;">
                        <input type="button" class="bg-white w-100 h-100 rounded-circle" onClick="take_snapshot()" data-bs-toggle="modal" data-bs-target="#check_photo">
                        <input type="hidden" name="image" class="image-tag">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- capture, preview, capture image --}}
<div class="modal fade" id="check_photo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content">
            <div class="w-100 h-100" id="preview_img" style="display:none; z-index: 999; background-position: center; background-repeat: no-repeat; background-size: cover">
                <img class="w-100" id="preview_img" alt="">
            </div>
            <div class="position-absolute overflow-hidden" style="left: 128px;bottom: 70px;z-index: 99999999999999;">
                <button class="btn" data-bs-toggle="modal" data-bs-target="#absent" style="color: white; background:#33b0f3; border-radius: 28% ; width: 54px; height: 50px"><i class="fa-regular fa-arrow-rotate-left" style="font-size: 18px"></i></button>
                <button class="btn" data-bs-toggle="modal" data-bs-target="#absent_result_modal" style="color: white; background:#33b0f3; border-radius: 28% ; width: 54px; height: 50px; margin-left: 10px"><i class="fa-solid fa-check-double" style="font-size: 18px"></i></button>
            </div>
        </div>
    </div>
</div>
{{-- result image, address, time --}}
<div class="modal fade" id="absent_result_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="absent_result_modal" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                {{-- <button type="button" data-bs-toggle="modal" data-bs-target="#check_photo" aria-label="Close">/</button> --}}
                <i class="fa-regular fa-arrow-left" style="color: #33b0f3; " data-bs-toggle="modal" data-bs-target="#check_photo"></i>
                <h5 class="modal-title" style="color: #33b0f3;margin-right: 110px">Hasil Absensi</h5>
            </div>
            <div class="modal-body p-0">
                <form action="/karyawan/absensi" method="POST">
                    @csrf
                    <div class="text-center p-4" style="background: hsla(217, 100%, 50%, 1); background: linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, rgb(98, 173, 181) 100%); background: -moz-linear-gradient(90deg, hsla(217, 100%, 50%, 1) 0%, hsla(186, 100%, 69%, 1) 100%); background: -webkit-linear-gradient(90deg, hsla(200, 89%, 58%, 1) 0%, hsla(186, 100%, 69%, 1) 100%);">
                        <a id="snapshot_result_link" data-fancybox>
                            <img id="snapshot_result" class="rounded-4" style="width: 90px;height: 90px;object-fit: cover;object-position: center; margin-top: 20px;">
                        </a>
                        <input type="text" id="snapshot_result_input" name="foto" hidden>
                        <p class="mt-2" style="font-size: 20px; color: white; font-weight: 500; line-height: 24px">{{ Auth::user()->name }}</p>
                        <div class="mb-4">
                            {{-- <span class="badge" style="background:rgb(255, 250, 159); color: rgb(190, 179, 25); font-weight: 400;  font-size: 12px">{{ $absents->status }}</span>
                        <input type="text" name="status" hidden> --}}
                        </div>
                        <br>
                        <br>
                    </div>
                    <div class="card mt-2" style="border-color: white">
                        <div class="card-body" style=" background: #ffffff; margin-top:-78px; border-top-left-radius: 28px; border-top-right-radius: 28px;">
                            <div class="row mt-4">
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">HARI</p>
                                        <p id="current_day" style="font-weight:700; color: #33b0f3; font-size: 18px"></p>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">TANGGAL</p>
                                        <p id="current_date" style="font-weight:700; color: #33b0f3; font-size: 18px"></p>
                                        <input type="text" id="tanggal_input" name="tanggal" hidden>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="text-center">
                                        <p style="color: #D6D7DD;">WAKTU</p>
                                        <p id="current_time" style="font-weight:700; color: #33b0f3; font-size: 18px"></p>
                                        <input type="time" id="jam_input" name="jam" hidden>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-1 align-items-center mt-2">
                                <div style="margin-top: -28px">
                                    <i class="fa-solid fa-location-dot fa-fw" style="color: red"></i>
                                </div>
                                <div>
                                    {{-- <p class="mb-0" style="font-size: 12px;">Jl. Panjang Jiwo Gg.4 No. 17..</p> --}}
                                    <p class="address mb-0" style="font-size: 18px;"></p>
                                    <input type="text" id="address_input" name="lokasi" hidden>
                                    <input type="text" id="latitude" name="latitude" hidden>
                                    <input type="text" id="longitude" name="longitude" hidden>
                                </div>
                            </div>
                        </div>
                        <div style="width: 100%; height: 100%" class="position-relative">
                            {{-- <h1 class="position-absolute address" style="top: 71px; left: 17px; color: white;background: #33b0f3"></h1> --}}
                            <iframe class="map-history" id="map-history" width="100%" height="1000" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src=""></iframe>
                        </div>
                    </div>
                    <div class="card fixed-bottom" style="border-color: white">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary" style="background: #33b0f3; color: white; margin-left: 48px; margin-bottom: 0px; margin-top: 0px; width: 252px; border-color: transparent">Simpan absensi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- form permit --}}
<div class="modal fade" id="permit" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
        <div class="modal-content p-2" style="border-radius: 28px">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 44px">Tambah Pengajuan</h1>
            </div>
            <div class="modal-body ">
                <form action="/karyawan/pengajuan" method="POST" id="permitForm" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="sel1" class="mb-2" style="font-size:20px; color: #33b0f3; font-weight: 500">Jenis izin</label>
                        {{-- <select class="form-control1" type="text" name="keterangan" required style="color: #848b93"> --}}
                        <select class="form-select form-select-lg form-control1 mb-3" type="text" name="keterangan" aria-label=".form-select-lg example" required>
                            <option disabled selected data-content="<span class='badge badge-success'>Pilih salah satu</span>">Pilih salah satu</option>
                            <option>Sakit</option>
                            <option>Izin</option>
                            <option>Cuti</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="mb-2" style="font-size:20px; color: #33b0f3; font-weight: 500">Mulai </label>
                                <input type="date" name="tmulai" class="form-control1 mb-2" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="mb-2" style="font-size:20px; color: #33b0f3; font-weight: 500">Sampai </label>
                                <input type="date" name="takhir" class="form-control1" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="mb-2" style="font-size:20px; color: #33b0f3; font-weight: 500">Keterangan</label>
                        <textarea class="form-control1" name="pengajuan" id="deskripsi" rows="3" maxlength="100" maxlength="20"required></textarea>
                        {{-- <input type="text" name="pengajuan" class="form-control1"> --}}
                    </div>
                    <div class="form-group">
                        <label class="mb-2" style="font-size:20px; color: #33b0f3; font-weight: 500">Foto</label>
                        <input type="file" name="foto" class="form-control1" accept="image/*">
                    </div>

                    <button type="submit" class="btn mt-3" style="color: white; background: #33b0f3; width: 268px; margin-left: 0px;">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- form note --}}
<div class="modal" id="tambahcatatan" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
        <div class="modal-content p-2" style="border-radius: 28px">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 60px">Tambah Catatan</h1>
            </div>
            <div class="modal-body">
                <form action="/karyawan/tambah-catatan" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Judul</label>
                        <input type="text" class="form-control1" name="judulc" id="judulc" maxlength="33" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500 ">Deskripsi</label>
                        <textarea class="form-control1" name="deskripsic" id="deskripsi" rows="3" maxlength="200" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="">
                                <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Tanggal</label>
                                <input type="date" name="tanggalc" class="form-control1" id="exampleFormControlInput1" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="">
                                <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Jam</label>
                                <input type="time" name="jamc" class="form-control1" id="exampleFormControlInput1" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn mt-4 mb-4" style="color: white; background: #33b0f3; width: 268px; margin-left: -2px; border-color: transparent">Tambah</button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- modal form edit notes --}}
@foreach ($all_notes as $note)
    <div class="modal" id="catatan-edit-{{ $note->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
            <div class="modal-content p-2" style="border-radius: 28px">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 96px">Edit Catatan</h1>
                </div>
                <div class="modal-body">
                    <form action="/karyawan/edit-catatan" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $note->id }}">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Judul</label>
                            <input type="text" class="form-control1" name="judulc" id="judulc" maxlength="33" value="{{ $note->judulc }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500 ">Deskripsi</label>
                            <textarea class="form-control1" name="deskripsic" id="deskripsi" rows="3" maxlength="100" required>{{ $note->deskripsic }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="">
                                    <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Tanggal</label>
                                    <input type="date" name="tanggalc" class="form-control1" id="exampleFormControlInput1" value="{{ $note->tanggalc }}">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Jam</label>
                                    <input type="time" name="jamc" class="form-control1" id="exampleFormControlInput1" value="{{ $note->jamc }}">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn mt-4 mb-4" style="color: white; background: #33b0f3; width: 300px; margin-left: -2px; border-color: transparent">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
{{-- detailnotes --}}
@foreach ($notes as $note)
    <div class="modal fade" id="notes-{{ $note->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-md p-3">
            <div class="modal-content" style="border-radius: 28px">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel" style="overflow-wrap: break-word;">{{ $note->judulc }} </h3>
                </div>
                <div class="modal-body">
                    <p style="overflow-wrap: break-word; hyphens: auto">{{ $note->deskripsic }}</p>
                </div>
                <div class="modal-footer">
                    <div style="margin-right: 178px;">
                        <span> {{ $note->tanggalc }} - {{ $note->jamc }} </span>
                    </div>
                    <div style="margin-top: -34px">
                        <a href="/karyawan/beranda/hapus-catatann/{{ $note->id }}" class="delete-note" style="text-decoration: none">
                            <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)"><i class="fa-solid fa-trash-can"></i></button>
                        </a>
                        <a data-bs-target="#catatan-edit-{{ $note->id }}" data-bs-toggle="modal" style="text-decoration: none"> <button type="button" class="btn" style="color: white; background: #2E8B57; border-color: rgb(255, 255, 255);"><i class="fa-light fa-pencil"></i> </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
