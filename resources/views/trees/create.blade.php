<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pohon Baru - GreenFund</title>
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

        .form-container {
            margin-top: 80px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
        }

        .card-form {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: white;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-header-form {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 25px;
        }

        .card-header-form h3 {
            margin: 0;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
            display: block;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            padding: 12px 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            outline: none;
        }

        .preview-container {
            margin-top: 20px;
            display: none;
        }

        .preview-image {
            width: 100%;
            max-width: 300px;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #28a745;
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
            padding: 30px;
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
            font-size: 2.5rem;
            color: #28a745;
            margin-bottom: 10px;
            display: block;
        }

        .file-input-label .label-text {
            color: #333;
            font-weight: 600;
        }

        .file-input-label .label-sub {
            color: #999;
            font-size: 0.9rem;
            margin-top: 8px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-submit {
            background: #28a745;
            color: white;
            border: none;
            padding: 13px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            flex: 1;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-submit:hover {
            background: #218838;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 13px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .required {
            color: #dc3545;
        }

        .form-text {
            font-size: 0.85rem;
            color: #999;
            margin-top: 5px;
        }

        .footer {
            background: #1f2a24;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('dashboard') }}" class="logo">GreenFund</a>
    </header>

    <div class="form-container">
        <div class="card-form">
            <div class="card-header-form">
                <h3>
                    <i class="bi bi-tree"></i> Tambah Pohon Baru
                </h3>
            </div>

            <div class="card-body-form">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-exclamation-circle"></i> Terjadi Kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('trees.store') }}" method="POST" enctype="multipart/form-data" id="treeForm">
                    @csrf

                    <div class="form-group">
                        <label class="form-label" for="tree_type">
                            <i class="bi bi-leaf"></i> Jenis Pohon <span class="required">*</span>
                        </label>
                        <input type="text" id="tree_type" name="tree_type" class="form-control @error('tree_type') is-invalid @enderror" 
                               placeholder="Contoh: Pohon Jati, Pohon Mahoni" value="{{ old('tree_type') }}" required>
                        <div class="form-text">Masukkan nama atau jenis pohon yang ingin ditanam</div>
                        @error('tree_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tree_code">
                            <i class="bi bi-code-square"></i> Kode Pohon <span class="required">*</span>
                        </label>
                        <input type="text" id="tree_code" name="tree_code" class="form-control @error('tree_code') is-invalid @enderror" 
                               placeholder="Contoh: TREE-2025-001" value="{{ old('tree_code') }}" required>
                        <div class="form-text">Kode unik untuk identifikasi pohon</div>
                        @error('tree_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info" style="margin-bottom: 20px;">
                        <i class="bi bi-info-circle"></i> <strong>Lokasi Penanaman Pohon:</strong> Masukkan koordinat lokasi awal pohon ditanam
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="lat">
                                    <i class="bi bi-geo-alt"></i> Latitude <span class="required">*</span>
                                </label>
                                <input type="number" id="lat" name="lat" step="any" class="form-control @error('lat') is-invalid @enderror" 
                                       placeholder="-6.2088" value="{{ old('lat') }}" required>
                                <div class="form-text">Contoh: -6.2088</div>
                                @error('lat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" for="lng">
                                    <i class="bi bi-geo-alt"></i> Longitude <span class="required">*</span>
                                </label>
                                <input type="number" id="lng" name="lng" step="any" class="form-control @error('lng') is-invalid @enderror" 
                                       placeholder="106.8456" value="{{ old('lng') }}" required>
                                <div class="form-text">Contoh: 106.8456</div>
                                @error('lng')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">
                            <i class="bi bi-info-circle"></i> Status Pohon
                        </label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="planted" {{ old('status') === 'planted' ? 'selected' : '' }}>Ditanam</option>
                            <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-image"></i> Foto Pohon
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" id="image" name="image" accept="image/*" class="@error('image') is-invalid @enderror">
                            <label for="image" class="file-input-label" id="imageLabel">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <div class="label-text">Pilih atau drag & drop gambar pohon</div>
                                <div class="label-sub">Format: JPG, PNG, GIF (Maks. 2MB)</div>
                            </label>
                        </div>
                        @error('image')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror

                        <div id="previewContainer" class="preview-container">
                            <h6>Preview Foto:</h6>
                            <img id="previewImage" src="#" alt="Preview" class="preview-image">
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-circle"></i> Simpan Pohon
                        </button>
                        <a href="{{ route('trees.index') }}" class="btn-cancel">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p class="mb-1">© 2025 GreenFund - Bersama Kita Hijaukan Indonesia</p>
        <small>Aksi nyata, dampak nyata 🌍</small>
    </footer>

    <script>
        const imageInput = document.getElementById('image');
        const previewImage = document.getElementById('previewImage');
        const previewContainer = document.getElementById('previewContainer');
        const imageLabel = document.getElementById('imageLabel');

        imageInput.addEventListener('change', function(e) {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    previewContainer.style.display = 'block';
                    imageLabel.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });

        imageLabel.addEventListener('dragover', function(e) {
            e.preventDefault();
            imageLabel.style.background = '#e7f5e7';
        });

        imageLabel.addEventListener('dragleave', function(e) {
            e.preventDefault();
            imageLabel.style.background = '#f8f9fa';
        });

        imageLabel.addEventListener('drop', function(e) {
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
