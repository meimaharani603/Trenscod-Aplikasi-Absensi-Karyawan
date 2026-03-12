@extends('layouts.employee.app')
@section('styles')
    <style>
        .day.active {
            background: #33b0f3;
            color: white;
        }

        .day {
            text-align: center;
            background: rgb(186, 208, 220);
            color: white;
            border-radius: 7px;
            padding: 8px;
        }

        .nav-pills .nav-link.active,
        .nav-pills .show>.nav-link {
            color: white;
            background-color: #33b0f3;
        }

        .nav-link {
            display: block;
            padding: var(--bs-nav-link-padding-y) var(--bs-nav-link-padding-x);
            font-size: var(--bs-nav-link-font-size);
            font-weight: var(--bs-nav-link-font-weight);
            color: #33b0f3;
            text-decoration: none;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, se-in-out;
        }


        .nav-tabs .nav-link.active {
            color: #33b0f3;
            background-color: var(--bs-nav-tabs-link-active-bg);
            bs-nav-tabs-link-active-
        }

        .form-control1 {
            display: block;
            width: 102%;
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

        .nav.nav-tabs button.nav-link {
            padding: 10px;
        }
    </style>
@endsection
@section('content')
    @include('employee.todo.todo-modal')
    <div class="container" style="background: white;margin-bottom: 192px;overflow-x: hidden;overflow-y: auto;">
        <div class="card" style="background: white">
            <div class="p-4 pb-0 fixed-top" style="z-index: 12; color: #33b0f3">
                <div class="row d-flex justify-content-center align-items-center g-0 mb-3">
                    <div class="col-4">
                        <a href="/karyawan/aktivitas/{{ now()->format('d/m/Y') }}" class="text-decoration-none" style="color: #33b0f3"><i class="fa-regular fa-circle-arrow-left fa-fw me-1"></i> {{ $previous_month }}</a>
                    </div>
                    <div class="col-4 text-center">
                        <h5 class="mb-0 fw-bold">{{ $current_month }} {{ $current_year }}</h5>
                    </div>
                    <div class="col-4 text-end">
                        <a href="/karyawan/aktivitas/{{ now()->format('d/m/Y') }}" class="text-decoration-none" style="color: #33b0f3">{{ $next_month }} <i class="fa-regular fa-circle-arrow-right fa-fw ms-1"></i></a>
                    </div>
                </div>
                <div style="background: white">
                    <div class="card-body ps-0 pe-0">
                        <section class="splide splide-days">
                            <div class="splide__track">
                                <ul class="splide__list">
                                    @foreach ($days as $day)
                                        <li class="splide__slide">
                                            <a href="/karyawan/aktivitas/{{ $day['number'] }}/{{ now()->format('m/Y') }}" class="text-decoration-none">
                                                <div class="day {{ $day['number'] == $current_day ? 'active' : '' }}">
                                                    <p class="mb-0 fw-semibold">{{ $day['number'] }}</p>
                                                    <p class="mb-0 fs-7">{{ $day['id'] }}</p>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="p-3" style="margin-top: -42px;">
        <nav>
            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-work-tab" data-bs-toggle="tab" data-bs-target="#nav-work" type="button" role="tab" aria-controls="nav-work" aria-selected="true"><i class="fa-duotone fa-bars-sort fa-xs"></i> <span style="font-size: 12px">Pekerjaan</span></button>
                <button class="nav-link" id="nav-todo-tab" data-bs-toggle="tab" data-bs-target="#nav-todo" type="button" role="tab" aria-controls="nav-todo" aria-selected="false"><i class="fa-light fa-list fa-xs"></i> <span style="font-size: 12px">Dikerjakan</span></button>
                <button class="nav-link" id="nav-pending-tab" data-bs-toggle="tab" data-bs-target="#nav-pending" type="button" role="tab" aria-controls="nav-pending" aria-selected="false"><i class="fa-light fa-calendar-clock fa-xs"></i> <span style="font-size: 12px">Pending</span></button>
                <button class="nav-link" id="nav-done-tab" data-bs-toggle="tab" data-bs-target="#nav-done" type="button" role="tab" aria-controls="nav-done" aria-selected="false"><i class="fa-light fa-memo-circle-check fa-xs"></i> <span style="font-size: 12px">Selesai</span></button>
            </div>
        </nav>

        <div class="tab-content" id="nav-tabContent" style="height: 600px;overflow-y: auto;overflow-x: hidden;padding-bottom: 90px;">
            <div class="tab-pane fade show active" id="nav-work" role="tabpanel" aria-labelledby="nav-work-tab" tabindex="0" style="outline: initial;">
                @foreach ($activities_status_pekerjaan as $activity)
                    <a data-bs-target="#pekerjaan-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none">
                        <div class="p-2">
                            <div class="card" style="border-bottom-left-radius: 35px;border-width:2px; border-bottom-right-radius: 32px; border-top-right-radius: 30px; background-color: white;box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px; border-color: rgb(147, 147, 147)">
                                <div class="card-body" style="">

                                    <div class="row" style="margin-bottom: -40px; margin-top: -10px;">
                                        <div class="col-auto me-auto">
                                            <p class="" style="color: #33b0f3; font-size: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $activity->judul }}</p>
                                            <p class="" style="color: #848b93; font-size: 18px; margin-top: -18px; display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $activity->deskripsi }}</p>
                                            <p class="" style="color: #848b93; margin-top: -2px; font-size: 12px">{{ $activity->tanggal }} . {{ $activity->jam }}</p>
                                        </div>
                                    </div>
                                    <div class="col align-items-end">
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/dikerjakan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 136px;  border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-list fa-lg" style="margin-left: 16px;color: white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pending">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute;width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500; margin-left: 192px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-calendar-clock fa-lg" style="margin-left: 16px;color: white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/selesai">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 16px; border-bottom-right-radius: 30px;position: absolute;width: 66px;margin-top: -23px; color: #33b0f3; font-weight: 500; margin-left: 242px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-memo-circle-check fa-lg" style="margin-left: 14px;color:white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="tab-pane fade" id="nav-todo" role="tabpanel" aria-labelledby="nav-todo-tab" tabindex="0" style="outline: initial;">
                @foreach ($activities_status_dikerjakan as $activity)
                    <a data-bs-target="#dikerjakan-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none">
                        <div class="p-2">
                            <div class="card" style="border-bottom-left-radius: 35px;border-width:2px; border-bottom-right-radius: 32px; border-top-right-radius: 30px; background-color: white; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;border-color: #33b0f3">
                                <div class="card-body">
                                    <div class="row" style="margin-bottom: -40px; margin-top: -10px;">
                                        <div class="col-auto me-auto">
                                            <p class="" style="color: #33b0f3; font-size: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $activity->judul }}</p>
                                            <p class="" style="color: #848b93; font-size: 18px; margin-top: -18px; display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $activity->deskripsi }}</p>
                                            <p class="" style="color: #848b93; margin-top: -2px; font-size: 12px">{{ $activity->tanggal }} . {{ $activity->jam }}</p>
                                        </div>
                                    </div>
                                    <div class="col align-items-end">
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pekerjaan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 132px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-duotone fa-bars-sort fa-lg" style="margin-left: 16px;color: #ffffff;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pending">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500; margin-left: 190px;border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-calendar-clock fa-lg" style="margin-left: 16px;color: white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/selesai">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 66px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 242px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-memo-circle-check fa-lg" style="margin-left: 16px;color:#ffffff;"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="tab-pane fade" id="nav-pending" role="tabpanel" aria-labelledby="nav-pending-tab" tabindex="0" style="outline: initial;">
                @foreach ($activities_status_pending as $activity)
                    <a data-bs-target="#pending-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none">
                        <div class="p-2">
                            <div class="card" style="border-bottom-left-radius: 35px;border-width:2px; border-bottom-right-radius: 32px; border-top-right-radius: 30px; background-color: white; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;border-color: rgb(219, 129, 40)">
                                <div class="card-body">
                                    <div class="row" style="margin-bottom: -40px; margin-top: -10px;">
                                        <div class="col-auto me-auto">
                                            <p class="" style="color: #33b0f3; font-size: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $activity->judul }}</p>
                                            <p class="" style="color: #848b93; font-size: 18px; margin-top: -18px; display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $activity->deskripsi }}</p>
                                            <p class="" style="color: #848b93; margin-top: -2px; font-size: 12px">{{ $activity->tanggal }} . {{ $activity->jam }}</p>
                                        </div>
                                    </div>
                                    <div class="col align-items-end">
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pekerjaan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 148px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-duotone fa-bars-sort fa-lg" style="margin-left: 16px;color: white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/dikerjakan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute;width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 194px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-list fa-lg" style="margin-left: 12px;color: #ffffff;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/selesai">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 66px;margin-top: -23px; color: #33b0f3; font-weight: 500; margin-left: 242px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-memo-circle-check fa-lg" style="margin-left: 16px;color:white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="tab-pane fade" id="nav-done" role="tabpanel" aria-labelledby="nav-done-tab" tabindex="0" style="outline: initial;">
                @foreach ($activities_status_selesai as $activity)
                    <a data-bs-target="#selesai-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none">
                        <div class="p-2">
                            <div class="card" style="border-bottom-left-radius: 35px;border-width:2px; border-bottom-right-radius: 32px; border-top-right-radius: 30px; background-color: white; box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px; border-color: green">
                                <div class="card-body">
                                    <div class="row" style="margin-bottom: -40px; margin-top: -10px;">
                                        <div class="col-auto me-auto">
                                            <p class="" style="color: #33b0f3; font-size: 24px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $activity->judul }}</p>
                                            <p class="" style="color: #848b93; font-size: 18px; margin-top: -18px; display: -webkit-box; -webkit-line-clamp:2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis">{{ $activity->deskripsi }}</p>
                                            <p class="" style="color: #848b93; margin-top: -2px; font-size: 12px">{{ $activity->tanggal }} . {{ $activity->jam }}</p>
                                        </div>
                                    </div>
                                    <div class="col align-items-end">
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pekerjaan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 148px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-duotone fa-bars-sort fa-lg" style="margin-left: 16px;color: white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/dikerjakan">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute;width: 84px;margin-top: -23px; color: #33b0f3; font-weight: 500;    margin-left: 194px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-list fa-lg" style="margin-left: 12px;color: #ffffff;"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <a href="/karyawan/aktivitas/{{ $activity->id }}/pindah-status/pending">
                                            <div style="margin-bottom: 20px; color: #33b0f3; font-weight: 500">
                                                <div class="" style="border: 0px solid #33b0f3; padding: 6px; background-repeat: no-repeat; background-size: 35% 60%; background:#33b0f3; border-top-left-radius: 20px; color: #33b0f3; font-weight: 500; border-bottom-right-radius: 30px;position: absolute; width: 66px;margin-top: -23px; color: #33b0f3; font-weight: 500; margin-left: 242px; border: solid 2px rgb(178, 213, 255);">
                                                    <i class="fa-light fa-calendar-clock fa-lg" style="margin-left: 16px;color:white;"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- create activity modal trigger --}}
    <div class="fixed-bottom">
        <a data-bs-toggle="modal" data-bs-target="#aktivitas">
            <span class="fa-stack fa-2x" style=" text-shadow: 0px 1px 4px rgba(0, 0, 0, 0.16);margin-left: 288px;margin-top: -278px;">
                <i class="fa-solid fa-circle fa-stack-2x" style="color: #33b0f3;"></i>
                <i class="fa-solid fa-plus-large fa-xs fa-stack-1x fa-inverse" style="color: white"></i>
            </span>
        </a>
    </div>
@endsection

@push('scripts')
    <script>
        var splide = new Splide('.splide.splide-days', {
            type: 'slide',
            perPage: 5,
            padding: '1rem',
            gap: '0.5rem',
            arrows: false,
            pagination: false
        });

        splide.mount();
        splide.go({{ $current_day - 3 }});

        var url = window.location.href;
        var anchor_link = url.substring(url.indexOf("#") + 1);
        $(".nav-link.active").removeClass("active");
        $("#" + anchor_link + "-tab").addClass("active");
        $(".tab-pane.show.active").removeClass("show active");
        $("#" + anchor_link).addClass("show active");
    </script>
    <script>
        document.getElementById('editForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting

            // Show SweetAlert confirmation message
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: 'Anda akan mengedit aktivitas.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Iya, edit aktivitas',
                cancelButtonText: 'Batal',
                width: '360',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If the user confirms, submit the form
                    document.getElementById('editForm').submit();
                }
            });
        });
    </script>
    <script>
        function confirmDelete(activityId) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: 'Anda tidak akan dapat memulihkan aktivitas ini!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC143C',
                cancelButtonColor: '#6C757D',
                confirmButtonText: 'Iya, hapus!',
                cancelButtonText: 'Batal',
                width: '360',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/karyawan/aktivitas/hapus/' + activityId;
                }
            });
        }
    </script>
@endpush
