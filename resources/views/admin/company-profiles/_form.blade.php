<div class="row g-3">
    <div class="col-md-6">
        <label for="company_name" class="form-label fw-semibold small">Nama Perusahaan <span class="text-danger">*</span></label>
        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $companyProfile->company_name ?? '') }}" class="form-control @error('company_name') is-invalid @enderror" required>
        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="tagline" class="form-label fw-semibold small">Tagline <span class="text-danger">*</span></label>
        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $companyProfile->tagline ?? '') }}" class="form-control @error('tagline') is-invalid @enderror" required>
        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label fw-semibold small">Email Resmi <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $companyProfile->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="phone" class="form-label fw-semibold small">Nomor Telepon <span class="text-danger">*</span></label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $companyProfile->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="founded_year" class="form-label fw-semibold small">Tahun Berdiri</label>
        <input type="text" id="founded_year" name="founded_year" value="{{ old('founded_year', $companyProfile->founded_year ?? '') }}" placeholder="Contoh: 2021" class="form-control @error('founded_year') is-invalid @enderror">
        @error('founded_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label fw-semibold small">Alamat Lengkap <span class="text-danger">*</span></label>
        <input type="text" id="address" name="address" value="{{ old('address', $companyProfile->address ?? '') }}" class="form-control @error('address') is-invalid @enderror" required>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Deskripsi Perusahaan <span class="text-danger">*</span></label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $companyProfile->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="vision" class="form-label fw-semibold small">Visi</label>
        <textarea id="vision" name="vision" rows="3" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $companyProfile->vision ?? '') }}</textarea>
        @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="mission" class="form-label fw-semibold small">Misi</label>
        <textarea id="mission" name="mission" rows="3" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $companyProfile->mission ?? '') }}</textarea>
        @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="logo" class="form-label fw-semibold small">Logo / Foto Sampul Perusahaan (Opsional)</label>
        <input type="file" id="logo" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 3 MB.</div>
        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if(isset($companyProfile) && $companyProfile->logo)
            <div class="mt-2">
                <img src="{{ asset('assets/images/' . $companyProfile->logo) }}" alt="{{ $companyProfile->company_name }}" class="rounded-3 border" style="height: 100px; object-fit: cover;">
            </div>
        @endif
    </div>
</div>
