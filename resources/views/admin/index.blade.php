@extends('layouts.admin')

@section('page-title', 'Kelola Artikel')

@section('extra-css')
<style>
    .header-action {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 2rem;
    }

    .btn-add {
        background: #ff85b3;
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-add:hover {
        background: #ff5c99;
        transform: translateY(-2px);
    }

    .articles-list {
        display: grid;
        gap: 1rem;
    }

    .article-card {
        background: #fef6fb;
        padding: 1.5rem;
        border-radius: 12px;
        border-left: 4px solid #ff85b3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        transition: all 0.3s;
    }

    .article-card:hover {
        box-shadow: 0 4px 15px rgba(255, 133, 179, 0.15);
        transform: translateY(-2px);
    }

    .article-info {
        flex: 1;
    }

    .article-title {
        color: #ff85b3;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.8rem;
    }

    .article-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        color: #666;
        font-size: 0.9rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .article-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #81d4fa;
        color: white;
    }

    .btn-edit:hover {
        background: #29b6f6;
    }

    .btn-delete {
        background: #ffb3d9;
        color: white;
    }

    .btn-delete:hover {
        background: #ff85b3;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.8rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #ffe5f1;
    }

    .pagination a,
    .pagination span {
        background: #fef6fb;
        color: #ff85b3;
        padding: 0.6rem 1.2rem;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border: 2px solid #ffe5f1;
    }

    .pagination a:hover {
        background: #ff85b3;
        color: white;
        border-color: #ff85b3;
    }

    .pagination .active {
        background: #ff85b3;
        color: white;
        border-color: #ff85b3;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #999;
    }

    .empty-state h3 {
        color: #ff85b3;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .article-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .article-actions {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endsection

@section('content')
<div class="header-action">
    <a href="{{ route('admin.articles.create') }}" class="btn-add">
        <span>➕</span>
        <span>Tambah Artikel</span>
    </a>
</div>

@if($articles->count() > 0)
    <div class="articles-list">
        @foreach($articles as $article)
        <div class="article-card">
            <div class="article-info">
                <div class="article-title">{{ $article->judul }}</div>
                <div class="article-meta">
                    <span class="meta-item">
                        <span>✍️</span>
                        <span>{{ $article->penulis }}</span>
                    </span>
                    <span class="meta-item">
                        <span>📅</span>
                        <span>{{ $article->tanggal_publikasi->format('d M Y') }}</span>
                    </span>
                    @if($article->kategori)
                    <span class="meta-item">
                        <span>🏷️</span>
                        <span>{{ $article->kategori }}</span>
                    </span>
                    @endif
                </div>
            </div>
            <div class="article-actions">
                <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-edit">✏️ Edit</a>
                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete">🗑️ Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination">
        @if ($articles->onFirstPage())
            <span>← Sebelumnya</span>
        @else
            <a href="{{ $articles->previousPageUrl() }}">← Sebelumnya</a>
        @endif

        <span class="active">Halaman {{ $articles->currentPage() }}</span>

        @if ($articles->hasMorePages())
            <a href="{{ $articles->nextPageUrl() }}">Selanjutnya →</a>
        @else
            <span>Selanjutnya →</span>
        @endif
    </div>
@else
    <div class="empty-state">
        <h3>📝 Belum Ada Artikel</h3>
        <p>Klik tombol "Tambah Artikel" untuk membuat artikel pertamamu!</p>
    </div>
@endif
@endsection