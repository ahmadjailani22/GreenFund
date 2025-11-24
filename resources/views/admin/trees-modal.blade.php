<div class="modal fade" id="addTreeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-tree"></i> Tambah Pohon Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.trees.store') }}" method="POST" enctype="multipart/form-data" id="addTreeForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="tree_type" class="form-label">Jenis Pohon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tree_type') is-invalid @enderror" id="tree_type" name="tree_type" placeholder="Contoh: Pohon Jati" required>
                        @error('tree_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tree_code" class="form-label">Kode Pohon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('tree_code') is-invalid @enderror" id="tree_code" name="tree_code" placeholder="Contoh: TREE-2025-001" required>
                        @error('tree_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info" role="alert" style="margin-bottom: 15px;">
                        <i class="bi bi-info-circle"></i> <strong>Lokasi Penanaman Pohon:</strong> Masukkan koordinat lokasi awal pohon ditanam
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="lat" class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control @error('lat') is-invalid @enderror" id="lat" name="lat" placeholder="-6.2088" required>
                                @error('lat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="lng" class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control @error('lng') is-invalid @enderror" id="lng" name="lng" placeholder="106.8456" required>
                                @error('lng')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="planted">Ditanam</option>
                            <option value="approved">Disetujui</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="image" class="form-label">Foto Pohon</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks. 2MB)</small>
                        @error('image')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                        <div id="previewContainer" style="margin-top: 15px; display: none;">
                            <img id="previewImage" src="#" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan Pohon</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('previewImage');
    const previewContainer = document.getElementById('previewContainer');

    imageInput.addEventListener('change', function(e) {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
