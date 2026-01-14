<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan semua artikel untuk publik
    public function index()
    {
        $articles = Article::orderBy('tanggal_publikasi', 'desc')->paginate(6);
        return view('home', compact('articles'));
    }

    // Menampilkan detail artikel
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('detail', compact('article'));
    }
}