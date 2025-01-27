@extends('layouts.app')
@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data User</span>
@endsection
@section('title')
    User Management
@endsection
@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data User</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-user">
                    Tambah User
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
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Foto Profil</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td class="badge bg-info">{{ $item->role }}</td>
                                    <td><img class="rounded" style="height: 50px"
                                            src="{{ asset('dikasir/images/users/') . '/' . $item->profile_picture }}"
                                            alt="profile picture"></td>
                                    <td class="justify-between">
                                        <a href="{{ route('users.edit', ['user' => $item->id]) }}"
                                            class="btn btn-sm btn-primary"><i class="bx bx-pencil"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#delete-user" data-id="{{ $item->id }}">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Foto Profil</th>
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
            <div class="modal fade" id="tambah-user" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Tambah User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formConfirmation" action="{{ route('users.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Nama User</label>
                                    <input type="text" class="form-control" id="basic-default-fullname"
                                        placeholder="Ex:Budi" name="name" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-email">email</label>
                                    <input type="email" class="form-control" id="basic-default-email"
                                        placeholder="example@gmail.com" name="email" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-email">Password</label>
                                    <input type="password" class="form-control" id="basic-default-email"
                                        placeholder="*****" name="password" />
                                </div>
                                <div class="mb-3">
                                    <label for="defaultSelect" class="form-label">Role</label>
                                    <select id="defaultSelect" class="form-select" name="role">
                                        <option value="cashier">Kasir</option>
                                        <option value="admin">Admin</option>
                                        <option value="kurir">Kurir</option>
                                    </select>
                                </div>
                                <div class="input-group">
                                    <label class="input-group-text" for="inputGroupFile01">Upload</label>
                                    <input type="file" class="form-control" id="inputGroupFile01" name="profile_picture"
                                        required />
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

    {{-- modal delete --}}
    <div class="col-lg-4 col-md-6">
        <small class="text-light fw-semibold"></small>
        <div class="mt-3">
            <div class="modal fade" id="delete-user" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <h6 class="m-3">Apakah kamu yakin ingin menghapus User ini ?</h6>
                        <form id="delete-user-form" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" id="userIdToDelete" value="" name="id">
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

            $('#delete-user').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var userId = button.data('id'); // Extract data-id attribute from the clicked button
                $('#userIdToDelete').val(userId); // Set the value of the hidden input
                // Dynamically set the action URL of the form
                var formAction = "{{ route('users.destroy', ['user' => ':userId']) }}";
                formAction = formAction.replace(':userId', userId);
                $('#delete-user-form').attr('action', formAction);
            });
        });
    </script>
@endsection
