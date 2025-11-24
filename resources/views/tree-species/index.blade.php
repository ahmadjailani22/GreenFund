<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jenis Pohon - GreenFund</title>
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

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #1f2a24 0%, #2d3e36 100%);
            color: white;
        }

        .table tbody tr {
            border-bottom: 1px solid #eee;
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background: #f9f9f9;
        }

        .species-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .price-badge {
            background: #84cc16;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-view {
            background: #3b82f6;
            border: none;
            color: white;
        }

        .btn-view:hover {
            background: #2563eb;
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            border: none;
            color: white;
        }

        .btn-edit:hover {
            background: #d97706;
            color: white;
        }

        .btn-delete {
            background: #ef4444;
            border: none;
            color: white;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
        }

        .btn-add {
            background: #22c55e;
            border: none;
            color: white;
            font-weight: 600;
        }

        .btn-add:hover {
            background: #16a34a;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .section-title {
            font-weight: 700;
            color: #1f2a24;
            margin-bottom: 20px;
        }

        .section-title i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }

            .btn-view, .btn-edit, .btn-delete {
                width: 100%;
            }

            .table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

    <div class="header-top">
        <div class="container-wrapper">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0"><i class="bi bi-tree"></i> Kelola Jenis Pohon</h1>
                <div class="gap-2 d-flex">
                    <a href="{{ route('tree-species.create') }}" class="btn btn-add">
                        <i class="bi bi-plus-circle"></i> Tambah Jenis Pohon
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($species->count() > 0)
        <div>
            <h5 class="section-title">
                <i class="bi bi-collection" style="color: #22c55e;"></i> Daftar Jenis Pohon ({{ $species->count() }})
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="5%">ID</th>
                                <th width="5%">Gambar</th>
                                <th width="20%">Nama Pohon</th>
                                <th width="30%">Deskripsi</th>
                                <th width="15%">Harga Donasi</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($species as $item)
                            <tr>
                                <td class="align-middle">
                                    <strong>#{{ $item->id }}</strong>
                                </td>
                                <td class="align-middle">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="species-image">
                                    @else
                                        <div class="species-image d-flex align-items-center justify-content-center" style="background: #eee;">
                                            <i class="bi bi-image" style="color: #999;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <strong>{{ $item->name }}</strong>
                                </td>
                                <td class="align-middle">
                                    <small>{{ Str::limit($item->description ?? '-', 50) }}</small>
                                </td>
                                <td class="align-middle">
                                    <span class="price-badge">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <div class="action-buttons">
                                        <a href="{{ route('tree-species.edit', $item->id) }}" class="btn btn-sm btn-edit" title="Edit Jenis Pohon">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('tree-species.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus jenis pohon ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-delete" title="Hapus Jenis Pohon">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="table-card">
            <div style="text-align: center; color: #999; padding: 40px 20px;">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-3">Belum ada jenis pohon. <a href="{{ route('tree-species.create') }}">Tambah sekarang</a></p>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
