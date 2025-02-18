<!-- resources/views/menu/index.blade.php -->

@extends('layouts.app')
@section('title')
    Menu
@endsection
@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data Menu</span>
@endsection

@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Menu</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-menu">
                    Tambah Menu
                </button>
            </div>
            <!-- Additional content related to "Data Menu" goes here -->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="display" style="min-width: 845px">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                {{-- <th>Tipe Menu</th> --}}
                                <th>Harga Jual</th>
                                {{-- <th>Harga Beli</th> --}}
                                <th>Status Stok</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category }}</td>
                                    <td>{{ number_format($item->harga_jual) }}</td>
                                    {{-- <td>{{ number_format($item->harga_beli) }}</td> --}}
                                    <td>{{ $item->stock }}</td>
                                    <td>
                                        <img style="height: 50px" class="rounded"
                                            src="{{ asset('/uploads/images/menus/') . '/' . $item->picture }}"
                                            alt="" srcset="">
                                    </td>
                                    <td>
                                        <a href="{{ route('menus.edit', ['menu' => $item->id]) }}"
                                            class="btn btn-sm btn-primary"><i class="bx bx-pencil"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#delete-menu" data-id="{{ $item->id }}">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga Jual</th>
                                {{-- <th>Harga Beli</th> --}}
                                <th>Status Stok</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="tambah-menu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Tambah Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formConfirmation" action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Nama</label>
                                    <input type="text" class="form-control" id="basic-default-fullname"
                                        placeholder="Masukkan disini" name="name" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Harga Jual</label>
                                    <input type="number" class="form-control" id="basic-default-fullname"
                                        placeholder="Masukkan disini" name="harga_jual" />
                                </div>
                                {{-- <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Harga Beli</label>
                                    <input type="number" class="form-control" id="basic-default-fullname"
                                        placeholder="Masukkan disini" name="harga_beli" />
                                </div> --}}

                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Stock</label>
                                    <input type="number" class="form-control" id="basic-default-fullname"
                                        placeholder="Masukkan disini" name="stock" />
                                </div>

                                <div class="mb-3">
                                    <label for="defaultSelect" class="form-label">Kategori</label>
                                    <select id="defaultSelect" class="form-select" name="category">
                                        <option value="">Kategori</option>
                                        <option value="coffee">Coffee</option>
                                        <option value="milk">Milk</option>
                                        <option value="non coffee">Non Coffee</option>
                                        <option value="pastry">Pastry</option>
                                        <option value="rice">Rice</option>
                                        <option value="indomie">Indomie</option>
                                        <option value="noodle kolagen">Noodle Kolagen</option>
                                        <option value="noodle mala">Noodle Mala</option>
                                        <option value="noodle chili oil">Noodle Chili Oil</option>
                                        <option value="snack">Snack</option>

                                    </select>
                                </div>
                                <div class="input-group">
                                    <label class="input-group-text" for="inputGroupFile01">Upload</label>
                                    <input type="file" required accept="image/*" class="form-control"
                                        id="inputGroupFile01" name="picture" />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="delete-menu" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <h6 class="m-3">Apakah kamu yakin ingin menghapus menu ini ?</h6>
                        <form id="delete-menu-form" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" id="menuIdToDelete" value="" name="id">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-danger"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Yes, Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.getElementById('formConfirmation').addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Data',
                text: "Apakah kamu yakin ingin menambah data ini ?",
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

        $(document).ready(function() {
            $('#delete-menu').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var menuId = button.data('id'); // Extract data-id attribute from the clicked button
                $('#menuIdToDelete').val(menuId); // Set the value of the hidden input
                // Dynamically set the action URL of the form
                var formAction = "{{ route('menus.destroy', ['menu' => ':menuId']) }}";
                formAction = formAction.replace(':menuId', menuId);
                $('#delete-menu-form').attr('action', formAction);
            });
        });
    </script>
@endsection
