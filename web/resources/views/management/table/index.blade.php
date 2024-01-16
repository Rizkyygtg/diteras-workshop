@extends('layouts.app')
@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data User</span>
@endsection
@section('title')
    Dikasir || Meja Management
@endsection
@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Meja</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-user">
                    Tambah Meja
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
                                <th class="text-center">No Meja</th>
                                <th class="">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tables as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->number_table }}</td>
                                    <td class="row">
                                        <div class="col"> <a href="{{ route('menus.edit', ['menu' => $item->id]) }}"
                                                class="btn btn-sm btn-primary"><i class="bx bx-pencil"></i></a></div>
                                        <div class="col">
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#delete-menu" data-id="{{ $item->id }}">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th class="text-center">No Meja</th>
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
            <div class="modal fade" id="tambah-user" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Tambah User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Nama User</label>
                                    <input type="text" class="form-control" id="basic-default-fullname"
                                        placeholder="Nasi Goreng" name="name" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-email">email</label>
                                    <input type="email" class="form-control" id="basic-default-email"
                                        placeholder="example@gmail.com" name="email" />
                                </div>
                                <div class="mb-3">
                                    <label for="defaultSelect" class="form-label">Role</label>
                                    <select id="defaultSelect" class="form-select" name="category">
                                        <option value="">Role</option>
                                        <option value="waiters">Pelayan</option>
                                        <option value="cashier">Kasir</option>
                                        <option value="admin">Admin</option>
                                        <option value="chef">Pemasak</option>
                                    </select>
                                </div>
                                <div class="input-group">
                                    <label class="input-group-text" for="inputGroupFile01">Upload</label>
                                    <input type="file" class="form-control" id="inputGroupFile01" name="picture" />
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
@endsection
