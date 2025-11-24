<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Donasi - GreenFund</title>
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

        .badge-pending {
            background: #fcd34d;
            color: #78350f;
            font-weight: 600;
        }

        .badge-approved {
            background: #86efac;
            color: #15803d;
            font-weight: 600;
        }

        .badge-rejected {
            background: #fca5a5;
            color: #7f1d1d;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-approve {
            background: #22c55e;
            border: none;
            color: white;
        }

        .btn-approve:hover {
            background: #16a34a;
            color: white;
        }

        .btn-reject {
            background: #ef4444;
            border: none;
            color: white;
        }

        .btn-reject:hover {
            background: #dc2626;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            border: none;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
            color: white;
        }

        .info-cell {
            vertical-align: middle;
        }

        .donation-type {
            display: inline-block;
            padding: 4px 8px;
            background: #f0fdf4;
            color: #166534;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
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

            .btn-approve, .btn-reject, .btn-warning {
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
                <h1 class="h3 mb-0"><i class="bi bi-gift"></i> Kelola Donasi</h1>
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

        <!-- DONASI PENDING -->
        @if($pendingDonations->count() > 0)
        <div style="margin-bottom: 40px;">
            <h5 class="section-title">
                <i class="bi bi-hourglass-split" style="color: #f59e0b;"></i> Menunggu Verifikasi ({{ $pendingDonations->count() }})
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="8%">ID</th>
                                <th width="15%">Nama Donor</th>
                                <th width="12%">Email</th>
                                <th width="10%">Jenis Pohon</th>
                                <th width="12%">Jumlah</th>
                                <th width="10%">Bukti</th>
                                <th width="10%">Status</th>
                                <th width="23%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingDonations as $donation)
                            <tr>
                                <td class="info-cell">
                                    <strong>#{{ $donation->id }}</strong>
                                </td>
                                <td class="info-cell">
                                    <strong>{{ $donation->donor_name }}</strong>
                                </td>
                                <td class="info-cell">
                                    {{ $donation->donor_email ?? '-' }}
                                </td>
                                <td class="info-cell">
                                    <span class="donation-type">{{ ucfirst($donation->tree_type) }}</span>
                                </td>
                                <td class="info-cell">
                                    <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong>
                                </td>
                                <td class="info-cell">
                                    @if($donation->payment_proof)
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_pending" title="Lihat Bukti Pembayaran">
                                            <i class="bi bi-image"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="info-cell">
                                    <span class="badge badge-pending">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                </td>
                                <td class="info-cell">
                                    <div class="action-buttons">
                                        <form action="{{ route('admin.donations.approve', $donation->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-approve" title="Setuju Donasi">
                                                <i class="bi bi-check-lg"></i> Setuju
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.donations.reject', $donation->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin menolak donasi ini?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-reject" title="Tolak Donasi">
                                                <i class="bi bi-x-lg"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- DONASI DISETUJUI -->
        @if($approvedDonations->count() > 0)
        <div style="margin-bottom: 40px;">
            <h5 class="section-title">
                <i class="bi bi-check-circle" style="color: #22c55e;"></i> Disetujui ({{ $approvedDonations->count() }})
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="8%">ID</th>
                                <th width="15%">Nama Donor</th>
                                <th width="12%">Email</th>
                                <th width="10%">Jenis Pohon</th>
                                <th width="12%">Jumlah</th>
                                <th width="10%">Bukti</th>
                                <th width="10%">Status</th>
                                <th width="23%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approvedDonations as $donation)
                            <tr>
                                <td class="info-cell">
                                    <strong>#{{ $donation->id }}</strong>
                                </td>
                                <td class="info-cell">
                                    <strong>{{ $donation->donor_name }}</strong>
                                </td>
                                <td class="info-cell">
                                    {{ $donation->donor_email ?? '-' }}
                                </td>
                                <td class="info-cell">
                                    <span class="donation-type">{{ ucfirst($donation->tree_type) }}</span>
                                </td>
                                <td class="info-cell">
                                    <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong>
                                </td>
                                <td class="info-cell">
                                    @if($donation->payment_proof)
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_approved" title="Lihat Bukti Pembayaran">
                                            <i class="bi bi-image"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="info-cell">
                                    <span class="badge badge-approved">
                                        <i class="bi bi-check-lg"></i> Disetujui
                                    </span>
                                </td>
                                <td class="info-cell">
                                    <form action="{{ route('admin.donations.undoApprove', $donation->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin membatalkan persetujuan donasi ini? Pohon yang ditanam akan dihapus.');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning" title="Batalkan Persetujuan">
                                            <i class="bi bi-arrow-counterclockwise"></i> Batal
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- DONASI DITOLAK -->
        @if($rejectedDonations->count() > 0)
        <div style="margin-bottom: 40px;">
            <h5 class="section-title">
                <i class="bi bi-x-circle" style="color: #ef4444;"></i> Ditolak ({{ $rejectedDonations->count() }})
            </h5>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="8%">ID</th>
                                <th width="15%">Nama Donor</th>
                                <th width="12%">Email</th>
                                <th width="10%">Jenis Pohon</th>
                                <th width="12%">Jumlah</th>
                                <th width="10%">Bukti</th>
                                <th width="10%">Status</th>
                                <th width="23%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rejectedDonations as $donation)
                            <tr>
                                <td class="info-cell">
                                    <strong>#{{ $donation->id }}</strong>
                                </td>
                                <td class="info-cell">
                                    <strong>{{ $donation->donor_name }}</strong>
                                </td>
                                <td class="info-cell">
                                    {{ $donation->donor_email ?? '-' }}
                                </td>
                                <td class="info-cell">
                                    <span class="donation-type">{{ ucfirst($donation->tree_type) }}</span>
                                </td>
                                <td class="info-cell">
                                    <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong>
                                </td>
                                <td class="info-cell">
                                    @if($donation->payment_proof)
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#proofModal{{ $donation->id }}_rejected" title="Lihat Bukti Pembayaran">
                                            <i class="bi bi-image"></i> Lihat
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="info-cell">
                                    <span class="badge badge-rejected">
                                        <i class="bi bi-x-lg"></i> Ditolak
                                    </span>
                                </td>
                                <td class="info-cell">
                                    <form action="{{ route('admin.donations.undoReject', $donation->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning" title="Batalkan Penolakan">
                                            <i class="bi bi-arrow-counterclockwise"></i> Batal
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- EMPTY STATE -->
        @if($pendingDonations->count() == 0 && $approvedDonations->count() == 0 && $rejectedDonations->count() == 0)
        <div class="table-card">
            <div style="text-align: center; color: #999; padding: 40px 20px;">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-3">Tidak ada donasi</p>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
