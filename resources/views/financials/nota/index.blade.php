@extends('layouts.app')
@section('title')
    Nota
@endsection
@section('search')
    <a href="{{ route('dashboard') }}" style="text-decoration: none; margin-right: 5px">Home / </a><span>Data Nota</span>
@endsection

@section('content')
    <div class="container">
        <div class="card px-2 py-2 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Nota</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-nota">
                    Tambah Nota
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <form action="{{ route('nota.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search..."
                            value="{{ request()->input('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">Search</button>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="display" style="min-width: 845px">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Urut</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Judul</th>
                                <th>Total</th>
                                <th>File</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span style="font-size: 22px; font-weight: 800; color: #000; letter-spacing: 1px;">
                                            #{{ str_pad($item->daily_number, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $categoryColors = [
                                                'pastry'    => 'bg-warning text-dark',
                                                'bar'       => 'bg-info text-dark',
                                                'dapur'     => 'bg-danger',
                                                'waiters'   => 'bg-success',
                                                'lain-lain' => 'bg-secondary',
                                            ];
                                            $colorClass = $categoryColors[$item->category] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $colorClass }}" style="font-size: 13px; padding: 6px 10px;">
                                            {{ strtoupper($item->category) }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ number_format($item->total) }}</td>
                                    <td>
                                        <a href="{{ asset('/uploads/nota/') . '/' . $item->file_path }}"
                                            target="_blank">Lihat File</a>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger delete-nota"
                                            data-id="{{ $item->id }}">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    {{ $notas->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Nota --}}
    <div class="modal fade" id="tambah-nota" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Nota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('nota.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category" class="form-label">Kategori</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="pastry">Pastry</option>
                                <option value="bar">Bar</option>
                                <option value="dapur">Dapur</option>
                                <option value="waiters">Waiters</option>
                                <option value="lain-lain">Lain-lain</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="total" class="form-label">Total</label>
                            <input type="number" class="form-control" id="total" name="total" required>
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">File</label>
                            <input type="file" class="form-control" id="file" name="file" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script-js')
    <script>
        $(document).ready(function() {
            $('.delete-nota').on('click', function(event) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var button = $(event.currentTarget);
                        var notaId = button.data('id');
                        var form = $('<form>', {
                            'method': 'POST',
                            'action': '/admin/nota/delete/' + notaId
                        });
                        var token = $('<input>', {
                            'type': 'hidden',
                            'name': '_token',
                            'value': '{{ csrf_token() }}'
                        });
                        var method = $('<input>', {
                            'type': 'hidden',
                            'name': '_method',
                            'value': 'DELETE'
                        });
                        form.append(token, method);
                        $('body').append(form);
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection