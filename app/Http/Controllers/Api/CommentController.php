<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $berita_id)
    {
        $request->validate([
            'komentar' => 'required',
        ]);

        $komentar = Comment::create([
            'user_id' => $request->user()->id, // wajib login
            'berita_id' => $berita_id,
            'komentar' => $request->komentar,
        ]);

        return response()->json($komentar, 201);
    }

    public function index($berita_id)
    {
        return Comment::where('berita_id', $berita_id)->with('user')->get();
    }
}
