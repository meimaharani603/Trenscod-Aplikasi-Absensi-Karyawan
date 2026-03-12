@extends('layouts.employee.app')
@section('styles')
    <style>
        th:nth-child(1) {
            position: sticky;
            left: -2px;
            background: #33b0f3;
        }

        td:nth-child(1) {
            position: sticky;
            left: -2px;
            background: #33b0f3;
        }

        .dropdown-toggle-1::after {
            display: inline-block;
            margin-left: 30px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }

        .dropdown-toggle-2::after {
            display: inline-block;
            margin-left: 26px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;

        }

        .dropdown-toggle-3::after {
            display: inline-block;
            margin-left: 26px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;

        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
@endsection
@section('content')
    <div class="container p-4 fixed-top" style="background: #33b0f3; border-bottom-right-radius: 30px; border-bottom-left-radius: 30px;">
        <div class="text-center" style="color: white;">
            <h2>Riwayat Absensi</h2>
            <span>Trenscod By Burningroom Technology</span>
        </div>
    </div>
    <div style="background-color: white;">
        <div class="position-relative">
            <div class="p-2" style="margin-top: 118px">
                <div class="card mt-2" style=" height: 624px;overflow-y: auto;overflow-x: hidden; border-color: transparent">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead style="background: #33b0f3; color: white">
                                    <tr>
                                        <th scope="col">Tgl</th>
                                        <th scope="col" style="padding-right: 20px; padding-left: 20px; white-space: nowrap;overflow: hidden;">Foto Masuk</th>
                                        <th scope="col" style="padding-right: 20px; padding-left: 20px; white-space: nowrap; overflow: hidden;">Jam masuk</th>
                                        <th scope="col" style="padding-right: 88px; padding-left: 88px; white-space: nowrap; overflow: hidden;">Lokasi masuk</th>
                                        <th scope="col" style="padding-right: 30px; padding-left: 30px;">Status</th>
                                        <th scope="col" style="padding-right: 20px; padding-left: 20px; white-space: nowrap; overflow: hidden;">Foto pulang</th>
                                        <th scope="col" style="padding-right: 20px; padding-left: 20px; white-space: nowrap; overflow: hidden;">Jam pulang</th>
                                        <th scope="col" style="padding-right: 88px; padding-left: 88px; white-space: nowrap; overflow: hidden;">Lokasi pulang</th>
                                        <th scope="col" style="padding-right: 26px; padding-left: 26px;">Lembur</th>
                                        <th scope="col" style="padding-right: 130px; padding-left: 130px;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($absents)
                                        <tr>
                                            <td scope="row" style="color: #33b0f3; background: white; font-weight: 800">{{ $absents->tanggal_masuk->format('d') }}</td>
                                            <td class="text-center">
                                                <a href="{{ $absents->foto_masuk }} " data-fancybox>
                                                    <img src="{{ $absents->foto_masuk }}" style="width: 50px;height: 50px;">
                                                </a>
                                            </td>
                                            <td class="text-center">{{ Carbon\Carbon::parse($absents->jam_masuk)->format('H:i') }}</td>
                                            <td style="">{{ $absents->lokasi_masuk }}</td>
                                            <td class="text-center">
                                                @if ($absents->status === 'Baik')
                                                    <span class="btn status-sangat-baik" style="color: rgba(38, 81, 48, 0.842); background: #ffffff;border-color:rgba(38, 81, 48, 0.842); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                                @elseif($absents->status === 'Kurang')
                                                    <span class="btn status-baik" style="color:  rgba(200, 202, 36, 0.881); background: #ffffff;border-color: rgba(200, 202, 36, 0.881); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                                @elseif($absents->status === 'Telat')
                                                    <span class="btn status-kurang" style="color:rgba(211, 138, 35, 0.881); background: #ffffff;border-color: rgba(211, 138, 35, 0.881); width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                                @else
                                                    <span class="btn status-alpha" style="color: red; background: #ffffff; border-color: red; width: 80px; font-weight: 700; height: 32px; font-size: 14px">{{ $absents->status }}</span>
                                                @endif
                                            </td>
                                            @if ($absents->foto_pulang && $absents->jam_pulang && $absents->lokasi_pulang)
                                                <td class="text-center">
                                                    <a href="{{ $absents->foto_pulang }} " data-fancybox>
                                                        <img src="{{ $absents->foto_pulang }}" style="width: 50px;height: 50px;">
                                                    </a>
                                                </td>
                                                <td class="text-center">{{ Carbon\Carbon::parse($absents->jam_pulang)->format('H:i') }}</td>
                                                <td style="">{{ $absents->lokasi_pulang }}</td>
                                                <td class="text-center">-</td>
                                                <td style="font-weight: 600; overflow-wrap: break-word;" class="text-center">-</td>
                                        </tr>
                                    @else
                                        <td scope="row" style="color: #33b0f3; background: white; font-weight: 800"></td>
                                        <td class="text-center"></td>
                                        <td class="text-center"></td>
                                        <td style=""></td>
                                        <td class="text-center"></td>
                                        <td style="font-weight: 600; overflow-wrap: break-word;"></td>
                                        </tr>
                                    @endif
                                @else
                                    <tr>
                                        <td scope="row" style="color: #33b0f3; background: white; font-weight: 800"></td>
                                        <td class="text-center">
                                        </td>
                                        <td class="text-center"></td>
                                        <td style=""></td>
                                        <td scope="row" style="color: #33b0f3; background: white; font-weight: 800"></td>
                                        <td class="text-center"></td>
                                        <td class="text-center"></td>
                                        <td style=""></td>
                                        <td class="text-center"></td>
                                        <td style="font-weight: 600; overflow-wrap: break-word;"></td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
        </div>
    </div>

@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <script>
        Fancybox.bind("[data-fancybox]", {});
    </script>
@endpush
