<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pohon - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f5f1;
            font-family: 'Segoe UI', sans-serif;
        }

        .edit-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .edit-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #28a745;
        }

        .edit-header h2 {
            margin: 0;
            color: #333;
            font-weight: 700;
        }

        .edit-header i {
            font-size: 2rem;
            color: #28a745;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .form-section h5 {
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section h5 i {
            color: #28a745;
            font-size: 1.2rem;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .image-preview-container {
            position: relative;
            margin-bottom: 15px;
        }

        .image-preview {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }

        .image-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            display: none;
        }

        .file-input-label {
            display: block;
            padding: 15px;
            background: #f0fdf4;
            border: 2px dashed #28a745;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-input-label:hover {
            background: #e8f5e9;
            border-color: #16a34a;
        }

        .file-input-label i {
            font-size: 1.5rem;
            color: #28a745;
            margin-right: 8px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }

        .btn-custom {
            flex: 1;
            padding: 12px 20px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-save {
            background: #28a745;
            color: white;
        }

        .btn-save:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .btn-cancel {
            background: #e9ecef;
            color: #374151;
        }

        .btn-cancel:hover {
            background: #dee2e6;
            transform: translateY(-2px);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .location-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 576px) {
            .edit-container {
                margin: 20px;
                padding: 20px;
            }

            .location-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="edit-header">
            <i class="bi bi-tree-fill"></i>
            <h2>Edit Pohon</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i>
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.trees.update', $tree) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h5><i class="bi bi-info-circle"></i> Informasi Pohon</h5>
                
                <div class="mb-3">
                    <label class="form-label">Jenis Pohon</label>
                    <input type="text" name="tree_type" class="form-control" value="{{ old('tree_type', $tree->tree_type) }}" required>
                    @error('tree_type')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Pohon</label>
                    <input type="text" name="tree_code" class="form-control" value="{{ old('tree_code', $tree->tree_code) }}" required>
                    @error('tree_code')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Spesies</label>
                    <input type="text" name="species" class="form-control" value="{{ old('species', $tree->species) }}">
                    @error('species')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Tanam</label>
                    <input type="date" name="sapling_date" class="form-control" value="{{ old('sapling_date', $tree->sapling_date) }}">
                    @error('sapling_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h5><i class="bi bi-geo-alt"></i> Lokasi Penanaman Pohon</h5>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                    <i class="bi bi-info-circle"></i> Masukkan koordinat lokasi awal pohon ditanam
                </p>
                
                <div class="location-grid">
                    <div class="mb-3">
                        <label class="form-label">Latitude <span style="color: #dc3545;">*</span></label>
                        <input type="number" name="lat" id="adminLatInput" class="form-control" step="any" value="{{ old('lat', $tree->lat) }}" required>
                        <small class="text-muted">Contoh: -6.2088</small>
                        @error('lat')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Longitude <span style="color: #dc3545;">*</span></label>
                        <input type="number" name="lng" id="adminLngInput" class="form-control" step="any" value="{{ old('lng', $tree->lng) }}" required>
                        <small class="text-muted">Contoh: 106.8456</small>
                        @error('lng')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <a href="javascript:void(0)" id="adminMapsLink" class="btn btn-sm btn-outline-success" style="text-decoration: none;">
                        <i class="bi bi-map"></i> Verifikasi di Google Maps
                    </a>
                </div>
            </div>

            <div class="form-section">
                <h5><i class="bi bi-bookmark"></i> Status</h5>
                
                <div class="mb-3">
                    <label class="form-label">Status Pohon</label>
                    <select name="status" class="form-select" required>
                        <option value="">Pilih status</option>
                        <option value="planted" {{ old('status', $tree->status) == 'planted' ? 'selected' : '' }}>Ditanam</option>
                        <option value="growing" {{ old('status', $tree->status) == 'growing' ? 'selected' : '' }}>Berkembang</option>
                        <option value="approved" {{ old('status', $tree->status) == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="dead" {{ old('status', $tree->status) == 'dead' ? 'selected' : '' }}>Mati</option>
                        <option value="harvested" {{ old('status', $tree->status) == 'harvested' ? 'selected' : '' }}>Dipanen</option>
                    </select>
                    @error('status')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h5><i class="bi bi-image"></i> Foto Pohon</h5>

                @if ($tree->image)
                    <div class="image-preview-container">
                        <img src="{{ asset('storage/' . $tree->image) }}" alt="Tree" class="image-preview">
                        <div class="image-badge">Foto Saat Ini</div>
                    </div>
                @else
                    <div class="image-preview-container">
                        <img src="https://via.placeholder.com/400x250?text=No+Photo" alt="No Photo" class="image-preview">
                    </div>
                @endif

                <div class="file-input-wrapper">
                    <input type="file" name="image" id="imageInput" accept="image/*">
                    <label for="imageInput" class="file-input-label">
                        <i class="bi bi-cloud-upload"></i>
                        Klik atau drag foto untuk mengunggah
                    </label>
                </div>
                <small class="text-muted d-block mt-2">Format: JPEG, PNG, JPG, GIF | Maksimal 2MB</small>
                @error('image')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-custom btn-save">
                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.trees.index') }}" class="btn-custom btn-cancel">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const imageInput = document.getElementById('imageInput');
        const imagePreviewContainer = document.querySelector('.image-preview-container');
        const latInput = document.getElementById('adminLatInput');
        const lngInput = document.getElementById('adminLngInput');
        const mapsLink = document.getElementById('adminMapsLink');

        function updateAdminMapsLink() {
            const lat = latInput.value;
            const lng = lngInput.value;
            if (lat && lng) {
                mapsLink.href = `https://www.google.com/maps?q=${lat},${lng}`;
                mapsLink.target = '_blank';
            }
        }

        latInput.addEventListener('change', updateAdminMapsLink);
        lngInput.addEventListener('change', updateAdminMapsLink);
        updateAdminMapsLink();

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = imagePreviewContainer.querySelector('img');
                    img.src = event.target.result;
                    const badge = imagePreviewContainer.querySelector('.image-badge');
                    if (badge) {
                        badge.textContent = 'Foto Baru';
                    }
                };
                reader.readAsDataURL(file);
            }
        });

        const fileLabel = document.querySelector('.file-input-label');
        fileLabel.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileLabel.style.background = '#e8f5e9';
            fileLabel.style.borderColor = '#16a34a';
        });

        fileLabel.addEventListener('dragleave', () => {
            fileLabel.style.background = '#f0fdf4';
            fileLabel.style.borderColor = '#28a745';
        });

        fileLabel.addEventListener('drop', (e) => {
            e.preventDefault();
            fileLabel.style.background = '#f0fdf4';
            fileLabel.style.borderColor = '#28a745';
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                imageInput.files = files;
                imageInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    </script>
</body>
</html>
