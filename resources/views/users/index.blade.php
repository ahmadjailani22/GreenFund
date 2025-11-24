<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - GreenFund</title>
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

        .table-responsive {
            margin: 0;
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

        .badge-admin {
            background: #3b82f6;
            color: white;
            font-weight: 600;
        }

        .badge-donor {
            background: #84cc16;
            color: white;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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

        .info-cell {
            vertical-align: middle;
        }

        .section-title {
            font-weight: 700;
            color: #1f2a24;
            margin-bottom: 20px;
        }

        .section-title i {
            margin-right: 8px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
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
                <h1 class="h3 mb-0"><i class="bi bi-people"></i> Kelola User</h1>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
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

        @if($users->count() > 0)
        <div>
            <h5 class="section-title">
                <i class="bi bi-people-fill" style="color: #22c55e;"></i> Daftar Pengguna ({{ $users->count() }})
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="5%">ID</th>
                                <th width="20%">Foto Profil</th>
                                <th width="25%">Nama Pengguna</th>
                                <th width="25%">Email</th>
                                <th width="12%">Role</th>
                                <th width="15%">Terdaftar</th>
                                <th width="23%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="info-cell">
                                    <strong>#{{ $user->id }}</strong>
                                </td>
                                <td class="info-cell">
                                    <div class="d-flex align-items-center gap-3" style="flex-wrap: wrap;">
                                        <div>
                                            @if($user->photo)
                                                <img src="{{ asset($user->photo) }}" alt="{{ $user->username }}" class="user-avatar">
                                            @else
                                                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Default Avatar" class="user-avatar">
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $user->username }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="info-cell">
                                    {{ $user->email }}
                                </td>
                                <td class="info-cell">
                                    @if($user->role === 'admin')
                                        <span class="badge badge-admin">
                                            <i class="bi bi-shield-lock"></i> Admin
                                        </span>
                                    @else
                                        <span class="badge badge-donor">
                                            <i class="bi bi-hand-thumbs-up"></i> Donor
                                        </span>
                                    @endif
                                </td>
                                <td class="info-cell">
                                    {{ $user->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="info-cell">
                                    <div class="action-buttons">
                                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-view" title="Lihat Detail">
                                            <i class="bi bi-eye"></i> Lihat
                                        </a>
                                        @if($user->role !== 'admin')
                                            <form action="{{ route('users.edit', $user->id) }}" method="GET" style="display:inline;">
                                                <button type="submit" class="btn btn-sm btn-edit" title="Edit User">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                            </form>
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-delete" title="Hapus User">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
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
                <p class="mt-3">Tidak ada pengguna</p>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
