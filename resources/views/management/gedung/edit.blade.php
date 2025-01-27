<!-- resources/views/menu/index.blade.php -->

@extends('layouts.app')
@section('title')
    Menu
@endsection
@section('search')
    <a href="{{ route('menus.index') }}" style="text-decoration: none; margin-right: 5px">Menu / </a><span>Edit Menu</span>
@endsection

@section('content')
    <div class="col-xl container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Gedung</h5>
                <small class="text-muted float-end">Dikasir</small>
            </div>
            <div class="card-body">

                <form id="formConfirmation" action="{{ route('gedung.update', ['gedung' => $gedung->id]) }}" method="POST">
                    @csrf
                    <!-- Your HTML code -->

                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Nama Gedung</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bx-building"></i></span>
                            <input type="text" class="form-control" id="basic-icon-default-fullname"
                                placeholder="Nasi Goreng" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="name"
                                value="{{ old('name', $gedung->name) }}" />
                        </div>
                    </div>


                    <button type="submit" class="btn btn-primary">Save</button>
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
    </script>
@endsection
