<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Carbon\Carbon;
use App\Http\Requests\TransaksiStoreRequest;
use App\Http\Requests\TransaksiUpdateRequest;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis=Transaksi::latest()->paginate(15);
        $kategori=Kategori::pluck('kategori','id');
        $tgl_transaksi = Carbon::now('Asia/Jakarta');
        return view('transaksis.index',compact('transaksis', 'kategori', 'tgl_transaksi'))
        ->with('i',(request()->input('page', 1) - 2) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransaksiStoreRequest $request)
    {
        $tgl_transaksi = Carbon::now('Asia/Jakarta');
        transaksi::create($request->validated());
        return redirect()->route('transaksis.index')
        ->with('success','Transaksi Berhasil Ditambahkan! (jangan boros yh)');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        $tgl_transaksi = Carbon::now('Asia/Jakarta');
        $kategori=kategori::pluck('kategori','id');
        return view('transaksis.edit', compact('transaksi','kategori', 'tgl_transaksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TransaksiUpdateRequest $request, Transaksi $transaksi)
    {
        $tgl_transaksi = Carbon::now('Asia/Jakarta');
        $transaksi->update($request->validated());
        return redirect()->route('transaksis.index')
        ->with('success','Data transaksi berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')
        ->with('success','Data Peminjaman telah berhasil di hapus');
    }
}
