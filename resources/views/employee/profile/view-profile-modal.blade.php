<div class="modal" id="edit-profil" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
        <div class="modal-content p-2" style="border-radius: 28px">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 88px">Edit profil</h1>
            </div>
            <div class="modal-body">
                <form action="/karyawan/edit-profil" method="POST" id="editForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    <div class="mb-2">
                        <label for="name_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Nama</label>
                        <input type="text" class="form-control1" id="name_profile" name="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-2">
                        <label for="email_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Email</label>
                        <input type="text" class="form-control1" id="email_profile" name="email" value="{{ $user->email }}" required>
                    </div>
                    <div class="row">
                        <div class="col-5">
                            <div class="mb-2">
                                <label for="jabatan_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Jabatan</label>
                                <input type="text" class="form-control1" id="jabatan_profile" name="jabatan" value="{{ $user->jabatan }}" required>
                            </div>
                        </div>
                        <div class="col-7">
                            <div class="mb-2">
                                <label for="no_telp_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">No. Telepon</label>
                                <input type="text" class="form-control1" id="no_telp_profile" name="no_telp" value="{{ $user->no_telp }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-2">
                                <label for="tanggal_lahir_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Tanggal lahir</label>
                                <input type="text" class="form-control1" id="tanggal_lahir_profile" name="tanggal_lahir" value="{{ $user->tanggal_lahir }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-2">
                                <label for="jenis_kelamin_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Jenis kelamin</label>
                                <input type="text" class="form-control1" id="jenis_kelamin_profile" name="jenis_kelamin" value="{{ $user->jenis_kelamin }}"required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="alamat_profile" class="form-label" style="font-size:18px; color: #33b0f3; font-weight: 500">Alamat</label>
                        <textarea type="text" class="form-control1" id="alamat_profile" rows="2" name="alamat" value=""required>{{ $user->alamat }}</textarea>
                    </div>
                    <button type="submit" class="btn mt-4 mb-4" style="color: white; background: #33b0f3; width: 268px; margin-left: px; border-color: transparent">Edit</button>
                </form>
            </div>
        </div>
    </div>
</div>
