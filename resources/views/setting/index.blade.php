@extends('layouts.app')
@section('title')
    Setting
@endsection


@section('style')
@endsection


@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Setting</span>
@endsection

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <form id="formConfirmation" action="{{ route('setting.update') }}" method="POST">
                    @csrf
                    <div class="row">
                        <h4 class="mb-4">Pengaturan</h4>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="biaya_layanan" class="form-label">Biaya Layanan</label>
                                <input type="number" class="form-control shadow-sm" name="biaya_layanan" id="biaya_layanan"
                                    placeholder="Contoh: 5000" value="{{ $pengaturan->biaya_layanan }}">

                            </div>
                            <div class="form-group mb-3">
                                <label for="biaya_kurir_1" class="form-label">Biaya Kurir 1 - 2 Menu</label>
                                <input type="number" class="form-control shadow-sm" id="biaya_kurir_1" name="biaya_kurir_1"
                                    placeholder="Contoh: 5000" value="{{ $pengaturan->biaya_kurir_1 }}">

                            </div>
                            <div class="form-group mb-3">
                                <label for="biaya_kurir_3" class="form-label">Biaya Kurir 3 - 4 Menu</label>
                                <input type="number" class="form-control shadow-sm" id="biaya_kurir_3" name="biaya_kurir_3"
                                    placeholder="Contoh: 5000" value="{{ $pengaturan->biaya_kurir_3 }}">

                            </div>
                            <div class="form-group mb-3">
                                <label for="biaya_kurir_5" class="form-label">Biaya Kurir 5 - 9 Menu</label>
                                <input type="number" class="form-control shadow-sm" id="biaya_kurir_5" name="biaya_kurir_5"
                                    placeholder="Contoh: 5000" value="{{ $pengaturan->biaya_kurir_5 }}">

                            </div>
                            <div class="form-group mb-3">
                                <label for="biaya_kurir_10" class="form-label">Biaya Kurir Lebih dari 10 Menu</label>
                                <input type="number" class="form-control shadow-sm" id="biaya_kurir_10"
                                    name="biaya_kurir_10" placeholder="Contoh: 5000"
                                    value="{{ $pengaturan->biaya_kurir_10 }}">

                            </div>
                            <div class="col-md-12">
                                <h6 class="mb-4">Pembagian Keuntungan</h6>
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="form-group mb-3 col-md-6">
                                            <label for="profit1" class="form-label fw-bold">Diteras (%)</label>
                                            <input type="number" class="form-control shadow-sm" id="profit1"
                                                name="keuntungan_diteras" placeholder="Contoh: 7"
                                                value="{{ $pengaturan->keuntungan_diteras }}" required>
                                            {{-- <small class="text-muted">Jika JTI Merch 2, maka JTI Nova akan 8</small> --}}
                                        </div>
                                        <div class="form-group mb-3 col-md-6">
                                            <label for="profit2" class="form-label fw-bold">JTI Nova (%)</label>
                                            <input type="number" class="form-control shadow-sm" id="profit2"
                                                name="keuntungan_jtinova" placeholder="Contoh: 3"
                                                value="{{ $pengaturan->keuntungan_jtinova }}" required>
                                            {{-- <small class="text-muted">Jika JTI Nova 8, maka JTI Merch akan 2</small> --}}
                                        </div>
                                    </div>
                                    <small class="text-danger">* Total persentase kedua nilai harus berjumlah 10</small>
                                </div>

                                <button type="submit" class="btn btn-primary shadow">Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <script>
            document.getElementById('formConfirmation').addEventListener('submit', function(event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Data',
                    text: "Apakah kamu yakin ingin menyimpan data ini ?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, simpan!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Loading...',
                            html: 'Please wait...',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        this.submit();
                    }
                });
            });
        </script>
    </div>
@endsection
