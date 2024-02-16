@extends('layouts.app')
@section('title')
    Dikasir || Pengeluaran
@endsection

@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data
        Pengeluaran</span>
@endsection

@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Pengeluaran</h5>
                <div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-menu">
                        Tambah Pengeluaran
                    </button>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#export-excel">
                        Export Excel
                    </button>
                </div>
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
                                <th>Deskripsi</th>
                                <th>Jumlah</th>
                                <th>Tanggal Dan Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        @foreach ($spendings as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->description }}</td>
                                <td>Rp.{{ number_format($item->total) }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y  h:s') }}</td>

                                <td>
                                    <a href="{{ route('spendings.edit', ['spending' => $item->id]) }}"
                                        class="btn btn-sm btn-primary"><i class="bx bx-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#delete-spending" data-id="{{ $item->id }}">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Deskripsi</th>
                                <th>Jumlah</th>
                                <th>Tanggal Dan Waktu</th>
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
                            <h5 class="modal-title" id="exampleModalLabel1">Tambah Pengeluaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('spendings.store') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Total</label>
                                    <input type="number" class="form-control" id="basic-default-fullname"
                                        placeholder="Ex:20000" name="total" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Deskripsi</label>
                                    <textarea name="description" id="" cols="30" class="form-control" rows="5"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="basic-default-fullname">Tanggal</label>
                                    <input type="date" class="form-control" id="basic-default-fullname" name="date" />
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
            <div class="modal fade" id="export-excel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Export Excel</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('spendings.export-excel') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col">
                                        <label for="">Dari</label>
                                        <input type="date" class="form-control" name="from">
                                    </div>
                                    <div class="col">
                                        <label for="">Sampai</label>
                                        <input type="date" class="form-control" name="to">
                                    </div>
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
            <div class="modal fade" id="delete-spending" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Hapus Pengeluaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <h6 class="m-3">Apakah kamu yakin ingin menghapus data pengeluaran ini ?</h6>
                        <form id="delete-spending-form" method="post">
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
        $(document).ready(function() {

            $('#delete-spending').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var menuId = button.data('id'); // Extract data-id attribute from the clicked button
                $('#menuIdToDelete').val(menuId); // Set the value of the hidden input
                // Dynamically set the action URL of the form
                var formAction = "{{ route('spendings.destroy', ['spending' => ':spendingId']) }}";
                formAction = formAction.replace(':spendingId', menuId);
                $('#delete-spending-form').attr('action', formAction);
            });
        });
    </script>
@endsection
