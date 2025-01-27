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
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <h4 class="mb-4">Tambah Peminjaman</h4>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="biaya_layanan" class="form-label">Pilih Ruangan</label>
                                <select onchange="onChangeRuangan(this)" name="ruangan" id="ruangan"
                                    class="form-select shadow-sm">
                                    <option value="">Pilih Ruangan</option>
                                    @foreach ($ruangan as $item)
                                        <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="tipe_peminjaman" style="display: none;" class="form-group mb-3">
                                <label for="tipe_peminjaman" class="form-label">Tipe Peminjaman</label>
                                <select onchange="onChangeRoomType(this)" name="tipe_peminjaman" id="select_tipe_peminjaman"
                                    class="form-select shadow-sm">
                                    <option value="">Pilih Tipe Peminjaman</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="fasilitas" class="form-label">Fasilitas</label>
                                <div id="fasilitas" class="form-control shadow-sm"
                                    style="min-height: 120px; overflow-y: auto; background-color: #f1f1f1; padding: 10px">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="price" class="form-label">Harga</label>
                                <input readonly type="text" class="form-control shadow-sm" name="price"
                                    id="harga" placeholder="">
                            </div>

                            <div class="form-group mb-3">
                                <label for="customer_name" class="form-label">Nama Customer</label>
                                <input type="text"
                                    class="form-control shadow-sm" name="customer_name" id="customer_name">
                            </div>

                            <div class="form-group mb-3">
                                <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                                <input required onchange="onChangeWaktuMulai(this)" type="datetime-local"
                                    class="form-control shadow-sm" name="waktu_mulai" id="waktu_mulai">
                            </div>
                            <div class="form-group mb-3">
                                <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                                <input required readonly type="datetime-local" class="form-control shadow-sm" name="waktu_selesai"
                                    id="waktu_selesai">
                            </div>



                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary shadow mt-4">Simpan</button>
                </div>
            </div>
        </form>


        <script>
            function numberWithCommas(x) {
                return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            const ruangan = @json($ruangan);
            const divTipePeminjaman = document.getElementById('tipe_peminjaman');
            const selectTipePeminjaman = document.getElementById('select_tipe_peminjaman');

            const fasilitas = document.getElementById('fasilitas');
            const harga = document.getElementById('harga');
            const waktuMulai = document.getElementById('waktu_mulai');
            const waktuSelesai = document.getElementById('waktu_selesai');

            let selectedRuangan = undefined
            let selectedRoomType = undefined

            const clearField = () => {
                fasilitas.innerHTML = '';
                harga.value = '';
                waktuMulai.value = '';
                waktuSelesai.value = '';
            }


            const onChangeRuangan = (e) => {

                clearField();

                const findRuangan = ruangan.find(item => item.id == e.value);
                selectedRuangan = findRuangan

                let options = '<option value="">Pilih Tipe Peminjaman</option>';
                findRuangan.room_types.forEach(element => {
                    options += `<option value="${element.id}">${element.type}</option>`;
                });

                selectTipePeminjaman.innerHTML = options;

                divTipePeminjaman.style.display = 'block';
            }

            const onChangeRoomType = (e) => {
                selectedRoomType = selectedRuangan.room_types.find(item => item.id == e.value);

                fasilitas.innerHTML = selectedRoomType.description;
                harga.value = numberWithCommas(parseInt(selectedRoomType.price).toString());


            }

            const onChangeWaktuMulai = (e) => {
                if (selectedRoomType) {
                    const duration = selectedRoomType.max_time;
                    
                    // max time is hours
                    const date = new Date(e.value);
                    const localOffset = date.getTimezoneOffset() * 60000;
                    const localDate = new Date(date.getTime() - localOffset);
                    localDate.setHours(localDate.getHours() + duration);
                    
                    const formattedDate = localDate.toISOString().slice(0, 16);
                    waktuSelesai.value = formattedDate;
                    
                }
            }
        </script>
    </div>
@endsection
