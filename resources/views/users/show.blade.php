<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - GreenFund</title>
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
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #1f2a24 0%, #2d3e36 100%);
            color: white;
            border: none;
            border-radius: 12px 12px 0 0;
            padding: 20px;
        }

        .user-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #22c55e;
        }

        .info-section {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .info-section:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 1.1rem;
            color: #1f2a24;
        }

        .badge-admin {
            background: #3b82f6;
            color: white;
            font-weight: 600;
            padding: 6px 12px;
        }

        .badge-donor {
            background: #84cc16;
            color: white;
            font-weight: 600;
            padding: 6px 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid #22c55e;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #22c55e;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-custom {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons a, .action-buttons button {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="header-top">
        <div class="container-wrapper">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0"><i class="bi bi-person-circle"></i> Detail User</h1>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="container-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->username }}" class="user-avatar-large me-4">
                    @else
                        <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Default Avatar" class="user-avatar-large me-4">
                    @endif
                    <div>
                        <h2 class="mb-1">{{ $user->username }}</h2>
                        <p class="mb-2">
                            @if($user->role === 'admin')
                                <span class="badge badge-admin">
                                    <i class="bi bi-shield-lock"></i> Administrator
                                </span>
                            @else
                                <span class="badge badge-donor">
                                    <i class="bi bi-hand-thumbs-up"></i> Donor
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="info-section">
                    <div class="info-label"><i class="bi bi-envelope"></i> Email</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div class="info-section">
                    <div class="info-label"><i class="bi bi-person-badge"></i> Username</div>
                    <div class="info-value">{{ $user->username }}</div>
                </div>

                <div class="info-section">
                    <div class="info-label"><i class="bi bi-shield"></i> Role</div>
                    <div class="info-value">
                        @if($user->role === 'admin')
                            <span>Administrator - Memiliki akses penuh ke sistem</span>
                        @else
                            <span>Donor - Dapat melakukan donasi dan tracking pohon</span>
                        @endif
                    </div>
                </div>

                <div class="info-section">
                    <div class="info-label"><i class="bi bi-calendar2-event"></i> Tanggal Terdaftar</div>
                    <div class="info-value">{{ $user->created_at->format('d MMMM Y H:i') }}</div>
                </div>

                <div class="info-section">
                    <div class="info-label"><i class="bi bi-arrow-repeat"></i> Terakhir Diperbarui</div>
                    <div class="info-value">{{ $user->updated_at->format('d MMMM Y H:i') }}</div>
                </div>

                @if($user->photo)
                @endif

                @if($user->role !== 'admin')
                <div class="info-section">
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="stat-box">
                                <div class="stat-number">{{ $user->donasis()->count() }}</div>
                                <div class="stat-label">Total Donasi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-box">
                                <div class="stat-number">Rp {{ number_format($user->donasis()->sum('amount') ?? 0, 0, ',', '.') }}</div>
                                <div class="stat-label">Total Kontribusi</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="info-section">
                    <div class="action-buttons">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-custom">
                            <i class="bi bi-list-ul"></i> Lihat Semua User
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
