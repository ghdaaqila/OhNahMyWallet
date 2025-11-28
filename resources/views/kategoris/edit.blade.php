@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('edit') }}</div>
                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{route('kategoris.index')}}" class="btn btn-primary btn-sm">Back</a>
                </div>
                <div class="card-body"></div>
                <div class="d-grip gap-2 d-md-flex juestify-content-md-end">
                    <form action="{{ route('kategoris.update', $kategori->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="md-3">
                            <label for="inputKategori" clas="form-label">Category</label>
                            <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror" id="inputKategori" value="{{ old('kategori', $kategori->kategori) }}" placeholder="Insert data...">
                             @error('kategori')
                             <div class="form-text text-danger">{{ $message }}</div> 
                             @enderror
                             <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
                 </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection