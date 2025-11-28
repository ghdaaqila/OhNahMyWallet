@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('edit') }}</div>
                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{route('transaksis.index')}}" class="btn btn-primary btn-sm">Back</a>
                </div>
                <div class="card-body"></div>
                <div class="d-grip gap-2 d-md-flex juestify-content-md-end">
                    <form action="{{ route('transaksis.update', $transaksi->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="md-3">
                            <label for="tgl_transaksi" class="form-label">Tanggal Transaksi</label>
                            <input type="datetime-local" name="tgl_transaksi" id="tgl_transaksi"
                            class="form-control @error('tgl_pinjam') is-invalid @enderror" 
                            value="{{ $tgl_transaksi->format('Y-m-d\TH:i') }}">

                            <label for="inputkategori" class="form-label">Nama Transaksi</label>
                            <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                                <option> {{ old('kategori', $transaksi->kategori) }}</option>
                                @foreach ($kategori as $id=>$kategori)
                                <option value="{{ $kategori }}">{{$kategori}}</option>
                                    
                                @endforeach
                            </select>
                            
                            <label for="inputKeterangan" class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                            id="inputKeterangan" value={{ old('keterangan', $transaksi->keterangan) }} placeholder="masukkan keterangan...">

                            <label for="inputJT" class="form-label">Jenis transaksi</label>
                                <select name="jenis_transaksi" class="form-control @error('jenis_transaksi') is-invalid @enderror">
                                    <option value="">{{ old('jenis_transaksi', $transaksi->jenis_transaksi) }}</option>
                                    <option value="masuk">Masuk</option>
                                    <option value="keluar">Keluar</option>
                                </select>

                            <label for="inputNominal" class="form-label">Nominal</label>
                            <input type="number" name="nominal" class="form-control @error('nominal') is-invalid
                            @enderror" id="inputNominal"  value={{ old('nominal', $transaksi->nominal) }} placeholder="insert nominal...">

                             {{-- @error('book')
                             <div class="form-text text-danger">{{ $message }}</div> 
                             @enderror --}}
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