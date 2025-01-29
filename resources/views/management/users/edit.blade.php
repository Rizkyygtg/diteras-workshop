<!-- resources/views/menu/index.blade.php -->

@extends('layouts.app')
@section('title')
    Users
@endsection
@section('search')
    <a href="{{ route('menus.index') }}" style="text-decoration: none; margin-right: 5px">Menu / </a><span>Edit Menu</span>
@endsection

@section('content')
    <div class="col-xl container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit User</h5>
                <small class="text-muted float-end">Diteras</small>
            </div>
            <div class="card-body">

                <form id="formConfirmation" action="{{ route('users.update', ['user' => $user->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="d-flex align-items-start align-items-sm-center gap-4 mt-2">
                        <img src="{{ asset('/') }}dikasir/images/users/{{ $user->profile_picture }}" alt="menu-picture"
                            class="d-block rounded" height="100" width="100" id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" class="account-file-input"
                                    accept="image/png, image/jpeg" hidden name="profile_picture" />
                            </label>
                            <p class="text-muted mb-0">Allowed JPG or PNG. Max size of 2 MB</p>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Nama User</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bxs-user"></i></span>
                            <input type="text" class="form-control" id="basic-icon-default-fullname"
                                placeholder="Nasi Goreng" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="name"
                                value="{{ old('name', $user->name) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="basic-icon-default-company">Email</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-company2" class="input-group-text"><i
                                    class="bx bx-message-detail"></i></span>
                            <input type="email" id="basic-icon-default-company" class="form-control"
                                placeholder="example@gmail.com" aria-label="Email@gmail.com."
                                aria-describedby="basic-icon-default-company2" name="email"
                                value="{{ old('email', $user->email) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Role</label>
                        <select id="defaultSelect" class="form-select" name="role">
                            <option value="cashier" @if ($user->role == 'cashier') selected @endif> Kasir
                            </option>
                            <option value="admin" @if ($user->role == 'admin') selected @endif>Admin</option>
                            <option value="kurir" @if ($user->role == 'kurir') selected @endif> Kurir
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Send</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('formConfirmation').addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Data',
                text: "Apakah kamu yakin ingin mengubah data ini ?",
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
