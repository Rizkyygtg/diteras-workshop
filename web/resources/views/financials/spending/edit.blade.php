<!-- resources/views/menu/index.blade.php -->

@extends('layouts.app')
@section('title')
    Dikasir || Edit Pengeluaran
@endsection
@section('search')
    <a href="{{ route('spendings.index') }}" style="text-decoration: none; margin-right: 5px">SpePengeluaran / </a><span>Edit
        Pengeluaran</span>
@endsection

@section('content')
    <div class="col-xl container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Pengeluaran</h5>
                <small class="text-muted float-end">Dikasir</small>
            </div>
            <div class="card-body">

                <form action="{{ route('spendings.update', ['spending' => $spending->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Total Pengeluaran</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bxs-user"></i></span>
                            <input type="number" class="form-control" id="basic-icon-default-fullname"
                                placeholder="ex:2000" aria-label="John Doe" aria-describedby="basic-icon-default-fullname2"
                                name="total" value="{{ old('name', $spending->total) }}" />
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">Pada Tanggal</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bxs-user"></i></span>
                            <input type="date" class="form-control" id="basic-icon-default-fullname"
                                placeholder="Nasi Goreng" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="date"
                                value="{{ old('name', \Carbon\Carbon::parse($spending->date)->format('Y-m-d')) }}" />
                        </div>
                    </div>
                    <div class="mb-3">
                        <div>
                            <label for="exampleFormControlTextarea1" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" name="description" rows="3">{{ $spending->description }}
                            </textarea>
                        </div>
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
