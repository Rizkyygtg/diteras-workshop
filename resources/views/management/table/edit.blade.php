@extends('layouts.app')
@section('search')
    <a href="{{ route('tables.index') }}" style="text-decoration: none; margin-right: 5px">Meja / </a><span>Edit Meja</span>
@endsection
@section('content')
    <div class="col-xl container">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Menu</h5>
                <small class="text-muted float-end">Dikasir</small>
            </div>
            <div class="card-body">

                <form action="{{ route('tables.update', ['table' => $table->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <!-- Your HTML code -->
                    <div class="mb-3 mt-3">
                        <label class="form-label" for="basic-icon-default-fullname">No meja</label>
                        <div class="input-group input-group-merge">
                            <span id="basic-icon-default-fullname2" class="input-group-text"><i
                                    class="bx bx-food-menu"></i></span>
                            <input type="text" class="form-control" id="basic-icon-default-fullname"
                                placeholder="10" aria-label="John Doe"
                                aria-describedby="basic-icon-default-fullname2" name="number_table"
                                value="{{ old('number_table', $table->number_table) }}" />
                        </div>
                    </div>
                   

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
    <script>
      
    </script>
@endsection
