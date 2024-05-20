@extends('layouts.app')
@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data Bahan
        Baku</span>
@endsection
@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Bahan Baku</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-bahan-baku">
                    Tambah Bahan Baku
                </button>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="display" style="min-width: 845px">
                        <thead>
                            <tr>
                                <th class="">No</th>
                                <th class="text-center">Nama</th>
                                <th class="">Foto</th>
                                <th class="">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($raws as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td><img class="rounded" style="height: 70px"
                                            src="{{ asset('/dikasir/images/raw') . '/' . $item->picture }}" alt="foto">
                                    </td>
                                    <td class="row">
                                        <div class="col"> <a href="{{ route('raws.edit', ['raw' => $item->id]) }}"
                                                class="btn btn-sm btn-primary"><i class="bx bx-pencil"></i></a></div>
                                        <div class="col">
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#delete-bahan-baku" data-id="{{ $item->id }}">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th class="">No</th>
                                <th class="text-center">Nama</th>
                                <th class="">Foto</th>
                                <th class="">Aksi</th>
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
            <div class="modal fade" id="tambah-bahan-baku" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Tambah Bahan Baku</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('raws.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Nama</label>
                                    <input type="text" class="form-control" id="basic-default-fullname" placeholder="10"
                                        name="name" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Gambar</label>
                                    <input type="file" class="form-control" id="basic-default-fullname" placeholder="10"
                                        name="picture" />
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
            <div class="modal fade" id="delete-bahan-baku" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus bahan Baku</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="delete-bahan-baku-form" action="{{ route('raws.destroy', ['raw' => 1]) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            @method('delete')
                            <div class="modal-body">
                                <h4 class="">Apakah kamu yakin ingin menghapus bahan baku ini</h4>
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

    <script>
        $(document).ready(function() {

            $('#delete-bahan-baku').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var menuId = button.data('id'); // Extract data-id attribute from the clicked button
                $('#menuIdToDelete').val(menuId); // Set the value of the hidden input
                // Dynamically set the action URL of the form
                var formAction = "{{ route('raws.destroy', ['raw' => ':menuId']) }}";
                formAction = formAction.replace(':menuId', menuId);
                $('#delete-bahan-baku-form').attr('action', formAction);
            });
        });
    </script>
@endsection
