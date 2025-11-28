@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Transaction') }}</div>

                <div class="card-body">
                    @session('success')
                    <div class="alert alert-success" role="alert">{{$value}}</div>
                    @endsession

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        +Add
                        </button>
                    @section('modal')
                        <form action="{{ route('transaksis.store') }}" method="post">
                    @csrf


                    <div class="md-2">
                    <label for="tgl_transaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="datetime-local" name="tgl_transaksi" id="tgl_transaksi"
                    class="form-control @error('tgl_pinjam') is-invalid @enderror" 
                    value="{{ $tgl_transaksi->format('Y-m-d\TH:i') }}">

                    <label for="inputkategori" class="form-label">Nama Transaksi</label>
                    <select name="kategori" class="form-control @error('kategori') is-invalid @enderror">
                        <option> -- Pilih Kategori --</option>
                        @foreach ($kategori as $id=>$kategori)
                        <option value="{{ $kategori }}">{{$kategori}}</option>
                            
                        @endforeach
                    </select>
                    
                    <label for="inputKeterangan" class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                    id="inputKeterangan" placeholder="masukkan keterangan...">

                    <label for="inputJT" class="form-label">Jenis transaksi</label>
                        <select name="jenis_transaksi" class="form-control @error('jenis_transaksi') is-invalid @enderror">
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            <option value="masuk">Masuk</option>
                            <option value="keluar">Keluar</option>
                        </select>

                    <label for="inputNominal" class="form-label">Nominal</label>
                    <input type="number" name="nominal" class="form-control @error('nominal') is-invalid
                    @enderror" id="inputNominal" placeholder="insert nominal...">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                    </div>
                    </form>
                    </div>
                    @endsection
                    {{-- </form> --}}
                    </div>
                    </div>
                    <div class="table-responsive">
                    <table class="table table-border table-striped mt-4">
                        <thead>
                            <tr>
                                <th width="80px">No</th>
                                <th>Tgl Transaksi</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th>Jenis Transaksi</th>
                                <th>Nominal</th>
                                <th width="120px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- variable i untuk nomor --}}
                            @php
                                $i=1;
                            @endphp
                            @forelse ($transaksis as $transaksi)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{ $transaksi->tgl_transaksi }}</td>
                                    <td>{{ $transaksi->kategori }}</td>
                                    <td>{{ $transaksi->keterangan }}</td>
                                    <td>{{ $transaksi->jenis_transaksi }}</td>
                                    <td>{{ $transaksi->nominal}}</td>
                                    {{-- <td>{{ $borrow->status }}</td> --}}
                                    
                                    <td>
                                    {{-- Edit button --}}
                                    <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST">

                                        <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    {{-- Delete button --}}
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger ms-1"
                                            onclick="return confirm('Are you sure you want to delete this record?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                                </tr>
                            @empty
                            <td colspan="7">No Data</td>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    {{ $transaksis->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
