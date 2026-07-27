<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $bukus = Buku::when($keyword, function ($query, $keyword) {
                $query->where('judul_buku', 'like', "%{$keyword}%")
                      ->orWhere('penulis', 'like', "%{$keyword}%")
                      ->orWhere('kategori', 'like', "%{$keyword}%");
            })
            ->orderBy('judul_buku')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.katalog', compact('bukus', 'keyword'));
    }
}