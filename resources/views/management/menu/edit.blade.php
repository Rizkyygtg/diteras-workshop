<!-- resources/views/menu/index.blade.php -->

@extends('layouts.app')
@section('title')
    <title>Dikasir || Menu</title>
@endsection
@section('search')
    <a href="{{ route('menus.index') }}" style="text-decoration: none; margin-right: 5px">Menu / </a><span>Edit Menu</span>
@endsection

@section('content')
    <div class="col-xl container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Menu</h5>
                <small class="text-muted float-end">Dikasir</small>
            </div>
            <div class="card-body">

                <form action="{{ route('menus.update', ['menu' => $menu->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <!-- Your HTML code -->
                    <div class="d-flex align-items-start align-items-sm-center gap-4 mt-2">
                        <img src="{{ asset('/') }}dikasir/images/menus/{{ $menu->picture }}" alt="menu-picture"
                            class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" class="account-file-input"
                                    accept="image/png, image/jpeg" hidden name="picture" />
                            </label>
                            <p class="text-muted mb-0">Allowed JPG or PNG. Max size of 2 MB</p>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Nama Menu</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bx-food-menu"></i></span>
                            <input type="text" class="form-control" id="basic-icon-default-fullname"
                                placeholder="Nasi Goreng" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="name"
                                value="{{ old('name', $menu->name) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="basic-icon-default-company">Harga</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-company2" class="input-group-text"><i
                                    class="bx bx-dollar"></i></span>
                            <input type="number" id="basic-icon-default-company" class="form-control" placeholder="10000"
                                aria-label="ACME Inc." aria-describedby="basic-icon-default-company2" name="price"
                                value="{{ old('price', $menu->price) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Kategori Menu</label>
                        <select id="defaultSelect" class="form-select" name="category">
                            <option value="">Pilih Kategori Menu</option>
                            <option value="food" @if ($menu->category == 'food') selected @endif>Makanan</option>
                            <option value="drink" @if ($menu->category == 'drink') selected @endif>Minuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Tipe Menu</label>
                        <select id="type" class="form-select" name="type">
                            <option value="">Pilih Tipe Menu</option>
                            <option value="siap saji" @if ($menu->type == 'siap saji') selected @endif>Siap Saji</option>
                            <option value="pra pemesanan" @if ($menu->type == 'pra pemesanan') selected @endif>Pra Pemesanan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Status Menu</label>
                        <select id="defaultSelect" class="form-select" name="status">
                            <option value="">Pilih Status Menu</option>
                            <option value="available" @if ($menu->status == 'available') selected @endif>Tersedia</option>
                            <option value="not_available" @if ($menu->status == 'not_available') selected @endif>Tidak Tersedia
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Send</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Listen for the change event on the file input
            $('#upload').change(function() {
                var selectedFile = this.files[0];
                if (selectedFile) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#uploadedAvatar').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(selectedFile);
                }
            });
        });
    </script>
@endsection
