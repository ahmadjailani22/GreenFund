# Sistem Upload Gambar Pohon - GreenFund

## Ringkasan
Sistem lengkap untuk upload, penyimpanan, dan tampilannya gambar pohon dari halaman admin dashboard.

## Fitur yang Tersedia

### 1. **Admin Trees Gallery** (`/admin/trees`)
- Tampilan galeri semua pohon yang sudah disimpan
- Menampilkan gambar pohon dari database
- Status badge (Ditanam/Disetujui)
- Tombol: Lihat, Edit, Hapus
- Modal form untuk tambah pohon baru langsung dari halaman ini

### 2. **Modal Upload Form**
- Form upload pohon dalam modal dialog
- Input yang diperlukan:
  - Jenis Pohon (tree_type) *
  - Kode Pohon (tree_code) - unik *
  - Latitude (lat) *
  - Longitude (lng) *
  - Status Pohon (planted/approved)
  - Foto Pohon (image) - opsional
- Preview gambar sebelum submit
- Validasi form lengkap

### 3. **Create Form** (`/trees/create`)
- Form lengkap untuk tambah pohon dengan upload gambar
- Drag & drop support
- Live preview
- Validasi file (JPG, PNG, GIF, maks 2MB)

## Struktur Database

### Tabel: trees
```
- id (PK)
- tree_type (string)
- tree_code (string, unique)
- lat (decimal)
- lng (decimal)
- image (string, nullable) - path file di storage
- status (enum: planted, approved)
- planted_by (user_id)
- donation_id (nullable)
- created_at
- updated_at
```

## Alur Kerja

### 1. Admin Upload Pohon
```
Admin Dashboard → Klik "Kelola Pohon" 
  → Tampil halaman admin/trees dengan galeri
  → Klik "Tambah Pohon Baru"
  → Modal form terbuka
  → Isi form + pilih gambar
  → Klik "Simpan Pohon"
  → Data + gambar tersimpan ke database dan storage
  → Halaman reload, pohon baru tampil di galeri
```

### 2. Upload Gambar Flow
```
Form submit → TreeController::adminStore()
  → Validasi input
  → Jika ada image:
     → Storage::disk('public')->store('trees', public)
     → Path disimpan ke database (kolom image)
  → Tree::create() dengan semua data
  → Redirect ke /admin/trees dengan success message
```

### 3. Display Gambar
```
Admin melihat galeri → Loop semua trees
  → Jika tree->image ada:
     → <img src="storage/{tree->image}">
  → Jika tidak ada:
     → Placeholder dengan icon tree
```

## File-File Penting

### Controllers
- `app/Http/Controllers/TreeController.php`
  - `adminIndex()` - Tampil galeri admin
  - `adminStore()` - Simpan pohon dari modal
  - `create()` - Form create pohon
  - `store()` - Simpan pohon
  - `edit()` - Edit foto pohon
  - `update()` - Update foto
  - `destroy()` - Hapus pohon

### Views
- `resources/views/admin/trees.blade.php` - Halaman utama galeri admin
- `resources/views/admin/trees-modal.blade.php` - Modal form upload
- `resources/views/trees/create.blade.php` - Form create pohon lengkap
- `resources/views/trees/index.blade.php` - Daftar pohon user
- `resources/views/trees/show.blade.php` - Detail pohon + foto
- `resources/views/trees/edit.blade.php` - Edit foto pohon

### Routes
```php
GET  /admin/trees                    → admin.trees.index
POST /admin/trees                    → admin.trees.store
GET  /trees/create                   → trees.create
POST /trees                          → trees.store
GET  /trees                          → trees.index
GET  /trees/{tree}                   → trees.show
GET  /trees/{tree}/edit              → trees.edit
PUT  /trees/{tree}                   → trees.update
DELETE /trees/{tree}                 → trees.destroy
```

### Storage
```
storage/app/public/trees/
  ├── .gitkeep
  └── {tree_code}-{random}.jpg (gambar pohon tersimpan di sini)
```

## Validasi File

### Image Validation Rules
```php
'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
```
- Format: JPEG, PNG, GIF
- Ukuran maksimal: 2MB
- Opsional (nullable)

### Form Validation Rules
```php
'tree_type'   => 'required|string|max:255'
'tree_code'   => 'required|string|unique:trees,tree_code|max:255'
'lat'         => 'required|numeric|between:-90,90'
'lng'         => 'required|numeric|between:-180,180'
'status'      => 'required|in:planted,approved'
'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
```

## Cara Menggunakan

### 1. Masuk ke Admin Dashboard
```
URL: http://localhost:8000
User: admin (email: april23042005@gmail.com)
```

### 2. Klik "Kelola Pohon"
Di halaman admin dashboard, cari card "Kelola Pohon" dan klik

### 3. Tambah Pohon Baru
- Klik tombol "Tambah Pohon Baru" di sudut kanan atas
- Modal form terbuka

### 4. Isi Form
- Masukkan jenis pohon (wajib)
- Masukkan kode pohon unik (wajib)
- Masukkan koordinat latitude & longitude (wajib)
- Pilih status pohon
- Upload foto pohon (opsional)

### 5. Preview Gambar
- Setelah memilih gambar, preview otomatis tampil
- Verifikasi gambar sudah benar

### 6. Simpan
- Klik tombol "Simpan Pohon"
- Proses upload berjalan
- Halaman reload otomatis
- Pohon baru tampil di galeri dengan gambarnya

## Troubleshooting

### Gambar tidak tampil
**Kemungkinan penyebab:**
1. Gambar belum ter-upload dengan benar
2. Path gambar di database salah
3. Symlink storage tidak aktif

**Solusi:**
```bash
# Buat ulang symlink
php artisan storage:link

# Pastikan folder storage/app/public/trees writable
chmod -R 775 storage/app/public/trees
```

### Upload gagal
**Kemungkinan penyebab:**
1. Ukuran file terlalu besar (> 2MB)
2. Format file tidak didukung
3. Storage penuh

**Solusi:**
- Gunakan gambar JPEG/PNG/GIF
- Kompres gambar hingga < 2MB
- Periksa space disk tersedia

### Form tidak ter-submit
**Kemungkinan penyebab:**
1. Browser cache
2. JavaScript error
3. CSRF token invalid

**Solusi:**
- Clear browser cache
- Cek console browser (F12)
- Refresh halaman

## Performance Tips

1. **Kompresi Gambar**
   - Gunakan tool online untuk kompresi
   - Target: < 500KB per gambar

2. **Cleanup Lama**
   - Hapus gambar pohon yang sudah di-archive
   - Bersihkan storage secara berkala

3. **Backup**
   - Backup storage/app/public/trees secara berkala
   - Storage images penting untuk data integritas

## Security

- Validasi file type dan size
- File disimpan di storage private (tidak langsung di public folder)
- Akses melalui symlink yang aman
- User hanya bisa upload jika authenticated + authorized (admin)

## Maintenance

### Daily
- Monitor storage space
- Check error logs

### Weekly
- Verify gambar dapat di-load
- Check database integrity

### Monthly
- Archive old images
- Backup storage folder
- Verify symlink masih aktif
