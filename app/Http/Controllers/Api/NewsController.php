<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;

class NewsController extends Controller
{
    public function index()
    {
        return Berita::with('user')->get();
    }

    public function show($id)
    {
        return Berita::with(['user', 'comments.user'])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'gambar' => 'nullable|url'
        ]);

        $berita = Berita::create([
            'user_id' => $request->user()->id,
            'judul' => $request->judul,
            'konten' => $request->konten,
            'gambar' => $request->gambar
        ]);

        return response()->json($berita, 201);
    }
}
