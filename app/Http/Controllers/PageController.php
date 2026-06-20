<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class PageController extends Controller
{
    /**
     * Tampilkan halaman utama (home) beserta data kategori & produk.
     */
    public function home()
    {
        // Ambil data kategori beserta produk-produknya
        $categories = Category::withCount('products')->orderBy('name')->get();

        // Ambil data produk terbaru beserta kategorinya
        $products = Product::with('category')->latest()->take(8)->get();

        return view('home', compact('categories', 'products'));
    }

    /**
     * Tampilkan halaman tentang kami.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Tampilkan halaman kontak.
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
