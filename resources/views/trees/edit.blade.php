<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Pohon - GreenFund</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f5f1;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            width: 100%;
            height: 60px;
            background-color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-weight: bold;
            font-size: 1.5rem;
            color: #28a745;
        }

        .tree-edit-container {
            margin-top: 80px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
        }

        .card-edit {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: white;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-header-edit {
            background: #28a745;
            color: white;
            padding: 20px;
        }

        .card-header-edit h3 {
            margin: 0;
            font-weight: 700;
        }

        .card-body-edit {
            padding: 30px;
        }

        .preview-image {
            width: 100%;
            max-width: 400px;
            height: 300px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            padding: 10px 15px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .btn-upload {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            width: 100%;
        }

        .btn-upload:hover {
            background: #218838;
            color: white;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            width: 100%;
            margin-top: 10px;
        }

        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: block;
            padding: 20px;
            background: #f8f9fa;
            border: 2px dashed #28a745;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: background 0.3s;
        }

        .file-input-label:hover {
            background: #e7f5e7;
        }

        .file-input-label i {
            font-size: 2rem;
            color: #28a745;
            margin-right: 10px;
        }

        .info-tree {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info-tree p {
            margin: 5px 0;
            color: #666;
        }

        .info-tree strong {
            color: #333;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('dashboard') }}" class="logo">GreenFund</a>
    </header>

    <div class="tree-edit-container">
        <div class="card-edit">
            <div class="card-header-edit">
                <h3><i class="bi bi-image"></i> Edit Foto Pohon</h3>
            </div>

            <div class="card-body-edit">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="info-tree">
                    <p><strong>Jenis Pohon:</strong> {{ $tree->tree_type }}</p>
                    <p><strong>Kode Pohon:</strong> {{ $tree->tree_code ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($tree->status) }}</span></p>
                </div>

                <form action="{{ route('trees.update', $tree) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div style="background: #f0fdf4; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                        <h5 style="margin-top: 0; color: #28a745;"><i class="bi bi-geo-alt"></i> Edit Lokasi Penanaman Pohon</h5>
                        <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                            <i class="bi bi-info-circle"></i> Perbarui koordinat lokasi awal pohon ditanam
                        </p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Latitude <span style="color: #dc3545;">*</span></label>
                                    <input type="number" name="lat" id="latInput" class="form-control @error('lat') is-invalid @enderror" 
                                           step="any" value="{{ old('lat', $tree->lat) }}" required>
                                    <small class="text-muted">Contoh: -6.2088</small>
                                    @error('lat')
                                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Longitude <span style="color: #dc3545;">*</span></label>
                                    <input type="number" name="lng" id="lngInput" class="form-control @error('lng') is-invalid @enderror" 
                                           step="any" value="{{ old('lng', $tree->lng) }}" required>
                                    <small class="text-muted">Contoh: 106.8456</small>
                                    @error('lng')
                                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="javascript:void(0)" id="mapsLink" class="btn btn-sm btn-outline-success" style="text-decoration: none;">
                                <i class="bi bi-map"></i> Verifikasi di Google Maps
                            </a>
                        </div>
                    </div>

                    <h5 class="mb-3">Foto Saat Ini</h5>
                @if ($tree->image)
                    <img src="{{ asset('storage/' . $tree->image) }}" alt="Current Tree Image" class="preview-image">
                    <p style="font-size: 0.9rem; margin-top: 10px;">
                        <strong>URL Foto:</strong><br>
                        <a href="{{ asset('storage/' . $tree->image) }}" target="_blank" style="color: #28a745; text-decoration: none; word-break: break-all;">
                            {{ asset('storage/' . $tree->image) }}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </p>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Belum ada foto untuk pohon ini
                    </div>
                @endif

                    <div class="form-group">
                        <label for="imageInput" class="form-label">Pilih Foto Baru</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="imageInput" name="image" accept="image/*" class="form-control">
                            <label for="imageInput" class="file-input-label">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <div>Klik untuk memilih foto atau drag & drop gambar di sini</div>
                                <small style="color: #999;">Format: JPG, PNG, GIF (Maks. 2MB)</small>
                            </label>
                        </div>
                    </div>

                    <div id="previewContainer" style="display: none; margin-top: 20px;">
                        <h5>Preview Foto Baru</h5>
                        <img id="previewImage" src="#" alt="Preview" class="preview-image">
                    </div>

                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn-upload">
                            <i class="bi bi-upload"></i> Upload Foto
                        </button>
                        <a href="{{ route('trees.show', $tree) }}" class="btn-cancel" style="text-decoration: none;">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const imageInput = document.getElementById('imageInput');
        const previewImage = document.getElementById('previewImage');
        const previewContainer = document.getElementById('previewContainer');
        const fileInputLabel = document.querySelector('.file-input-label');
        const latInput = document.getElementById('latInput');
        const lngInput = document.getElementById('lngInput');
        const mapsLink = document.getElementById('mapsLink');

        function updateMapsLink() {
            const lat = latInput.value;
            const lng = lngInput.value;
            if (lat && lng) {
                mapsLink.href = `https://www.google.com/maps?q=${lat},${lng}`;
                mapsLink.target = '_blank';
            }
        }

        latInput.addEventListener('change', updateMapsLink);
        lngInput.addEventListener('change', updateMapsLink);
        updateMapsLink();

        imageInput.addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    previewContainer.style.display = 'block';
                    fileInputLabel.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });

        fileInputLabel.addEventListener('dragover', function(e) {
            e.preventDefault();
            fileInputLabel.style.background = '#e7f5e7';
        });

        fileInputLabel.addEventListener('dragleave', function(e) {
            e.preventDefault();
            fileInputLabel.style.background = '#f8f9fa';
        });

        fileInputLabel.addEventListener('drop', function(e) {
            e.preventDefault();
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                imageInput.files = files;
                const event = new Event('change', { bubbles: true });
                imageInput.dispatchEvent(event);
            }
        });
    </script>
</body>
</html>
