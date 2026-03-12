<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>Riwayat Pengajuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    {{-- FONT AWESOME ICONS --}}
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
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
            margin-left: 88px;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }

        .fancybox__container {
            z-index: 999999999999999999999999 !important;
        }

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: 0.255em;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
            color: white;
        }
    </style>
</head>

<body style="background: #33b0f3 margin: auto;max-width: 100vw;width: 640px; user-select: none; overflow: hidden">
    @include('employee.permit-application.permit-application-modal')
    <div class="card" style="border-top-left-radius: 0px;border-top-right-radius: 0px;border-bottom-left-radius: 0px;border-bottom-right-radius: 0px;border-color: transparent;background: #33b0f3;color: white;">
        <div class="card-header mt-2">
            <div class="row">
                <div class="col-2 text-center">
                    <a href="/karyawan/profil" style="text-decoration: none"><i class="fa-regular fa-arrow-left-long fa-2xl" style="color: white"></i></a>
                </div>
                <div class="col-10" style="margin-top: -2px">
                    <h3 class="" style="margin-left:42px">RIWAYAT IZIN</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="p-4" style="margin-top:20px">
        <form action="/karyawan/pengajuan-riwayat" method="GET" class="mb-3">
            <div class="input-group" style="width: 260px">
                <input type="text" name="search" class="form-control" placeholder="Cari pengajuan..." style="    height: 44px;
                border-top-left-radius: 14px;
                border-bottom-left-radius: 14px;
                border-color: #33b0f3;
                margin-top: -28px;" value="{{ $search }}">
                <button type="submit" class="btn" style="    color: white;
                background: #33b0f3;
                border-color: #33b0f3;
                border-top-right-radius: 14px;
                border-bottom-right-radius: 14px;
                margin-top: -28px;"><i class="fa-regular fa-magnifying-glass"></i></button>
            </div>
        </form>
        <div class="dropdown text-end">
            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="    background: #33b0f3;
            margin-top: -104px;
            border-color: transparent;
            height: 46px;
            border-bottom-left-radius: 14px;
            margin-left: 266px;
            border-bottom-right-radius: 14px;
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;">
                <i class="fa-regular fa-filter-list fa-lg" style="color: white"></i>
            </button>
            <ul class="dropdown-menu p-2">
                <form method="GET" action="/karyawan/pengajuan-riwayat">
                    <li>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status" class="form-control">
                                <option value="">Semua</option>
                                <option value="Menunggu" {{ Request::get('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Ditolak" {{ Request::get('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="Disetujui" {{ Request::get('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                            </select>
                        </div>
                    </li>
                    <li>
                        <div class="form-group">
                            <label for="start_date" class="mb-1">Tanggal mulai:</label>
                            <input id="start_date" type="date" name="start_date" value="{{ Request::get('start_date') }}" class="form-control">
                        </div>
                    </li>
                    <li>
                        <div class="form-group">
                            <label for="end_date" class="mb-1">Sampai tanggal:</label>
                            <input id="end_date" type="date" name="end_date" value="{{ Request::get('end_date') }}" class="form-control">
                        </div>
                    </li>
                    <li>
                        <button type="submit" class="btn mt-3 mb-2 text-center" style="width: 86px; margin-left: 36px; color: #33b0f3; background: white; border-color: #33b0f3">Filter</button>
                    </li>
                </form>
            </ul>
        </div>
    </div>
    <div class="p-4" style="margin-top: -60px">
        <div style="background-color: white;">
            <div class="position-relative">
                <div class="" style="">
                    @if ($permits->isEmpty())
                        <div class="table-responsive">
                            <table class="table text-center">
                                <thead style="background: #33b0f3; color: white">
                                    <tr>
                                        <th scope="col" style="padding-right: 8px; padding-left: 8px;">Mulai</th>
                                        <th scope="col" style="padding-right: 30px; padding-left: 30px;">Sampai</th>
                                        <th scope="col" style="padding-right: 38px; padding-left: 38px;">Pengajuan</th>
                                        <th scope="col" style="padding-right: 66px; padding-left: 66px; white-space: nowrap; overflow: hidden">Keterangan</th>
                                        <th scope="col" style="padding-right: 40px; padding-left: 40px;">Status</th>
                                        <th scope="col" style="padding-right: 40px; padding-left: 40px;">Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td scope="row" style="color: #33b0f3; background: white; font-weight: 800">-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td class="text-start"></td>
                                        <td style="font-weight: 600">-</td>
                                        <td>-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table text-center">
                                <thead style="background: #33b0f3; color: white">
                                    <tr>
                                        <th scope="col" style="padding-right: 8px; padding-left: 8px;">Mulai</th>
                                        <th scope="col" style="padding-right: 30px; padding-left: 30px;">Sampai</th>
                                        <th scope="col" style="padding-right: 38px; padding-left: 38px;">Pengajuan</th>
                                        <th scope="col" style="padding-right: 66px; padding-left: 66px; white-space: nowrap; overflow: hidden">Keterangan</th>
                                        <th scope="col" style="padding-right: 40px; padding-left: 40px;">Status</th>
                                        <th scope="col" style="padding-right: 40px; padding-left: 40px;">Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permits as $permit)
                                        <tr data-bs-toggle="modal" data-bs-target="#detail-{{ $permit->id }}">
                                            <td scope="row" style="color: #33b0f3; background: white; font-weight: 800">{{ $permit->tanggal_mulai->format('d') }}</td>
                                            <td>{{ $permit->tanggal_akhir }}</td>
                                            <td>{{ $permit->keterangan }}</td>
                                            <td class="text-start">{{ $permit->pengajuan }}</td>
                                            <td style="font-weight: 600">
                                                @if ($permit->status === 'Disetujui')
                                                    <p style="color: green">{{ $permit->status }}</p>
                                                @elseif($permit->status === 'Menunggu')
                                                    <p style="color: #dcdc7f">{{ $permit->status }}</p>
                                                @else
                                                    <p style="color: red">{{ $permit->status }}</p>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($permit->foto)
                                                    <img src="{{ asset('images/' . $permit->foto) }}" alt="Foto" style="width: 50px;height: 50px;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <a href="/karyawan/unduh-data-izin" style="text-decoration: transparent">
            <div class="card fixed-bottom" style="bottom: -4px; background: white; border-color: transparent">
                <div class="card-footer" style="background: white">
                    <div class="d-grid gap-2 col-6 mx-auto">
                        <button class="btn" type="button" style="background: #33b0f3; color: white; border-color: #33b0f3; font-weight: 600; height: 42px; font-size: 18px">UNDUH RIWAYAT</button>
                    </div>
                </div>
            </div>
        </a>
    </div>
    </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Your custom options
        });
    </script>
    <script>
        function confirmDelete(permitId) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: 'Anda tidak akan dapat memulihkan pengajuan ini!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC143C',
                cancelButtonColor: '#6C757D',
                confirmButtonText: 'Iya, hapus!',
                cancelButtonText: 'Batal',
                width: '360',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/karyawan/pengajuan-riwayat/hapus-pengajuan/' + permitId;
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</body>

</html>
