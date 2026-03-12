<div class="modal" id="aktivitas" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
        <div class="modal-content p-2" style="border-radius: 28px">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 60px">Tambah Aktivitas</h1>
            </div>
            <div class="modal-body">
                <form id="activityForm" action="/karyawan/tambah-aktivitas" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Judul</label>
                        <input type="text" class="form-control1" id="exampleFormControlInput1" name="judul" maxlength="30" required>
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500 ">Deskripsi</label>
                        <textarea class="form-control1" id="exampleFormControlTextarea1" rows="3" name="deskripsi" maxlength="200" required></textarea>
                    </div>
                    <h4 style="font-size:20px; color: #33b0f3; font-weight: 500 ">Status aktivitas</h4>
                    <div class="row mb-2">
                        <div class="col-3">
                            <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3 " name="status" id="inlineRadio1" value="0" required>
                            <label class="form-check-label" for="inlineRadio1"><i class="fa-duotone fa-bars-sort fa-xl" style="margin-left: -2px; margin-top: 16px; color: #33b0f3 "></i> </label>
                            <span style="margin-left:-6px;color: #33b0f3">Pekerjaan</span>
                        </div>
                        <div class="col-3">
                            <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3" name="status" id="inlineRadio1" value="1" required>
                            <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-list fa-xl" style="margin-left:-5px; margin-top: 16px; color: #33b0f3 "></i> </label>
                            <span style="margin-left:-8px;color: #33b0f3">Dikerjakan</span>
                        </div>
                        <div class="col-3">
                            <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3" name="status" id="inlineRadio1" value="2">
                            <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-calendar-clock fa-xl" style="margin-left: -8px; margin-top: 16px; color:#33b0f3"></i> </label>
                            <span style="margin-left:-1px;color:#33b0f3">Pending</span>
                        </div>
                        <div class="col-3">
                            <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%;  border-color:#33b0f3" name="status" id="inlineRadio1" value="3" required>
                            <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-memo-circle-check fa-xl" style="margin-left: -8px; margin-top: 16px; color:#33b0f3"></i> </label>
                            <span style="color:#33b0f3">Selesai</span>
                        </div>
                    </div>
                    <div class="row" style="margin-top:12px;">
                        <div class="col-6">
                            <div class="">
                                <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Tanggal</label>
                                <input type="date" class="form-control1" id="exampleFormControlInput1" name="tanggal" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="">
                                <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Jam</label>
                                <input type="time" class="form-control1" id="exampleFormControlInput1" name="jam" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn mt-4 mb-4" style="color: white; background: #33b0f3; width: 268px; margin-left: px; border-color: transparent">Tambah</button>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($all_activities as $activity)
    <div class="modal" id="aktivitas-edit-{{ $activity->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
            <div class="modal-content p-2" style="border-radius: 28px; width: 102%">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 72px">Edit Aktivitas</h1>
                </div>
                <div class="modal-body">
                    <form action="/karyawan/edit-aktivitas" method="POST" id="editForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $activity->id }}">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Judul</label>
                            <input type="text" class="form-control1" id="exampleFormControlInput1" name="judul" maxlength="30" value="{{ $activity->judul }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500 ">Deskripsi</label>
                            <textarea class="form-control1" id="exampleFormControlTextarea1" rows="3" name="deskripsi" maxlength="200" required>{{ $activity->deskripsi }}</textarea>
                        </div>
                        <h4 style="font-size:20px; color: #33b0f3; font-weight: 500 ">Status aktivitas</h4>
                        <div class="row mb-2">
                            <div class="col-3">
                                <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3 " name="status" id="inlineRadio1" value="0" {{ $activity->status == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="inlineRadio1"><i class="fa-duotone fa-bars-sort fa-xl" style="margin-left: -2px; margin-top: 16px; color: #33b0f3 "></i> </label>
                                <span style="margin-left:-6px;color: #33b0f3">Pekerjaan</span>
                            </div>
                            <div class="col-3">
                                <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3" name="status" id="inlineRadio1" value="1" {{ $activity->status == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-list fa-xl" style="margin-left: -4px; margin-top: 16px; color: #33b0f3"></i> </label>
                                <span style="margin-left:-8px;color: #33b0f3">Dikerjakan</span>
                            </div>
                            <div class="col-3">
                                <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%; border-color:#33b0f3" name="status" id="inlineRadio1" value="2" {{ $activity->status == 2 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-calendar-clock fa-xl" style="margin-left: -7px; margin-top: 16px; color:#33b0f3"></i> </label>
                                <span style="margin-left:-1px;color:#33b0f3">Pending</span>
                            </div>
                            <div class="col-3">
                                <input class="form-check-input" type="radio" style="width: 24px; height: 24px; border-radius: 50%;  border-color:#33b0f3" name="status" id="inlineRadio1" value="3" {{ $activity->status == 3 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="inlineRadio1"><i class="fa-light fa-memo-circle-check fa-xl" style="margin-left: -7px; margin-top: 16px; color:#33b0f3"></i> </label>
                                <span style="color:#33b0f3">Selesai</span>
                            </div>
                        </div>
                        <div class="row" style="margin-top:12px;">
                            <div class="col-6">
                                <div class="">
                                    <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Tanggal</label>
                                    <input type="date" class="form-control1" id="exampleFormControlInput1" name="tanggal" value="{{ $activity->tanggal }}" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="">
                                    <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Jam</label>
                                    <input type="time" class="form-control1" id="exampleFormControlInput1" name="jam" value="{{ $activity->jam }}" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn mt-4 mb-4" style="color: white; background: #33b0f3; width: 268px; margin-left: px; border-color: transparent">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach ($activities_status_pekerjaan as $activity)
    <div class="modal" id="pekerjaan-{{ $activity->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-3" style="">
            <div class="modal-content p-2" style="border-radius: 28px; border-color: transparent">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel" style="overflow-wrap: break-word; hyphens: auto">{{ $activity->judul }} </h3>
                </div>
                <div class="modal-body">
                    <p style="overflow-wrap: break-word; hyphens: auto"> {{ $activity->deskripsi }}</p>
                </div>
                <div class="modal-footer">
                    <div style="margin-right: 164px;">
                        <span> {{ $activity->tanggal }} . {{ $activity->jam }} </span>
                    </div>
                    <div style="margin-top: -44px">
                        {{-- <button type="button" class="btn delete-activity-btn" data-activity-id="{{ $activity->id }}" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)">
                        <i class="fa-solid fa-trash-can"></i>
                    </button> --}}
                        <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)" onclick="confirmDelete('{{ $activity->id }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                        <a data-bs-target="#aktivitas-edit-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none"> <button type="button" class="btn" style="color: white; background: #2E8B57; border-color: rgb(255, 255, 255);"><i class="fa-light fa-pencil"></i> </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach ($activities_status_dikerjakan as $activity)
    <div class="modal" id="dikerjakan-{{ $activity->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-3">
            <div class="modal-content p-2" style="border-radius: 28px; border-color: transparent;">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel" style="overflow-wrap: break-word; hyphens: auto">{{ $activity->judul }} </h3>
                </div>
                <div class="modal-body">
                    <p style="overflow-wrap: break-word; hyphens: auto"> {{ $activity->deskripsi }}</p>
                </div>
                <div class="modal-footer">
                    <div style="margin-right: 164px;">
                        <span> {{ $activity->tanggal }} . {{ $activity->jam }} </span>
                    </div>
                    <div style="margin-top: -34px">
                        {{-- <a href="/karyawan/aktivitas/hapus/{{ $activity->id }}" style="text-decoration: none">
                        <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)"><i class="fa-solid fa-trash-can"></i></button>
                    </a> --}}
                        <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)" onclick="confirmDelete('{{ $activity->id }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                        <a data-bs-target="#aktivitas-edit-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none"> <button type="button" class="btn" style="color: white; background: #2E8B57; border-color: rgb(255, 255, 255);"><i class="fa-light fa-pencil"></i> </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach ($activities_status_pending as $activity)
    <div class="modal" id="pending-{{ $activity->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-3">
            <div class="modal-content p-2" style="border-radius: 28px; border-color: transparent;">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel" style="overflow-wrap: break-word; hyphens: auto">{{ $activity->judul }} </h3>
                </div>
                <div class="modal-body">
                    <p style="overflow-wrap: break-word; hyphens: auto"> {{ $activity->deskripsi }}</p>
                </div>
                <div class="modal-footer">
                    <div style="margin-right: 164px;">
                        <span> {{ $activity->tanggal }} . {{ $activity->jam }} </span>
                    </div>
                    <div style="margin-top: -34px">
                        <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)" onclick="confirmDelete('{{ $activity->id }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                        <a data-bs-target="#aktivitas-edit-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none"> <button type="button" class="btn" style="color: white; background: #2E8B57; border-color: rgb(255, 255, 255);"><i class="fa-light fa-pencil"></i> </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach ($activities_status_selesai as $activity)
    <div class="modal" id="selesai-{{ $activity->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-3">
            <div class="modal-content p-2" style="border-radius: 28px; border-color: transparent;">
                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="exampleModalLabel" style="overflow-wrap: break-word; hyphens: auto">{{ $activity->judul }} </h3>
                </div>
                <div class="modal-body">
                    <p style="overflow-wrap: break-word; hyphens: auto"> {{ $activity->deskripsi }}</p>
                </div>
                <div class="modal-footer">
                    <div style="margin-right: 164px;">
                        <span> {{ $activity->tanggal }} . {{ $activity->jam }} </span>
                    </div>
                    <div style="margin-top: -34px">
                        <button type="button" class="btn" style="color: rgb(255, 255, 255); background: #DC143C; border-color: rgb(255, 255, 255)" onclick="confirmDelete('{{ $activity->id }}')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                        <a data-bs-target="#aktivitas-edit-{{ $activity->id }}" data-bs-toggle="modal" style="text-decoration: none"> <button type="button" class="btn" style="color: white; background: #2E8B57; border-color: rgb(255, 255, 255);"><i class="fa-light fa-pencil"></i> </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
