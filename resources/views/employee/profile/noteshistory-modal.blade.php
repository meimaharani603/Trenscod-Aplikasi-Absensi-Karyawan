    {{-- modal detail notes --}}
    @foreach ($notes as $note)
        <div class="modal fade" id="notes-{{ $note->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-md p-3">
                <div class="modal-content " style="border-radius: 28px">
                    <div class="modal-header">
                        <h3 class="modal-title fs-5" id="exampleModalLabel" style="">{{ $note->judulc }} </h3>
                    </div>
                    <div class="modal-body">
                        <p style="overflow-wrap: break-word; hyphens: auto">{{ $note->deskripsic }}</p>
                    </div>
                    <div class="modal-footer">
                        <div style="margin-right: 178px;">
                            <span> {{ $note->tanggalc }} - {{ $note->jamc }} </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @foreach ($all_notes as $note)
        <div class="modal" id="catatan-edit-{{ $note->id }}" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-md modal-dialog-centered p-4">
                <div class="modal-content p-2" style="border-radius: 28px">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel" style="color: #33b0f3; margin-left: 96px">Edit Catatan</h1>
                    </div>
                    <div class="modal-body">
                        <form action="/karyawan/edit-riwayat-catatan" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $note->id }}">
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500">Judul</label>
                                <input type="text" class="form-control1" name="judulc" id="judulc" maxlength="33" value="{{ $note->judulc }}">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label" style="font-size:20px; color: #33b0f3; font-weight: 500 ">Deskripsi</label>
                                <textarea class="form-control1" name="deskripsic" id="deskripsi" rows="3" maxlength="200">{{ $note->deskripsic }}</textarea>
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
