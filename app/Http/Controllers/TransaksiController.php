<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(Request $request)
    {
        $request->validate([
            "produk_id" => "required|integer",
            "jumlah_terjual" => "required|integer|min:1",
        ]);

        $produk = Produk::find($request->produk_id);
        if (!$produk) {
            return response()->json(['massage' => 'produk tidak ditemukan'], 404);
        }

        if ($produk->stok < $request->jumlah_terjual) {
            return response()->json(['massage' => 'stok tidak cukup cuki'], 400);
        }

        $keuntungan = ($produk->harga_jual - $produk->harga_beli) * $request->jumlah_terjual;

        $transaksiBaru = Transaksi::create([
            'produk_id' => $request->produk_id,
            'jumlah_terjual' => $request->jumlah_terjual,
            'keuntungan' => $keuntungan,
        ]);

        $produk->stok -= $request->jumlah_terjual;
        $produk->save();

        return response()->json([$transaksiBaru, 201]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function laporan()
    {
        // Ambil semua data transaksi
        $semuaTransaksi = Transaksi::all();

        // Hitung total keuntungan kotor
        $totalKeuntunganKotor = $semuaTransaksi->sum('keuntungan');

        // Buat respons JSON
        return response()->json([
            'total_transaksi' => $semuaTransaksi->count(),
            'total_keuntungan_kotor' => $totalKeuntunganKotor,
            'riwayat_transaksi' => $semuaTransaksi
        ]);
    }

    public function keuntunganPerProduk($id)
    {
        // Ambil semua transaksi yang terkait dengan produk ini
        $transaksiProduk = Transaksi::where('produk_id', $id)->get();

        // Jika tidak ada transaksi untuk produk ini, kembalikan respons 404
        if ($transaksiProduk->isEmpty()) {
            return response()->json(['message' => 'Tidak ada transaksi untuk produk ini atau produk tidak ditemukan.'], 404);
        }

        // Hitung total keuntungan dari transaksi-transaksi tersebut
        $totalKeuntungan = $transaksiProduk->sum('keuntungan');

        // Buat respons JSON
        return response()->json([
            'produk_id' => $id,
            'total_keuntungan' => $totalKeuntungan,
            'jumlah_transaksi' => $transaksiProduk->count()
        ]);
    }
}
