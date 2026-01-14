<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Menampilkan daftar artikel di admin
    public function index()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.index', compact('articles'));
    }

    // Menampilkan form create
    public function create()
    {
        return view('admin.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'penulis' => 'required|max:255',
            'tanggal_publikasi' => 'required|date',
            'kategori' => 'nullable|max:100',
        ]);

        Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.edit', compact('article'));
    }

    // Update artikel
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'penulis' => 'required|max:255',
            'tanggal_publikasi' => 'required|date',
            'kategori' => 'nullable|max:100',
        ]);

        $article = Article::findOrFail($id);
        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diupdate!');
    }

    // Hapus artikel
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    // Dashboard admin
    public function dashboard()
    {
        $totalArticles = Article::count();
        $recentArticles = Article::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact('totalArticles', 'recentArticles'));
    }
}