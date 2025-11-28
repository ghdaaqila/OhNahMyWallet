@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Category') }}</div>

                <div class="card-body">
                    @session('success')
                    <div class="alert alert-success" role="alert">{{$value}}</div>
                    @endsession

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            +Add
                        </button>
                    </div>

                @section('modal')
                    <form action="{{ route('kategoris.store') }}" method="post">
                        @csrf

                        <div class="md-2">
                            <label for="inputKategori" class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" id="inputKategori" placeholder="insert category...">

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Add</button>
                            </div>
                        </div>
                    </form>
                @endsection

                    {{-- </form> --}}
                    </div>
                    </div>
                    <div class="table-responsive">
                    <table class="table table-border table-striped mt-4">
                        <thead>
                            <tr>
                                <th width="80px">No</th>
                                <th>Category</th>
                                <th width="250px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- variable i untuk nomor --}}
                            @php
                                $i=1;
                            @endphp
                            @forelse ($kategoris as $kategori)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$kategori->kategori}}</td>
                                    <td>
                                        <form action="{{route('kategoris.destroy', $kategori->id)}}" method="POST">
                                            {{-- <a href="{{ route('categories.show', $kategori->id) }}" class="btn btn-info btn-sm">Show</a> --}}
                                            <a href="{{ route('kategoris.edit', $kategori->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('are you sure to delete {{$kategori->kategori}}?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                            <td colspan="3">No Data</td>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    {{ $kategoris->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
