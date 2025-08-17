<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produk::query();

        // Periksa apakah ada parameter 'cari' di URL
        if ($request->has('cari')) {
            $cari = $request->input('cari');
            $query->where('nama_produk', 'like', "%{$cari}%")
                ->orWhere('ukuran', 'like', "%{$cari}")
                ->orWhere('stok', 'like', "%{$cari}%");
        }

        $semuaProduk = $query->get();

        // Tambahkan keuntungan per unit ke setiap produk
        $semuaProduk = $semuaProduk->map(function ($produk) {
            $produk->keuntungan_per_unit = $produk->harga_jual - $produk->harga_beli;
            return $produk;
        });

        return response()->json($semuaProduk);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate(
                [
                    'nama_produk' => 'required|string|max:255',
                    'ukuran' => 'required|string|max:50',
                    'harga_beli' => 'required|integer|min:0',
                    'harga_jual' => 'required|integer|min:0',
                    'stok' => 'required|integer|min:0',
                ],
                [
                    // Ini adalah array untuk custom messages
                    'nama_produk.required' => 'Nama produk wajib diisi cukimay',
                    'nama_produk.string' => 'Nama produk harus berupa teks.',
                    'nama_produk.max' => 'Nama produk tidak boleh lebih dari 255 karakter.',
                    'ukuran.required' => 'Ukuran kerudung wajib diisi.',
                    'ukuran.string' => 'Ukuran harus berupa teks.',
                    'ukuran.max' => 'Ukuran tidak boleh lebih dari 50 karakter.',
                    'harga_beli.required' => 'Harga beli wajib diisi.',
                    'harga_beli.integer' => 'Harga beli harus berupa angka.',
                    'harga_jual.required' => 'Harga jual wajib diisi.',
                    'harga_jual.integer' => 'Harga jual harus berupa angka.',
                    'stok.required' => 'Stok wajib diisi.',
                    'stok.integer' => 'Stok harus berupa angka.',
                    'stok.min' => 'Stok tidak boleh kurang dari 0.',
                ]
            );

            $produkBaru = Produk::create($request->all());
            return response()->json($produkBaru, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Ini akan menangkap error validasi dan mengembalikan respons JSON
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // Ini akan menangkap error umum
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        // Tambahkan keuntungan per unit
        $produk->keuntungan_per_unit = $produk->harga_jual - $produk->harga_beli;

        return response()->json($produk);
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
    public function tambahStok(Request $request, $id)
    {
        // Validasi data yang dikirim dari Flutter
        $request->validate([
            'jumlah_tambah' => 'required|integer|min:1',
        ]);

        // Cari produk berdasarkan ID
        $produk = Produk::find($id);

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        // Tambahkan stok
        $produk->stok += $request->jumlah_tambah;
        $produk->save();

        return response()->json([
            'message' => 'Stok berhasil ditambahkan.',
            'produk' => $produk
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari produk berdasarkan ID
        $produk = Produk::find($id);

        // Jika produk tidak ditemukan, kembalikan respons 404
        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan.'], 404);
        }

        // Hapus produk dari database
        $produk->delete();

        // Kembalikan respons berhasil
        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }
}
