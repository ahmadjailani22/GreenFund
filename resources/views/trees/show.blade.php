<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $tree->tree_type }} - Tree Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f5f1;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Header fixed */
        header {
            width: 100%;
            height: 60px;
            background-color: #ffffffff;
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .notification-icon, .profil-img {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.3s ease;
            color: #333;
        }

        .notification-icon:hover, .profil-img:hover {
            transform: scale(1.1);
        }

        .profil-img {
            border-radius: 50%;
            object-fit: cover;
        }

        /* Hero */
        .hero {
            background: url('https://e1.pxfuel.com/desktop-wallpaper/336/817/desktop-wallpaper-backgrounds-green-forest-trees-straight-road-forest-trees.jpg') center/cover no-repeat;
            height: 30vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
            margin-top: 60px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 600px;
            margin-left: 30px;
        }

        .hero h1 {
            font-size: 2rem;
            font-weight: 800;
        }

        /* Tree Detail */
        .tree-detail-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: white;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
        }

        .tree-image {
            height: 300px;
            width: 100%;
            object-fit: cover;
        }

        .tree-info {
            padding: 30px;
        }

        .tree-status {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-growing {
            background: #d4edda;
            color: #155724;
        }

        .status-planted {
            background: #fff3cd;
            color: #856404;
        }

        .status-dead {
            background: #f8d7da;
            color: #721c24;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .info-item i {
            margin-right: 10px;
            color: #28a745;
            width: 20px;
        }

        /* Footer */
        .footer {
            background: #1f2a24;
            color: #ffffffff;
            padding: 40px 0;
            margin-top: 60px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.5rem;
            }

            .hero-content {
                margin-left: 20px;
            }

            .tree-info {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="{{ route('dashboard') }}" class="logo">GreenFund</a>
        <div class="header-actions">
            <a href="#" class="notification-icon">
                <i class="bi bi-bell"></i>
            </a>
            <a href="javascript:void(0)" id="openSidebarLink">
                @php
                    $userPhoto = Auth::check() && Auth::user()->photo
                        ? asset('storage/' . Auth::user()->photo)
                        : 'https://cdn-icons-png.flaticon.com/512/847/847969.png';
                @endphp
                <img src="{{ $userPhoto }}" alt="Profil" class="profil-img">
            </a>
        </div>
    </header>

    <!-- Sidebar (same as dashboard) -->
    <div id="profileSidebar" class="profile-sidebar">
        <div class="sidebar-header text-center">
            <img id="sidebarPhoto" src="{{ $userPhoto }}" class="profil-img-large">
            <input type="file" id="uploadPhoto" accept="image/*" style="display:none;">
            <form id="photoForm" action="{{ route('upload.photo') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                @csrf
                <input type="file" name="photo" id="realPhotoInput">
            </form>
            @if (Auth::check())
                <h4 id="username">{{ Auth::user()->username }}</h4>
                <p id="email">{{ Auth::user()->email }}</p>
                @if(Auth::user()->photo)
                <p style="font-size: 0.85rem; margin-top: 10px;">
                    <a id="profilePhotoUrl" href="{{ asset('storage/' . Auth::user()->photo) }}" target="_blank" style="color: #28a745; text-decoration: none;">
    
                    </a>
                </p>
                @endif
            @else
                <h4 id="username">Guest User</h4>
                <p id="email">Please login</p>
            @endif
        </div>
        <a href="/login"><button type="submit" class="btn btn-danger w-100">Logout</button></a>
    </div>
    <div id="overlay"></div>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>{{ $tree->tree_type }}</h1>
            <p class="lead mt-2">Detail dan update pertumbuhan pohon Anda</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tree-detail-card">
                    <img src="{{ $tree->image ? asset('storage/' . $tree->image) : 'https://via.placeholder.com/800x300?text=No+Photo' }}" class="tree-image" alt="Tree Photo">
                    <div class="tree-info">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <h2 class="mb-0">{{ $tree->tree_type }}</h2>
                            <span class="tree-status status-{{ strtolower($tree->status) }}">
                                {{ ucfirst($tree->status) }}
                            </span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-code"></i>
                            <div>
                                <strong>Kode Pohon:</strong> {{ $tree->tree_code ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <strong>Lokasi Penanaman:</strong> {{ $tree->lat }}, {{ $tree->lng }}
                            </div>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-calendar"></i>
                            <div>
                                <strong>Tanggal Ditanam:</strong> {{ $tree->created_at->format('d M Y') }}
                            </div>
                        </div>

                        @if($tree->donation)
                            <div class="info-item">
                                <i class="bi bi-cash"></i>
                                <div>
                                    <strong>Donasi:</strong> Rp {{ number_format($tree->donation->amount) }}
                                </div>
                            </div>
                        @endif

                        @if($tree->planter)
                            <div class="info-item">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif

                        @if($tree->image)
                            <div class="info-item">
                                <i class="bi bi-image"></i>
                                <div>
                                    <strong>URL Foto Pohon:</strong><br>
                                    <a href="{{ asset('storage/' . $tree->image) }}" target="_blank" style="color: #28a745; text-decoration: none; word-break: break-all;">
                                        {{ asset('storage/' . $tree->image) }}
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('trees.edit', $tree) }}" class="btn btn-success">
                                <i class="bi bi-pencil"></i> Edit Foto
                            </a>
                            <a href="{{ route('trees.index') }}" class="btn btn-outline-success">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pohon
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer text-center">
        <p class="mb-1">© 2025 GreenFund - Bersama Kita Hijaukan Indonesia</p>
        <small>Aksi nyata, dampak nyata 🌍</small>
    </footer>

    <script>
        // Sidebar logic (same as dashboard)
        const openSidebarLink = document.getElementById('openSidebarLink');
        const sidebar = document.getElementById('profileSidebar');
        const overlay = document.getElementById('overlay');

        openSidebarLink.addEventListener('click', (e) => {
            e.preventDefault();
            sidebar.classList.add('active');
            overlay.classList.add('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Photo upload logic (same as dashboard)
        const sidebarPhoto = document.getElementById("sidebarPhoto");
        const fakeInput = document.getElementById("uploadPhoto");
        const realInput = document.getElementById("realPhotoInput");
        const form = document.getElementById("photoForm");
        const profileImgHeader = document.querySelector('header .profil-img');

        sidebarPhoto.addEventListener("click", () => {
            fakeInput.click();
        });

        fakeInput.addEventListener("change", function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                let reader = new FileReader();
                reader.onload = function(e) {
                    sidebarPhoto.src = e.target.result;
                    profileImgHeader.src = e.target.result;
                }
                reader.readAsDataURL(file);

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                realInput.files = dataTransfer.files;
                form.submit();
            }
        });
    </script>

    <style>
        /* Sidebar styles (same as dashboard) */
        .profile-sidebar {
            position: fixed;
            top: 0;
            right: -300px;
            width: 300px;
            height: 100%;
            background-color: #fff;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
            z-index: 1500;
            padding: 20px;
            display: flex;
            flex-direction: column;
            transition: right 0.3s ease;
        }

        .profile-sidebar.active {
            right: 0;
        }

        #overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1400;
            display: none;
        }

        #overlay.active {
            display: block;
        }

        .profil-img-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .profile-sidebar h4 {
            margin-bottom: 5px;
        }

        .profile-sidebar p {
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #555;
        }
    </style>

</body>

</html>
