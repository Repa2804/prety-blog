@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('extra-css')
<style>
    .welcome-box {
        background: linear-gradient(135deg, #ffe5f1 0%, #fff0f8 100%);
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        text-align: center;
    }

    .welcome-box h3 {
        color: #ff85b3;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .welcome-box p {
        color: #666;
        font-size: 1rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-box {
        background: linear-gradient(135deg, #ffb3d9 0%, #ffd6eb 100%);
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
        color: white;
    }

    .stat-box h2 {
        font-size: 3rem;
        margin-bottom: 0.5rem;
    }

    .stat-box p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .quick-actions {
        margin-bottom: 3rem;
    }

    .quick-actions h3 {
        color: #ff85b3;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .action-btn {
        background: #ff85b3;
        color: white;
        padding: 1rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .action-btn:hover {
        background: #ff5c99;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 133, 179, 0.3);
    }

    .recent-section h3 {
        color: #ff85b3;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
    }

    .article-list {
        list-style: none;
    }

    .article-item {
        background: #fef6fb;
        padding: 1.2rem;
        margin-bottom: 1rem;
        border-radius: 10px;
        border-left: 3px solid #ff85b3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .article-info strong {
        color: #ff85b3;
        font-size: 1.05rem;
        display: block;
        margin-bottom: 0.3rem;
    }

    .article-date {
        color: #999;
        font-size: 0.9rem;
    }

    .article-author {
        color: #666;
        font-size: 0.95rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #999;
    }

    .empty-state h4 {
        color: #ff85b3;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="welcome-box">
    <h3>Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
    <p>kelola blog</p>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <h2>{{ $totalArticles }}</h2>
        <p>📝 Total Artikel</p>
    </div>
</div>

<div class="quick-actions">
    <h3>⚡ Aksi Cepat</h3>
    <div class="action-buttons">
        <a href="{{ route('admin.articles.create') }}" class="action-btn">
            <span>➕</span>
            <span>Tulis Artikel Baru</span>
        </a>
        <a href="{{ route('admin.articles.index') }}" class="action-btn">
            <span>📋</span>
            <span>Lihat Semua Artikel</span>
        </a>
        <a href="{{ route('home') }}" target="_blank" class="action-btn">
            <span>🌐</span>
            <span>Kunjungi Blog</span>
        </a>
    </div>
</div>

<div class="recent-section">
    <h3>📰 Artikel Terbaru</h3>
    @if($recentArticles->count() > 0)
        <ul class="article-list">
            @foreach($recentArticles as $article)
            <li class="article-item">
                <div class="article-info">
                    <strong>{{ $article->judul }}</strong>
                    <div class="article-date">📅 {{ $article->tanggal_publikasi->format('d M Y') }}</div>
                </div>
                <div class="article-author">
                    ✍️ {{ $article->penulis }}
                </div>
            </li>
            @endforeach
        </ul>
    @else
        <div class="empty-state">
            <h4>Belum Ada Artikel</h4>
            <p>Mulai tulis artikel pertamamu sekarang!</p>
        </div>
    @endif
</div>
@endsection