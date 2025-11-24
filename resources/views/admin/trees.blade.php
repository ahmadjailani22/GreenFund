<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pohon - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f5f1;
            font-family: 'Segoe UI', sans-serif;
        }

        header {
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 15px 30px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
        }

        .page-container {
            margin-top: 80px;
            padding: 30px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h1 {
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .tree-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .tree-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
        }

        .tree-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        .tree-image-wrapper {
            position: relative;
            width: 100%;
            height: 250px;
            background: #f0f0f0;
            overflow: hidden;
        }

        .tree-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .tree-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f0f0f0 0%, #e0e0e0 100%);
            color: #999;
            font-size: 3rem;
        }

        .tree-status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-planted {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .tree-info {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .tree-type {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .tree-code {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 12px;
            word-break: break-all;
        }

        .tree-location {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tree-actions {
            margin-top: auto;
            display: flex;
            gap: 8px;
        }

        .btn-small {
            padding: 8px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-view {
            background: #28a745;
            color: white;
        }

        .btn-view:hover {
            background: #218838;
            color: white;
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
        }

        .btn-edit:hover {
            background: #ffb300;
            color: #333;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
            color: white;
        }

        .add-tree-btn {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .add-tree-btn:hover {
            background: #218838;
            color: white;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #666;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
            margin-bottom: 20px;
        }

        .alert {
            margin-bottom: 30px;
        }

        .footer {
            background: #1f2a24;
            color: white;
            text-align: center;
            padding: 40px 0;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            .tree-gallery {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('dashboard') }}" class="logo" style="font-weight: bold; font-size: 1.5rem; color: #28a745; text-decoration: none;">
                GreenFund
            </a>
            <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #666;">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </header>

    <div class="page-container">
        <div class="header-section">
            <h1><i class="bi bi-tree"></i> Kelola Pohon</h1>
            <button type="button" class="add-tree-btn" data-bs-toggle="modal" data-bs-target="#addTreeModal">
                <i class="bi bi-plus-circle"></i> Tambah Pohon Baru
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($trees->count() > 0)
            <div class="tree-gallery">
                @foreach ($trees as $tree)
                    <div class="tree-card">
                        <div class="tree-image-wrapper">
                            @if ($tree->image)
                                <img src="{{ asset('storage/' . $tree->image) }}" alt="{{ $tree->tree_type }}" class="tree-image">
                            @else
                                <div class="tree-image-placeholder">
                                    <i class="bi bi-tree"></i>
                                </div>
                            @endif
                            <span class="tree-status-badge status-{{ strtolower($tree->status) }}">
                                {{ ucfirst($tree->status) }}
                            </span>
                        </div>

                        <div class="tree-info">
                            <div class="tree-type">{{ $tree->tree_type }}</div>
                            <div class="tree-code">
                                <strong>Kode:</strong> {{ $tree->tree_code }}
                            </div>
                            <div class="tree-location">
                                <i class="bi bi-geo-alt"></i>
                                {{ number_format($tree->lat, 6) }}, {{ number_format($tree->lng, 6) }}
                            </div>

                            <div class="tree-actions">
                                <a href="{{ route('trees.show', $tree) }}" class="btn-small btn-view">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <a href="{{ route('admin.trees.edit', $tree) }}" class="btn-small btn-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('trees.destroy', $tree) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin ingin menghapus pohon ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small btn-delete w-100">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="tree-gallery">
                <div class="empty-state">
                    <i class="bi bi-tree"></i>
                    <h3>Belum Ada Pohon</h3>
                    <p>Mulai tambahkan pohon baru untuk penghijauan Indonesia</p>
                    <a href="{{ route('trees.create') }}" class="add-tree-btn">
                        <i class="bi bi-plus-circle"></i> Tambah Pohon Pertama
                    </a>
                </div>
            </div>
        @endif
    </div>

    <footer class="footer">
        <p class="mb-1">© 2025 GreenFund - Bersama Kita Hijaukan Indonesia</p>
        <small>Aksi nyata, dampak nyata 🌍</small>
    </footer>

    @include('admin.trees-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
