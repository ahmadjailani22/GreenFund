<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pohon - Tree Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #22c55e;
            --dark-green: #16a34a;
            --light-green: #f0fdf4;
            --gray-100: #f8f9fa;
            --gray-700: #374151;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #e8f5e9 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.2);
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 0;
        }

        .header-icon {
            font-size: 2.8rem;
            opacity: 0.9;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .section-header h2 {
            font-size: 1.8rem;
            color: var(--gray-700);
            font-weight: 600;
            margin: 0;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary-green);
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 5px;
        }

        .stat-card .label {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 500;
        }

        .tree-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .tree-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 2px solid transparent;
        }

        .tree-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.2);
        }

        .tree-image-container {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: linear-gradient(135deg, #f0fdf4, #e8f5e9);
        }

        .tree-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .tree-card:hover .tree-image {
            transform: scale(1.05);
        }

        .tree-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.95);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .badge-admin {
            background: rgba(156, 163, 175, 0.95);
            color: white;
        }

        .badge-user {
            background: rgba(34, 197, 94, 0.95);
            color: white;
        }

        .tree-content {
            padding: 24px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .tree-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--gray-700);
            margin-bottom: 12px;
        }

        .tree-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }

        .tree-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
        }

        .tree-info-item i {
            color: var(--primary-green);
            width: 18px;
            text-align: center;
        }

        .tree-info-label {
            font-weight: 500;
            color: #374151;
        }

        .location-link {
            color: var(--primary-green);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .location-link:hover {
            text-decoration: underline;
            color: var(--dark-green);
        }

        .tree-status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
            width: fit-content;
        }

        .status-planted {
            background: #fef3c7;
            color: #92400e;
        }

        .status-growing {
            background: #d1fae5;
            color: #065f46;
        }

        .status-approved {
            background: #dbeafe;
            color: #0c4a6e;
        }

        .tree-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .btn-custom {
            flex: 1;
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-edit {
            background: #fbbf24;
            color: white;
        }

        .btn-edit:hover {
            background: #f59e0b;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
        }

        .btn-detail {
            background: var(--primary-green);
            color: white;
        }

        .btn-detail:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
        }

        .btn-admin-badge {
            background: #9ca3af;
            color: white;
            cursor: default;
            justify-content: center;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }

        .empty-state-text {
            font-size: 1.2rem;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .footer-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
        }

        .btn-back {
            padding: 12px 30px;
            background: white;
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
        }

        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (max-width: 768px) {
            .tree-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 1.8rem;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="container-custom">
            <h1>
                <i class="bi bi-tree-fill header-icon"></i>
                Tracker Pohon Global
            </h1>
            <p>Lihat semua pohon yang telah ditanam di GreenFund</p>
        </div>
    </div>

    <div class="container-custom">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="section-header">
            <h2>Pohon Yang sudah Ditanam</h2>
        </div>



        <div class="tree-grid">
            @forelse($trees as $tree)
                <div class="tree-card">
                    <div class="tree-image-container">
                        <img src="{{ $tree->image ? asset('storage/' . $tree->image) : 'https://via.placeholder.com/300x220?text=No+Photo' }}" class="tree-image" alt="Tree {{ $tree->tree_type }}">
                    </div>

                    <div class="tree-content">
                        <h3 class="tree-title">{{ $tree->tree_type }}</h3>

                        <div class="tree-info">
                            <div class="tree-info-item">
                                <i class="bi bi-code-square"></i>
                                <span><strong class="tree-info-label">Kode:</strong> {{ $tree->tree_code ?? 'N/A' }}</span>
                            </div>
                            @if($tree->species)
                            <div class="tree-info-item">
                                <i class="bi bi-flower1"></i>
                                <span><strong class="tree-info-label">Spesies:</strong> {{ $tree->species }}</span>
                            </div>
                            @endif
                            @if($tree->sapling_date)
                            <div class="tree-info-item">
                                <i class="bi bi-calendar-event"></i>
                                <span><strong class="tree-info-label">Tanggal:</strong> {{ date('d M Y', strtotime($tree->sapling_date)) }}</span>
                            </div>
                            @endif
                            @if($tree->lat && $tree->lng)
                            <div class="tree-info-item">
                                <i class="bi bi-geo-alt"></i>
                                <span><strong class="tree-info-label">Lokasi Penanaman:</strong> 
                                    <a href="https://www.google.com/maps?q={{ $tree->lat }},{{ $tree->lng }}" target="_blank" class="location-link">
                                        {{ $tree->lat }}, {{ $tree->lng }}
                                    </a>
                                </span>
                            </div>
                            @endif
                        </div>

                        <span class="tree-status-badge status-{{ strtolower($tree->status) }}">
                            <i class="bi bi-bookmark"></i> {{ ucfirst($tree->status) }}
                        </span>

                        <div class="tree-actions">
                            @if($tree->planted_by === auth()->id())
                                <a href="{{ route('trees.edit', $tree) }}" class="btn-custom btn-edit">
                                    <i class="bi bi-pencil"></i> Edit Foto
                                </a>
                                <a href="{{ route('trees.show', $tree) }}" class="btn-custom btn-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-tree"></i>
                        </div>
                        <p class="empty-state-text">Belum ada pohon yang ditanam</p>
                        <p style="color: #9ca3af;">Mulailah perjalanan penghijauan bersama kami hari ini!</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="footer-actions">
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
