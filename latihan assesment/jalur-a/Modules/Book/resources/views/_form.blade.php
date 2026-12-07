@php
    $isEdit = $book->exists;
    $kategoriList = ['Fiksi', 'Non-Fiksi', 'Teknologi', 'Sejarah', 'Sains', 'Pendidikan', 'Komik'];
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Periksa kembali isian Anda:</div>
        <ul class="mb-0 small ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEdit ? route('book.update', $book) : route('book.store') }}"
      method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $book->judul) }}"
                   class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="tahun" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
            <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $book->tahun) }}"
                   min="1900" max="{{ date('Y') + 1 }}"
                   class="form-control @error('tahun') is-invalid @enderror" required>
            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
            <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $book->penulis) }}"
                   class="form-control @error('penulis') is-invalid @enderror" required>
            @error('penulis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
            <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit', $book->penerbit) }}"
                   class="form-control @error('penerbit') is-invalid @enderror" required>
            @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
            <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                <option value="">-- Pilih kategori --</option>
                @foreach ($kategoriList as $kategori)
                    <option value="{{ $kategori }}" @selected(old('kategori', $book->kategori) === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $book->stok ?? 1) }}"
                   min="0" max="999" class="form-control @error('stok') is-invalid @enderror" required>
            @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label for="cover" class="form-label">Cover Buku <span class="text-secondary small">(jpg/png/webp, maks 2 MB)</span></label>
            <div class="d-flex gap-3 align-items-start">
                <img src="{{ $book->cover_url }}" id="cover-preview" alt="preview"
                     class="rounded border" style="width:90px;height:120px;object-fit:cover;">
                <div class="flex-grow-1">
                    <input type="file" name="cover" id="cover" accept="image/*"
                           class="form-control @error('cover') is-invalid @enderror">
                    @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">
                        {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengganti cover.' : 'Opsional. Jika kosong akan memakai placeholder.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Buku' }}
        </button>
        <a href="{{ route('book.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    // Preview cover sebelum di-upload
    $('#cover').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => $('#cover-preview').attr('src', e.target.result);
        reader.readAsDataURL(file);
    });
</script>
@endpush
