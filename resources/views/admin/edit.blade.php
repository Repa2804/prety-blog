    @extends('layouts.admin')

@section('page-title', 'Edit Artikel')

@section('extra-css')
<style>
    .form-container {
        max-width: 900px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        color: #ff6b9d;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #ffd4e5;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s;
    }

    .form-group textarea {
        min-height: 300px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #ff9a9e;
        box-shadow: 0 0 0 4px rgba(255, 154, 158, 0.1);
    }

    .error-text {
        color: #e91e63;
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn {
        padding: 1rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        border: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 105, 180, 0.4);
    }

    .btn-cancel {
        background: #e0e0e0;
        color: #666;
    }

    .btn-cancel:hover {
        background: #bdbdbd;
    }

    .help-text {
        font-size: 0.9rem;
        color: #999;
        margin-top: 0.3rem;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="judul">📝 Judul Artikel *</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $article->judul) }}" required>
            @error('judul')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="penulis">✍️ Penulis *</label>
            <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $article->penulis) }}" required>
            @error('penulis')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kategori">🏷️ Kategori</label>
            <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $article->kategori) }}" placeholder="Contoh: Teknologi, Pendidikan, Tutorial">
            <div class="help-text">Opsional - Kategorikan artikel Anda</div>
            @error('kategori')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_publikasi">📅 Tanggal Publikasi *</label>
            <input type="date" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $article->tanggal_publikasi->format('Y-m-d')) }}" required>
            @error('tanggal_publikasi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="isi">📄 Isi Artikel *</label>
            <textarea id="isi" name="isi" required>{{ old('isi', $article->isi) }}</textarea>
            @error('isi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-submit">💾 Update Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-cancel">❌ Batal</a>
        </div>
    </form>
</div>
@endsection