<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ✅ Halaman admin: daftar produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // ✅ Form tambah produk manual (Blade)
    public function create()
    {
        return view('products.create');
    }

    // ✅ Simpan produk baru dari form admin
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // ✅ Tambah stok produk (admin)
    public function increaseStock($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        $product->stock += 1;
        $product->save();

        return redirect()->back()->with('success', 'Stok produk berhasil ditambah!');
    }

    // ✅ Kurangi stok produk (admin)
    public function decreaseStock($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        if ($product->stock > 0) {
            $product->stock -= 1;
            $product->save();
            return redirect()->back()->with('success', 'Stok produk berhasil dikurangi!');
        }

        return redirect()->back()->with('error', 'Stok sudah 0, tidak bisa dikurangi lagi!');
    }

    // ✅ Hapus produk (admin)
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }

    // ✅ API untuk React: ambil semua produk
    public function getProducts()
    {
        return response()->json(Product::all());
    }

    // ✅ API untuk React: beli produk & kurangi stok
    public function buyProduct(Request $request)
    {
        $request->validate(['id' => 'required|integer']);
        $product = Product::find($request->id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->stock <= 0) {
            
            return response()->json(['message' => 'Stok habis'], 400);
        }

        $product->stock -= 1;
        $product->save();

        return response()->json([
            'message' => 'Pembelian berhasil',
            'product' => $product
        ]);
    }
}
