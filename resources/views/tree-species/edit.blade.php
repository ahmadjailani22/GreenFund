<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jenis Pohon - GreenFund</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f5f1;
            font-family: 'Segoe UI', sans-serif;
        }

        .header-top {
            background: white;
            padding: 20px;
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
        }

        .container-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 700px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #1f2a24;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
        }

        .btn-group-custom {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-save {
            background: #22c55e;
            border: none;
            color: white;
            font-weight: 600;
            flex: 1;
        }

        .btn-save:hover {
            background: #16a34a;
            color: white;
        }

        .btn-cancel {
            background: #e5e7eb;
            border: none;
            color: #1f2a24;
            font-weight: 600;
            flex: 1;
        }

        .btn-cancel:hover {
            background: #d1d5db;
            color: #1f2a24;
        }

        .error-alert {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
            color: #dc2626;
        }

        .error-alert li {
            margin-left: 20px;
        }

        .section-title {
            font-weight: 700;
            color: #1f2a24;
            margin-bottom: 30px;
        }

        .image-preview {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            margin-top: 10px;
        }

        .current-image {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 10px;
            background: #f0fdf4;
            border-radius: 8px;
            border: 1px solid #dcfce7;
        }

        .current-image img {
            width: 80px;
            height: 80px;
            border-radius: 6px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="header-top">
        <div class="container-wrapper">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0"><i class="bi bi-pencil-square"></i> Edit Jenis Pohon</h1>
                <a href="{{ route('tree-species.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="container-wrapper">
        <div class="form-card">
            <h5 class="section-title">
                <i class="bi bi-tree" style="color: #22c55e;"></i> {{ $treeSpecies->name }}
            </h5>

            @if ($errors->any())
                <div class="error-alert">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tree-species.update', $treeSpecies) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Nama Pohon <span style="color: #ef4444;">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" 
                           name="name" value="{{ old('name', $treeSpecies->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" 
                              name="description" rows="4">{{ old('description', $treeSpecies->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Harga Donasi (Rp) <span style="color: #ef4444;">*</span></label>
                    <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" 
                           name="price" value="{{ old('price', $treeSpecies->price) }}" required min="0">
                    @error('price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image" class="form-label">Gambar Pohon</label>
                    
                    @if($treeSpecies->image)
                        <div class="current-image">
                            <img src="{{ asset('storage/' . $treeSpecies->image) }}" alt="{{ $treeSpecies->name }}">
                            <div>
                                <small class="text-muted d-block">Gambar saat ini</small>
                                <small class="text-muted">Unggah gambar baru untuk menggantinya</small>
                            </div>
                        </div>
                    @endif

                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" 
                           name="image" accept="image/*">
                    <small class="text-muted d-block mt-2">Format: JPG, PNG, GIF (Maksimal 5MB)</small>
                    <img id="imagePreview" class="image-preview" alt="Preview" style="display:none;">
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="btn-group-custom">
                    <button type="submit" class="btn btn-save">
                        <i class="bi bi-check-circle"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('tree-species.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');

        imageInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
</body>
</html>
