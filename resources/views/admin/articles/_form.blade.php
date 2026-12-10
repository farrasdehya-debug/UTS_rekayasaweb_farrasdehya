<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label fw-semibold small">Judul Artikel <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="category" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @php
                $categories = ['Tips Fotografi', 'Eksplorasi Alam', 'Konservasi', 'Berita Galeri', 'Review Gear'];
                $selectedCategory = old('category', $article->category ?? '');
            @endphp
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label fw-semibold small">Penulis <span class="text-danger">*</span></label>
        <input type="text" id="author" name="author" value="{{ old('author', $article->author ?? '') }}" class="form-control @error('author') is-invalid @enderror" required>
        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="published_at" class="form-label fw-semibold small">Tanggal Terbit</label>
        <input type="date" id="published_at" name="published_at" value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold small">
            Gambar Sampul {{ isset($article) ? '(Kosongkan jika tidak ingin mengganti)' : '' }}
            @if(!isset($article)) <span class="text-danger">*</span> @endif
        </label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" {{ isset($article) ? '' : 'required' }}>
        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 3 MB.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if(isset($article) && $article->image)
            <div class="mt-2">
                <img src="{{ asset('assets/images/' . $article->image) }}" alt="{{ $article->title }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="content" class="form-label fw-semibold small">Isi Artikel <span class="text-danger">*</span></label>
        <textarea id="content" name="content" rows="7" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content ?? '') }}</textarea>
        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
