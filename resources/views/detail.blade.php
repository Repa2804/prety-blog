@extends('layouts.public')

@section('title', $article->judul . ' - My Pretty Blog')

@section('extra-css')
<style>
    .article-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .article-header {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(255, 105, 180, 0.15);
        margin-bottom: 2rem;
        border-top: 6px solid #ff9a9e;
    }

    .article-title {
        color: #ff6b9d;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }

    .article-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #ffeef8;
    }

    .meta-item {
        background: #ffeef8;
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        font-size: 0.95rem;
        color: #ff6b9d;
        font-weight: 500;
    }

    .article-body {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(255, 105, 180, 0.15);
        margin-bottom: 2rem;
    }

    .article-content {
        color: #333;
        font-size: 1.1rem;
        line-height: 1.8;
        white-space: pre-wrap;
    }

    .back-button {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: white;
        padding: 1rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
    }

    .back-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 105, 180, 0.4);
    }
</style>
@endsection

@section('content')
<div class="article-container">
    <div class="article-header">
        <h1 class="article-title">{{ $article->judul }}</h1>
        
        <div class="article-meta">
            <span class="meta-item">📅 {{ $article->tanggal_publikasi->format('d F Y') }}</span>
            <span class="meta-item">✍️ {{ $article->penulis }}</span>
            @if($article->kategori)
                <span class="meta-item">🏷️ {{ $article->kategori }}</span>
            @endif
        </div>
    </div>

    <div class="article-body">
        <div class="article-content">{{ $article->isi }}</div>
    </div>

    <a href="{{ route('home') }}" class="back-button">
        ← Kembali ke Beranda
    </a>
</div>
@endsection