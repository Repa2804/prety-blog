@extends('layouts.public')

@section('title', 'Beranda - My Pretty Blog')

@section('extra-css')
<style>
    .hero {
        background: linear-gradient(135deg, #ffeef8 0%, #ffe8f5 100%);
        padding: 3rem;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 3rem;
        box-shadow: 0 4px 20px rgba(255, 105, 180, 0.2);
    }

    .hero h1 {
        color: #ff6b9d;
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .hero p {
        color: #999;
        font-size: 1.2rem;
    }

    .articles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .article-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(255, 105, 180, 0.15);
        transition: all 0.3s;
        border-top: 4px solid #ff9a9e;
    }

    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(255, 105, 180, 0.25);
    }

    .article-meta {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .meta-item {
        background: #ffeef8;
        padding: 0.4rem 1rem;
        border-radius: 15px;
        font-size: 0.85rem;
        color: #ff6b9d;
    }

    .article-title {
        color: #ff6b9d;
        font-size: 1.5rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .article-excerpt {
        color: #666;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .read-more {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: white;
        padding: 0.8rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
    }

    .read-more:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 105, 180, 0.4);
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination a,
    .pagination span {
        background: white;
        color: #ff6b9d;
        padding: 0.8rem 1.2rem;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 2px 8px rgba(255, 105, 180, 0.15);
    }

    .pagination a:hover {
        background: #ff9a9e;
        color: white;
        transform: translateY(-2px);
    }

    .pagination .active {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state h2 {
        color: #ff6b9d;
        font-size: 2rem;
        margin-bottom: 1rem;
    }
</style>
@endsection

@section('content')
<div class="hero">
    <h1>✨ Selamat Datang di Blog saya ✨</h1>
    <p>Tempat berbagi cerita, ide, dan inspirasi</p>
</div>

@if($articles->count() > 0)
    <div class="articles-grid">
        @foreach($articles as $article)
        <div class="article-card">
            <div class="article-meta">
                <span class="meta-item">📅 {{ $article->tanggal_publikasi->format('d M Y') }}</span>
                <span class="meta-item">✍️ {{ $article->penulis }}</span>
                @if($article->kategori)
                    <span class="meta-item">🏷️ {{ $article->kategori }}</span>
                @endif
            </div>
            
            <h2 class="article-title">{{ $article->judul }}</h2>
            
            <p class="article-excerpt">
                {{ Str::limit($article->isi, 150) }}
            </p>
            
            <a href="{{ route('article.show', $article->id) }}" class="read-more">
                Baca Selengkapnya →
            </a>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination">
        @if ($articles->onFirstPage())
            <span>← Prev</span>
        @else
            <a href="{{ $articles->previousPageUrl() }}">← Prev</a>
        @endif

        <span class="active">{{ $articles->currentPage() }}</span>

        @if ($articles->hasMorePages())
            <a href="{{ $articles->nextPageUrl() }}">Next →</a>
        @else
            <span>Next →</span>
        @endif
    </div>
@else
    <div class="empty-state">
        <h2>📝 Belum Ada Artikel</h2>
        <p>Artikel akan muncul di sini setelah admin menambahkannya.</p>
    </div>
@endif
@endsection