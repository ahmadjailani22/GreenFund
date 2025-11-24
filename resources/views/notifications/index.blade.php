<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f3f5f1 0%, #e8f5e9 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding-top: 60px;
        }

        header {
            width: 100%;
            height: 60px;
            background-color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .header-back {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .header-back:hover {
            color: #22c55e;
            transform: translateX(-5px);
        }

        .container-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 800;
            color: #1f2a24;
            margin-bottom: 10px;
        }

        .page-subtitle {
            font-size: 1rem;
            color: #666;
            margin-bottom: 5px;
        }

        .divider {
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #84cc16);
            border-radius: 2px;
            margin: 15px auto 0;
        }

        .section {
            margin-bottom: 45px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-icon {
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f2a24;
            margin: 0;
        }

        .badge-status {
            margin-left: auto;
            padding: 0.4rem 0.8rem;
            font-size: 0.75rem;
            border-radius: 50px;
        }

        /* Donation Card */
        .donation-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 5px solid;
        }

        .donation-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }

        .donation-card.pending {
            border-left-color: #f59e0b;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        }

        .donation-card.rejected {
            border-left-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        }

        .donation-card.approved {
            border-left-color: #22c55e;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }

        .donation-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .donation-type {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2a24;
            margin: 0;
        }

        .donation-status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pending .donation-status-badge {
            background-color: #fcd34d;
            color: #78350f;
        }

        .rejected .donation-status-badge {
            background-color: #fca5a5;
            color: #7f1d1d;
        }

        .approved .donation-status-badge {
            background-color: #86efac;
            color: #15803d;
        }

        .donation-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 0.95rem;
            color: #555;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            color: #1f2a24;
            font-weight: 500;
        }

        .amount-highlight {
            font-size: 1.2rem;
            color: #22c55e;
            font-weight: 700;
        }

        .donation-message {
            background: rgba(255, 255, 255, 0.5);
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #555;
            font-style: italic;
            border-left: 3px solid currentColor;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 12px;
            color: #999;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-text {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .proof-button {
            display: inline-block;
            margin-top: 12px;
            padding: 0.5rem 1rem;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid #22c55e;
            color: #15803d;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .proof-button:hover {
            background: #22c55e;
            color: white;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 50px;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .donation-info {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-wrap: wrap;
            }

            .badge-status {
                margin-left: 0;
                margin-top: 10px;
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="/dashboard" class="header-back">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </header>

    <div class="container-wrapper">
        <div class="page-header">
            <h1 class="page-title">Riwayat Donasi Anda</h1>
            <p class="page-subtitle">Lihat semua donasi yang telah Anda lakukan</p>
            <div class="divider"></div>
        </div>

        <!-- Donasi Pending -->
        @if($pendingDonations->count() > 0)
            <div class="section">
                <div class="section-header">
                    <div class="section-icon" style="color: #f59e0b;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h2 class="section-title">Menunggu Verifikasi</h2>
                    <span class="badge bg-warning text-dark">{{ $pendingDonations->count() }}</span>
                </div>

                @foreach($pendingDonations as $donation)
                    <div class="donation-card pending">
                        <div class="donation-header">
                            <h3 class="donation-type">{{ ucfirst($donation->tree_type) }}</h3>
                            <span class="donation-status-badge">Pending</span>
                        </div>

                        <div class="donation-info">
                            <div class="info-item">
                                <span class="info-label">Jumlah Donasi</span>
                                <span class="info-value amount-highlight">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Metode Pembayaran</span>
                                <span class="info-value">{{ ucfirst($donation->method) }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Donasi</span>
                                <span class="info-value">{{ $donation->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Nama Donatur</span>
                                <span class="info-value">{{ $donation->donor_name }}</span>
                            </div>
                        </div>

                        @if($donation->message)
                            <div class="donation-message">
                                <strong>Pesan Anda:</strong> {{ $donation->message }}
                            </div>
                        @endif

                        @if($donation->payment_proof)
                            <button type="button" class="proof-button" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_pending" title="Lihat Bukti Pembayaran">
                                <i class="bi bi-image"></i> Lihat Bukti Pembayaran
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Donasi Ditolak -->
        @if($rejectedDonations->count() > 0)
            <div class="section">
                <div class="section-header">
                    <div class="section-icon" style="color: #ef4444;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <h2 class="section-title">Ditolak</h2>
                    <span class="badge bg-danger">{{ $rejectedDonations->count() }}</span>
                </div>

                @foreach($rejectedDonations as $donation)
                    <div class="donation-card rejected">
                        <div class="donation-header">
                            <h3 class="donation-type">{{ ucfirst($donation->tree_type) }}</h3>
                            <span class="donation-status-badge">Ditolak</span>
                        </div>

                        <div class="donation-info">
                            <div class="info-item">
                                <span class="info-label">Jumlah Donasi</span>
                                <span class="info-value amount-highlight">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Metode Pembayaran</span>
                                <span class="info-value">{{ ucfirst($donation->method) }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Donasi</span>
                                <span class="info-value">{{ $donation->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Nama Donatur</span>
                                <span class="info-value">{{ $donation->donor_name }}</span>
                            </div>
                        </div>

                        @if($donation->message)
                            <div class="donation-message">
                                <strong>Pesan Anda:</strong> {{ $donation->message }}
                            </div>
                        @endif

                        @if($donation->payment_proof)
                            <button type="button" class="proof-button" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_rejected" title="Lihat Bukti Pembayaran">
                                <i class="bi bi-image"></i> Lihat Bukti Pembayaran
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Donasi Disetujui -->
        @if($approvedDonations->count() > 0)
            <div class="section">
                <div class="section-header">
                    <div class="section-icon" style="color: #22c55e;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h2 class="section-title">Disetujui</h2>
                    <span class="badge bg-success">{{ $approvedDonations->count() }}</span>
                </div>

                @foreach($approvedDonations as $donation)
                    <div class="donation-card approved">
                        <div class="donation-header">
                            <h3 class="donation-type">{{ ucfirst($donation->tree_type) }}</h3>
                            <span class="donation-status-badge">Disetujui</span>
                        </div>

                        <div class="donation-info">
                            <div class="info-item">
                                <span class="info-label">Jumlah Donasi</span>
                                <span class="info-value amount-highlight">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Metode Pembayaran</span>
                                <span class="info-value">{{ ucfirst($donation->method) }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Donasi</span>
                                <span class="info-value">{{ $donation->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Nama Donatur</span>
                                <span class="info-value">{{ $donation->donor_name }}</span>
                            </div>
                        </div>

                        @if($donation->message)
                            <div class="donation-message">
                                <strong>Pesan Anda:</strong> {{ $donation->message }}
                            </div>
                        @endif

                        @if($donation->payment_proof)
                            <button type="button" class="proof-button" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_approved" title="Lihat Bukti Pembayaran">
                                <i class="bi bi-image"></i> Lihat Bukti Pembayaran
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Empty State -->
        @if($pendingDonations->count() == 0 && $rejectedDonations->count() == 0 && $approvedDonations->count() == 0)
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <p class="empty-text">Belum ada riwayat donasi</p>
                <a href="/dashboard" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Mulai Berdonasi Sekarang
                </a>
            </div>
        @endif
    </div>

    @if($pendingDonations->count() > 0)
        @foreach($pendingDonations as $donation)
            <div class="modal fade" id="proofModal{{ $donation->id }}_pending" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bukti Pembayaran - {{ $donation->donor_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if(str_ends_with($donation->payment_proof, '.pdf'))
                                <div class="alert alert-info">
                                    <i class="bi bi-file-pdf"></i> File PDF
                                </div>
                                <a href="{{ asset('storage/' . $donation->payment_proof) }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download"></i> Download PDF
                                </a>
                            @else
                                <img src="{{ asset('storage/' . $donation->payment_proof) }}" alt="Payment Proof" class="img-fluid" style="max-height: 500px; border-radius: 8px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    @if($rejectedDonations->count() > 0)
        @foreach($rejectedDonations as $donation)
            <div class="modal fade" id="proofModal{{ $donation->id }}_rejected" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bukti Pembayaran - {{ $donation->donor_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if(str_ends_with($donation->payment_proof, '.pdf'))
                                <div class="alert alert-info">
                                    <i class="bi bi-file-pdf"></i> File PDF
                                </div>
                                <a href="{{ asset('storage/' . $donation->payment_proof) }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download"></i> Download PDF
                                </a>
                            @else
                                <img src="{{ asset('storage/' . $donation->payment_proof) }}" alt="Payment Proof" class="img-fluid" style="max-height: 500px; border-radius: 8px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    @if($approvedDonations->count() > 0)
        @foreach($approvedDonations as $donation)
            <div class="modal fade" id="proofModal{{ $donation->id }}_approved" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bukti Pembayaran - {{ $donation->donor_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if(str_ends_with($donation->payment_proof, '.pdf'))
                                <div class="alert alert-info">
                                    <i class="bi bi-file-pdf"></i> File PDF
                                </div>
                                <a href="{{ asset('storage/' . $donation->payment_proof) }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download"></i> Download PDF
                                </a>
                            @else
                                <img src="{{ asset('storage/' . $donation->payment_proof) }}" alt="Payment Proof" class="img-fluid" style="max-height: 500px; border-radius: 8px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
