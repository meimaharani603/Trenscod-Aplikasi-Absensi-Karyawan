<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>Trenscode | Riwayat Catatan</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-iscon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
    {{-- FONT AWESOME ICONS --}}
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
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

<body style="user-select: none; background: #f1f3f5">
    @include('employee.profile.noteshistory-modal')
    <div class="container p-4 fixed-top" style="background: #33b0f3; border-bottom-right-radius: 30px; border-bottom-left-radius: 30px;">
        <div class="text-center" style="color: white;">
            <h2>Riwayat Catatan</h2>
            <span>Trenscod By Burningroom Technology</span>
        </div>
    </div>
    <div class="container p-4 " style="margin-top: 104px;">
        <form action="/karyawan/riwayat-catatan" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari catatan..." style="height:44px; border-color: transparent; border-top-left-radius: 14px; border-bottom-left-radius: 14px  " value="{{ $search }}">
                <button type="submit" class="btn" style="color: white; background: #33b0f3; border-color: transparent; border-top-right-radius: 14px; border-bottom-right-radius: 14px"><i class="fa-regular fa-magnifying-glass"></i></button>
            </div>
        </form>
        @if ($notes->isEmpty())
        @else
            @foreach ($notes as $note)
                <div class="card rounded-4 mb-3" data-bs-toggle="modal" data-bs-target="#notes-{{ $note->id }}" style="border-color: transparent">
                    <div class="card-body">
                        <h6 style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 24px; color: rgb(15, 13, 13)">{{ $note->judulc }}</h6>
                        <p style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; color: #bcbcbd">{{ $note->deskripsic }}</p>
                        <span style="color: #d2dade">{{ $note->tanggalc }} . {{ $note->jamc }}</span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>
