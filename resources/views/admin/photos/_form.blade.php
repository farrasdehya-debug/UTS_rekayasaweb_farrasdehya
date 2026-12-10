<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold small">Judul Foto <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $photo->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @php
                $categories = ['Lanskap Pegunungan', 'Bahari & Lautan', 'Satwa Liar', 'Lanskap Air', 'Hutan & Flora', 'Fenomena Alam'];
                $selectedCategory = old('category', $photo->category ?? '');
            @endphp
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="location" class="form-label fw-semibold small">Lokasi Pengambilan <span class="text-danger">*</span></label>
        <input type="text" id="location" name="location" value="{{ old('location', $photo->location ?? '') }}" class="form-control @error('location') is-invalid @enderror" required>
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="photographer" class="form-label fw-semibold small">Nama Fotografer <span class="text-danger">*</span></label>
        <input type="text" id="photographer" name="photographer" value="{{ old('photographer', $photo->photographer ?? '') }}" class="form-control @error('photographer') is-invalid @enderror" required>
        @error('photographer')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold small">
            Upload Gambar {{ isset($photo) ? '(Kosongkan jika tidak ingin mengganti)' : '' }}
            @if(!isset($photo)) <span class="text-danger">*</span> @endif
        </label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" {{ isset($photo) ? '' : 'required' }}>
        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 3 MB.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if(isset($photo) && $photo->image)
            <div class="mt-2">
                <img src="{{ asset('assets/images/' . $photo->image) }}" alt="{{ $photo->title }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Deskripsi Karya <span class="text-danger">*</span></label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $photo->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
