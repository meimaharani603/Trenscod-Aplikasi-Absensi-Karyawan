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
    <title>Slip gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    {{-- FONT AWESOME ICONS --}}
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.3.0/css/all.css">
    <script src="https://site-assets.fontawesome.com/releases/v6.3.0/js/all.js" data-auto-add-css="false" data-auto-replace-svg="false"></script>
    <style>
        .print-area {
            display: none;
        }

        @media print {

            /* Sets print view with media query */


            body * {
                display: none;
            }

            /* Sets body and elements in it to not display */

            .print-area,
            .print-area * {
                display: block;
            }

            /* Sets print area element and all its content to display */
        }
    </style>
</head>

<body style="background: #33b0f3; user-select: none;">
    <aside>
        <div class="card fixed-top" style="background: #33b0f3; border-color:transparent; border-bottom-left-radius: 48px; border-bottom-right-radius: 48px; margin-top: -4px;">
            <div class="" style="margin-left: 24px; margin-top: 26px; margin-bottom: 6px">
                <a href="/karyawan/gaji">
                    <p class="fa-light fa-angle-left fa-xl " style="color: #ffffff; "></p>
                </a>
                <p class="text-white " style="font-size: 28px; margin-left: 122px; margin-top: -40px; ">SLIP GAJI</p>
            </div>
            <div style="margin-top: -26px">
                <div class="p-4">
                    <img src="{{ asset('assets/images/logob.png') }}" style=" margin-left: -2px; height: 68px; width: 68px; margin-top: -12px" class="text-start">
                </div>
                <div class="p-2" style="margin-left:94px; margin-top: -102px; margin-bottom: -6px">
                    <p class="" style="color: white; font-size: 18px">Trenscod | Burningroom Technology</p>
                    <p style="color: #c1ecfe; margin-top: -20px; font-size: 20px;">Jl. abc 123 Surabaya </p>
                    <p style="color: #c1ecfe; margin-top: -20px">082-22222-37900</p>
                </div>
            </div>

        </div>

        <div class="card" style="background: white; border-top-left-radius: 48px; border-top-right-radius: 48px; margin-top: 182px">
            <div class="card-body">
                <div class="container" style="padding: 2px; margin-top: -2px;">
                    <div class="card p-2 rounded-5" style=" border-color: transparent; box-shadow: #33b0f3 0px 0px 0px 0px, #33b0f3 0px 0px 0px 1px; background: rgb(255, 255, 255); ">
                        <div class="row mt-2" style="margin-left:2px ">
                            <div class="col-3 mt-" style="color:#999999; font-weight:400; font-size: 18px; ">
                                Nama
                            </div>
                            <div class="col-9 mb-2 mt-" style="font-weight:400; font-size: 18px; margin-left: -14px">
                                : {{ Auth::user()->name }}
                            </div>
                            <div class="col-5" style="color:#999999; font-weight:; font-size: 18px;">
                                Jabatan
                            </div>
                            <div class="col-7  mb-2" style="font-weight:; font-size: 18px;  display: -webkit-box;
                            -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; margin-left: -74px">
                                : {{ Auth::user()->jabatan }}
                            </div>
                            <div class="col-3" style="color:#999999; font-weight:; font-size: 18px;">
                                Alamat
                            </div>
                            :
                            <div class="col-9 mb-2" style="font-weight:; font-size: 18px; margin-left: -6px">
                                <span> {{ Auth::user()->alamat }}</span>
                            </div>
                            <div class="col-5" style="color:#999999; font-weight:; font-size: 18px;">
                                Telepon
                            </div>
                            <div class="col-7 mb-2" style="font-weight:; font-size: 18px; margin-left: -74px">
                                : {{ Auth::user()->no_telp }}
                            </div>
                            <div class="col-5" style="color:#999999; font-weight:; font-size: 18px; ">
                                Periode
                            </div>
                            <div class="col-7 mb-2" style="font-weight:; font-size: 18px; margin-left: -74px">
                                : 05/04/2023
                            </div>
                            <div class="col-5" style="color:#999999; font-weight:; font-size: 18px;">
                                Status
                            </div>
                            <div class="col-7" style="font-weight:; font-size: 18px; margin-left: -74px">
                                : <p class="badge" style="background:rgb(185, 214, 185); color: rgb(47, 150, 57);
                                 ">Terbayar</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="" style="margin-top:20px">
                    <h1 class="p-3">PENERIMAAN</h1>
                    <div class="card rounded-5" style="box-shadow: #d3d6da 2px 6px 6px; border-color: transparent; margin-top: -18px; box-shadow: #33b0f3 0px 0px 0px 0px, #33b0f3 0px 0px 0px 1px;">
                        <div class="card-body">
                            <div class="row justify-content-center mt-2 ">
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Gaji Pokok
                                </div>
                                <div class="col-6 mb-2 text-end" style="font-weight:400;">
                                    Rp. 28. 000. 000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Tunjangan
                                </div>
                                <div class="col-6 mb-2 text-end" style="font-weight:400;">
                                    Rp. 200.000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Uang Makan
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 100.000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Uang Bensin
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 100.000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Lembur (0) jam
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 0
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Tunj. Kesehatan
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 40.000
                                </div>
                                <hr class="mb-" style="border-top: 2px solid #33b0f3; width: 342px; margin-left:0px ">
                                <div class="col-6" style="color:#999999; font-weight:680">
                                    Sub total
                                </div>
                                <div class="col-6 text-end mb-" style="font-weight:680;">
                                    Rp. 28.440.000
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="" style="margin-top:20px">
                    <h1 class="p-3 ">POTONGAN</h1>
                    <div class="card rounded-5" style="box-shadow: #33b0f3 0px 0px 0px 0px, #33b0f3 0px 0px 0px 1px; border-color: transparent; margin-top: -18px">
                        <div class="card-body">
                            <div class="row justify-content-center mt-2 ">
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Absensi
                                </div>
                                <div class="col-6 mb-2 text-end" style="font-weight:400;">
                                    Rp. 400. 000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Telat (0) kali
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 0
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Pinjaman
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 5. 000. 000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Potongan lain-lainnya
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 6. 000. 000
                                </div>
                                <hr class="mb-" style="border-top: 2px solid #33b0f3; width: 342px; margin-left:0px ">
                                <div class="col-6" style="color:#999999; font-weight:680">
                                    Sub total
                                </div>
                                <div class="col-6 text-end mb-" style="font-weight:680;">
                                    Rp. 12. 540. 000
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- Total gaji --}}
                <div class="" style="margin-top:26px">
                    <div class="card rounded-5" style="box-shadow: #33b0f3 0px 0px 0px 0px, #33b0f3 0px 0px 0px 1px; border-color: transparent">
                        <div class="card-body ">
                            <div class="row justify-content-center mt-2">
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Penerimaan
                                </div>
                                <div class="col-6 text-end mb-2" style="font-weight:400;">
                                    Rp. 28. 440. 000
                                </div>
                                <div class="col-6" style="color:#999999; font-weight:400">
                                    Potongan
                                </div>
                                <div class="col-6 text-end   mb-2" style="font-weight:400;">
                                    Rp. 12. 540. 000
                                </div>


                                <hr class="mb-" style="border-top: 2px solid #33b0f3; width: 342px; margin-left:0px ">
                                <div class="col-6" style="color:#999999; font-weight:680">
                                    Total Terima gaji
                                </div>
                                <div class="col-6 text-end mb-4" style="font-weight:680; font-size: ">
                                    Rp. 15. 900. 000
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button id="printBtn" class="btn mb-2" style="color: white; background: #33b0f3; width: 306px; font-size: 24px; margin-left: 36px"><i class="fa-light fa-file-arrow-down fa-" style="color: #ffffff;"></i> Unduh slip gaji</button>
        </div>
    </aside>
    <div class="print-area">
        <div style="position: relative; z-index: 1;">
            <img src="{{ asset('assets/images/invoice.png') }}" alt="" style="width: 700px">
        </div>
    </div>


    <script type="text/javascript">
        document.getElementById('printBtn').addEventListener('click', () => {
            window.print()
        });
        // Prints area to which class was assigned only
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
</body>

</html>
