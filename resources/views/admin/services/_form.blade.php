<div class="row g-3">
    <div class="col-md-7">
        <label for="name" class="form-label fw-semibold small">Nama Produk / Layanan <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label for="category" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @php
                $categories = ['Ekspedisi Foto', 'Workshop', 'Produk Cetak', 'Lisensi Digital', 'Konsultasi'];
                $selectedCategory = old('category', $service->category ?? '');
            @endphp
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="price" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="price" name="price" min="0" value="{{ old('price', $service->price ?? '') }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="duration" class="form-label fw-semibold small">Durasi / Estimasi Pengerjaan</label>
        <input type="text" id="duration" name="duration" value="{{ old('duration', $service->duration ?? '') }}" placeholder="Contoh: 3 Hari 2 Malam" class="form-control @error('duration') is-invalid @enderror">
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold small">
            Upload Gambar {{ isset($service) ? '(Kosongkan jika tidak ingin mengganti)' : '' }}
            @if(!isset($service)) <span class="text-danger">*</span> @endif
        </label>
        <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" {{ isset($service) ? '' : 'required' }}>
        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 3 MB.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if(isset($service) && $service->image)
            <div class="mt-2">
                <img src="{{ asset('assets/images/' . $service->image) }}" alt="{{ $service->name }}" class="rounded-3 border" style="height: 110px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Deskripsi Layanan <span class="text-danger">*</span></label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="is_featured" name="is_featured" {{ old('is_featured', $service->is_featured ?? false) ? 'checked' : '' }}>
            <label class="form-check-label small fw-semibold" for="is_featured">
                Tampilkan sebagai Layanan Unggulan
            </label>
        </div>
    </div>
</div>
