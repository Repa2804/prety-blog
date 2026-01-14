@extends('layouts.admin')

@section('page-title', 'Tulis Artikel Baru')

@section('extra-css')
<style>
    .form-wrapper {
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 1.8rem;
    }

    .form-label {
        display: block;
        color: #ff85b3;
        font-weight: 600;
        margin-bottom: 0.6rem;
        font-size: 1rem;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.9rem 1.2rem;
        border: 2px solid #ffe5f1;
        border-radius: 10px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s;
        background: #fef6fb;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #ff85b3;
        background: white;
    }

    .form-textarea {
        min-height: 250px;
        resize: vertical;
    }

    .form-hint {
        font-size: 0.85rem;
        color: #999;
        margin-top: 0.4rem;
    }

    .error-msg {
        color: #ff5c99;
        font-size: 0.9rem;
        margin-top: 0.4rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 2px solid #ffe5f1;
    }

    .btn-submit,
    .btn-cancel {
        padding: 0.9rem 2.5rem;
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
        background: #ff85b3;
        color: white;
    }

    .btn-submit:hover {
        background: #ff5c99;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 133, 179, 0.3);
    }

    .btn-cancel {
        background: #f0f0f0;
        color: #666;
    }

    .btn-cancel:hover {
        background: #e0e0e0;
    }
</style>
@endsection

@section('content')
<div class="form-wrapper">
    <form action="{{ route('admin.articles.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label" for="judul">📝 Judul Artikel</label>
            <input 
                type="text" 
                id="judul" 
                name="judul" 
                class="form-input" 
                value="{{ old('judul') }}" 
                placeholder="Masukkan judul artikel yang menarik..."
                required
            >
            @error('judul')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="penulis">✍️ Nama Penulis</label>
            <input 
                type="text" 
                id="penulis" 
                name="penulis" 
                class="form-input" 
                value="{{ old('penulis') }}" 
                placeholder="Nama penulis artikel"
                required
            >
            @error('penulis')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="kategori">🏷️ Kategori</label>
            <input 
                type="text" 
                id="kategori" 
                name="kategori" 
                class="form-input" 
                value="{{ old('kategori') }}" 
                placeholder="Contoh: Kecantikan, Tips & Trik, Lifestyle"
            >
            <div class="form-hint">Opsional - Bantu pembaca menemukan artikel dengan kategori</div>
            @error('kategori')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="tanggal_publikasi">📅 Tanggal Publikasi</label>
            <input 
                type="date" 
                id="tanggal_publikasi" 
                name="tanggal_publikasi" 
                class="form-input" 
                value="{{ old('tanggal_publikasi', date('Y-m-d')) }}" 
                required
            >
            @error('tanggal_publikasi')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="isi">📄 Isi Artikel</label>
            <textarea 
                id="isi" 
                name="isi" 
                class="form-textarea" 
                placeholder="Tulis konten artikelmu di sini..."
                required
            >{{ old('isi') }}</textarea>
            @error('isi')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">💾 Simpan Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="btn-cancel">❌ Batal</a>
        </div>
    </form>
</div>
@endsection