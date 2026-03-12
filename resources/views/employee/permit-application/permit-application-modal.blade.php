@foreach ($permits as $permit)
    <div class="modal fade" id="detail-{{ $permit->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  p-3">
            <div class="modal-content" style="border-radius: 28px">
                <div class="modal-header">
                    <h1 class="modal-title" id="exampleModalLabel" style="color: #33b0f3; margin-left: 88px; font-size: px">Detail izin</h1>
                </div>
                <div class="modal-body">
                    <div class="card mb-3 rounded-4" style=" border-color: transparent; box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;">
                        <div class="card-body">
                            <span style="color: #D6D7DD">Pengajuan :</span>
                            <p style="font-size: 20px">{{ $permit->keterangan }}</p>
                            <span style="color: #D6D7DD">Keterangan :</span>
                            <p style="font-size: 20px">{{ $permit->pengajuan }}</p>
                            <span style="color: #D6D7DD">Status :</span>
                            <p style="font-size: 20px">{{ $permit->status }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="card rounded-4" style=" border-color: transparent; box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px; height: 84px">
                                <div class="card-body">
                                    <span style="color: #D6D7DD">Mulai</span>
                                    <p style="font-size: 20px">{{ $permit->tanggal_mulai->format('Y-m-d') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="card rounded-4" style=" border-color: transparent; box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px; height: 84px">
                                <div class="card-body">
                                    <span style="color: #D6D7DD">Sampai</span>
                                    <p style="font-size: 20px">{{ $permit->tanggal_akhir }}</p>
                                </div>
                            </div>
                        </div>
                        @if ($permit->foto)
                            <div class="card text-center mt-4" style=" border-color: transparent; box-shadow: rgba(17, 17, 26, 0.1) 0px 0px 16px;">
                                <div class="card-body">
                                    <div>
                                        <a href="{{ $permit->foto }} " data-fancybox>
                                            <img src="{{ asset('images/' . $permit->foto) }}" alt="Foto" style="width: 50px;height: 50px;">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                        @endif
                    </div>
                </div>
                <div class="modal-footer" style="justify-content: center;">
                    <button type="button" class="btn" style="color: white; background: red; width: 156px" onclick="confirmDelete('{{ $permit->id }}')">
                        Batalkan Izin
                    </button>
                </div>
            </div>
        </div>
    </div>
@endforeach
