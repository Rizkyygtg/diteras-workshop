@extends('layouts.app')
@section('title')
    Users
@endsection
@section('search')
    <a href="{{ route('users.index') }}" style="text-decoration: none; margin-right: 5px">Users / </a><span>Edit User</span>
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
                    
                    <!-- Profile Picture Section -->
                    <div class="d-flex align-items-start align-items-sm-center gap-4 mt-2">
                        <img src="{{ asset('/') }}dikasir/images/users/{{ $user->profile_picture }}" alt="user-picture"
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

                    <!-- User Information -->
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Nama User</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bxs-user"></i></span>
                            <input type="text" class="form-control" id="basic-icon-default-fullname"
                                placeholder="Nama Lengkap" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="name"
                                value="{{ old('name', $user->name) }}" required />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="basic-icon-default-company">Email</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-company2" class="input-group-text"><i
                                    class="bx bx-message-detail"></i></span>
                            <input type="email" id="basic-icon-default-company" class="form-control"
                                placeholder="example@gmail.com" aria-label="Email@gmail.com"
                                aria-describedby="basic-icon-default-company2" name="email"
                                value="{{ old('email', $user->email) }}" required />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Role</label>
                        <select id="defaultSelect" class="form-select" name="role" required>
                            <option value="cashier" @if ($user->role == 'cashier') selected @endif>Kasir</option>
                            <option value="admin" @if ($user->role == 'admin') selected @endif>Admin</option>
                            <option value="kurir" @if ($user->role == 'kurir') selected @endif>Kurir</option>
                        </select>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label" for="new_password">Password Baru</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                            <input type="password" id="new_password" class="form-control @error('new_password') is-invalid @enderror"
                                placeholder="Minimal 6 karakter" name="new_password" />
                            <span class="input-group-text cursor-pointer" id="toggleNewPassword">
                                <i class="bx bx-show"></i>
                            </span>
                        </div>
                        <small class="text-muted">Minimal 6 karakter</small>
                        @error('new_password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="confirm_password">Konfirmasi Password</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                            <input type="password" id="confirm_password" class="form-control @error('confirm_password') is-invalid @enderror"
                                placeholder="Ulangi password baru" name="confirm_password" />
                            <span class="input-group-text cursor-pointer" id="toggleConfirmPassword">
                                <i class="bx bx-show"></i>
                            </span>
                        </div>
                        @error('confirm_password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-x me-1"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Toggle password visibility for new password
            $('#toggleNewPassword').click(function() {
                const passwordField = $('#new_password');
                const icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('bx-show').addClass('bx-hide');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('bx-hide').addClass('bx-show');
                }
            });

            // Toggle password visibility for confirm password
            $('#toggleConfirmPassword').click(function() {
                const passwordField = $('#confirm_password');
                const icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('bx-show').addClass('bx-hide');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('bx-hide').addClass('bx-show');
                }
            });

            // Preview image before upload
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

            // Form submission with validation
            $('#formConfirmation').submit(function(event) {
                event.preventDefault();

                const newPassword = $('#new_password').val();
                const confirmPassword = $('#confirm_password').val();

                // Validate password only if user enters something
                if (newPassword || confirmPassword) {
                    if (!newPassword || !confirmPassword) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Password baru dan konfirmasi password harus diisi!',
                        });
                        return false;
                    }

                    if (newPassword !== confirmPassword) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Konfirmasi password tidak cocok!',
                        });
                        return false;
                    }

                    if (newPassword.length < 6) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Password minimal 6 karakter!',
                        });
                        return false;
                    }
                }

                // Confirmation dialog
                Swal.fire({
                    title: 'Konfirmasi Data',
                    text: "Apakah kamu yakin ingin mengubah data ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, simpan!',
                    cancelButtonText: 'Batal'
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
        });
    </script>
@endsection