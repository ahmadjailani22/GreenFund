<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenFund - Hijaukan Bumi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bg-primary: #f3f5f1;
            --bg-secondary: #ffffff;
            --text-primary: #333333;
            --text-secondary: #666666;
            --text-muted: #999999;
            --border-color: #e5e7eb;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        html.dark-mode {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2d2d2d;
            --text-primary: #ffffff;
            --text-secondary: #ffffff;
            --text-muted: #ffffff;
            --border-color: #444444;
            --shadow-color: rgba(0, 0, 0, 0.5);
        }

        body {
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Header fixed */
        header {
            width: 100%;
            height: 60px;
            background-color: var(--bg-secondary);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px var(--shadow-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            transition: background-color 0.3s ease;
        }

        .header-search-container {
            flex: 1;
            max-width: 500px;
            margin: 0 20px;
            position: relative;
        }

        .search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f0fdf4 0%, #f1f5f9 100%);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        html.dark-mode .search-wrapper {
            background: linear-gradient(135deg, #3a3a3a 0%, #2d2d2d 100%);
        }

        .search-wrapper:focus-within {
            border-color: #22c55e;
            box-shadow: 0 0 12px rgba(34, 197, 94, 0.4);
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        }

        html.dark-mode .search-wrapper:focus-within {
            background: linear-gradient(135deg, #3a3a3a 0%, #404040 100%);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            color: #888;
            font-size: 1.1rem;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        html.dark-mode .search-icon {
            color: #999;
        }

        .search-wrapper:focus-within .search-icon {
            color: #22c55e;
        }

        .header-search-input {
            width: 100%;
            padding: 10px 40px 10px 40px;
            border: none;
            background: transparent;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            outline: none;
            color: var(--text-primary);
        }

        .header-search-input::placeholder {
            color: var(--text-muted);
        }

        .clear-search {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 4px 8px;
            display: none;
            transition: color 0.3s ease;
        }

        html.dark-mode .clear-search {
            color: #999;
        }

        .clear-search:hover {
            color: #22c55e;
        }

        .header-search-input:not(:placeholder-shown) ~ .clear-search {
            display: block;
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .dark-toggle-btn, .profil-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .dark-toggle-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: none;
            font-size: 1.2rem;
            color: var(--text-primary);
        }

        .profil-img:hover, .dark-toggle-btn:hover {
            transform: scale(1.1);
        }



        /* Hero */
        .hero {
            background: url('https://e1.pxfuel.com/desktop-wallpaper/336/817/desktop-wallpaper-backgrounds-green-forest-trees-straight-road-forest-trees.jpg') center/cover no-repeat;
            height: 70vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
            margin-top: 60px;
            /* untuk header fixed */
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
            animation: fadeInUp 1s ease-out;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p.lead {
            font-size: 1.2rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Section title */
        .section-title {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        /* Card features */
        .card-feature {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        html.dark-mode .card-feature {
            background: linear-gradient(135deg, #3a3a3a 0%, #2d2d2d 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .card-feature:hover {
            transform: translateY(-12px);
            box-shadow: 0px 20px 40px rgba(0, 0, 0, 0.15);
        }

        html.dark-mode .card-feature:hover {
            box-shadow: 0px 20px 40px rgba(0, 0, 0, 0.5);
        }

        .card-feature img {
            height: 180px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card-feature:hover img {
            transform: scale(1.05);
        }

        .card-feature .card-body {
            flex-grow: 1;
            padding: 1.5rem;
        }

        .card-feature h5 {
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            transition: color 0.3s ease;
        }

        .card-feature p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.5;
            transition: color 0.3s ease;
        }



        /* Footer */
        .footer {
            background: #1f2a24;
            color: #ffffffff;
            padding: 40px 0;
            margin-top: 60px;
        }

        .stat-card {
            background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
            color: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(34, 197, 94, 0.3);
        }

        .stat-card.stat-blue {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .stat-card.stat-blue:hover {
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.3);
        }

        .stat-card.stat-purple {
            background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
            box-shadow: 0 8px 20px rgba(147, 51, 234, 0.2);
        }

        .stat-card.stat-purple:hover {
            box-shadow: 0 12px 30px rgba(147, 51, 234, 0.3);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin: 8px 0;
        }

        .stat-label {
            font-size: 0.95rem;
            opacity: 0.95;
            font-weight: 500;
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
            text-align: center;
            transition: color 0.3s ease;
        }



        .section-header {
            margin-bottom: 3rem;
        }

        .container > .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .container > .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #84cc16);
            border-radius: 2px;
            margin-top: 8px;
        }

        /* Dark mode text overrides */
        html.dark-mode .text-dark {
            color: #ffffff !important;
        }

        html.dark-mode .text-muted {
            color: #ffffff !important;
        }

        html.dark-mode .text-success {
            color: #ffffff !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero-content {
                margin-left: 20px;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-value {
                font-size: 1.5rem;
            }

            .stat-icon {
                font-size: 2rem;
            }
        }
    </style>
    <style>
        /* Sidebar */
        .profile-sidebar {
            position: fixed;
            top: 0;
            right: -300px;
            width: 300px;
            height: 100%;
            background-color: var(--bg-secondary);
            box-shadow: -2px 0 10px var(--shadow-color);
            z-index: 1500;
            padding: 20px;
            display: flex;
            flex-direction: column;
            transition: right 0.3s ease, background-color 0.3s ease;
            color: var(--text-primary);
        }

        .profile-sidebar.active {
            right: 0;
        }

        /* Overlay */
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

        /* Sidebar content */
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
            color: var(--text-primary);
        }

        .profile-sidebar h5 {
            color: var(--text-primary);
        }

        .profile-sidebar p {
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        /* Dark mode text overrides for sidebar */
        html.dark-mode .profile-sidebar p {
            color: #ffffff;
        }

    </style>
</head>

<body>

    <header>
        <div class="header-search-container">
            <div class="search-wrapper">
                <i class="bi bi-search search-icon"></i>
                <input 
                    type="text" 
                    id="headerSearch" 
                    class="header-search-input" 
                    placeholder="Cari pohon atau riwayat donasi..."
                >
                <button type="button" class="clear-search" id="clearSearch" title="Hapus pencarian">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        </div>
        <div class="header-right">
            <button id="darkModeToggle" class="dark-toggle-btn" title="Toggle Dark Mode">
                <i class="bi bi-moon-stars"></i>
            </button>
            <a href="javascript:void(0)" id="openSidebarLink">
            @php
                $userPhoto = Auth::check() && Auth::user()->photo
                    ? asset(Auth::user()->photo . '?v=' . time())
                    : 'https://cdn-icons-png.flaticon.com/512/847/847969.png';
            @endphp
                <img src="{{ $userPhoto }}" alt="Profil" class="profil-img">
            </a>
        </div>
    </header>
    <div id="profileSidebar" class="profile-sidebar">
        <div class="sidebar-header text-center">

            <img id="sidebarPhoto" src="{{ $userPhoto }}" class="profil-img-large">

            <input type="file" id="uploadPhoto" accept="image/*" style="display:none;">

            <form id="photoForm" action="{{ route('upload.photo') }}" method="POST" enctype="multipart/form-data"
                style="display:none;">
                @csrf
                <input type="file" name="photo" id="realPhotoInput">
            </form>


            @if (Auth::check())
                <h4 id="username">{{ Auth::user()->username }}</h4>
                <p id="email">{{ Auth::user()->email }}</p>
                @if(Auth::user()->photo)
                @endif
            @else
                <h4 id="username">Guest User</h4>
                <p id="email">Please login</p>
            @endif

        </div>

        @if(Auth::check() && Auth::user()->email !== 'april23042005@gmail.com')
            <div class="sidebar-content mt-3">
                <h5 class="text-center mb-3">User Dashboard</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('donate.general') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle"></i> Donasi Baru
                    </a>
                    <a href="{{ route('trees.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-tree"></i> Lihat Pohon
                    </a>
                    <a href="{{ route('notifications.index') }}" class="btn btn-info btn-sm">
                        <i class="bi bi-clock-history"></i> Riwayat Donasi
                    </a>
                </div>
            </div>
        @endif

        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>

    </div>


    <div id="overlay"></div>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Hijaukan Bumi Bersama</h1>
            <p class="lead mt-3">
                GreenFund membantu menghubungkan pendonor, komunitas, dan pejuang lingkungan untuk menciptakan perubahan
                nyata bagi bumi.
            </p>
            <a href="{{ route('donate', ['tree' => 'general']) }}" class="btn btn-success mt-2">
                Mulai Donasi Sekarang
            </a>
        </div>
    </section>

    @if(Auth::check() && Auth::user()->email !== 'april23042005@gmail.com')
        <div class="container my-5">
            <div class="section-header">
                <p class="section-subtitle">Lihat kontribusi Anda untuk penghijauan bumi</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
                        <div class="stat-value">{{ Auth::user()->donasis()->count() ?? 0 }}</div>
                        <div class="stat-label">Total Donasi</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card stat-blue">
                        <div class="stat-icon"><i class="bi bi-tree"></i></div>
                        <div class="stat-value">{{ Auth::user()->trees()->count() ?? 0 }}</div>
                        <div class="stat-label">Pohon Ditanam</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card stat-purple">
                        <div class="stat-icon"><i class="bi bi-coin"></i></div>git commit -m "Initial commit"
git branch -M main
git push -u origin main

                        <div class="stat-value">Rp {{ number_format(Auth::user()->donasis()->sum('amount') ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Kontribusi</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(Auth::check() && Auth::user()->email === 'april23042005@gmail.com')
        <div class="container my-5">
            <div class="section-header text-center">
                <h2 class="section-title" style="text-align: center; margin-bottom: 0;">Admin Dashboard</h2>
                <p class="section-subtitle">Kelola aplikasi GreenFund</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 d-flex">
                    <a href="{{ route('trees.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                        <img src="https://awsimages.detik.net.id/community/media/visual/2016/05/25/462dcc0a-8fe9-4208-8881-1e4c61307420_43.jpg?w=1200" class="card-img-top">
                        <div class="card-body">
                            <h5 class="fw-bold">Kelola Pohon</h5>
                            <p class="text-muted">Lihat dan kelola semua pohon yang ditanam.</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 d-flex">
                    <a href="{{ route('donations.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                        <img src="https://st2.depositphotos.com/1432405/11675/v/950/depositphotos_116759426-stock-illustration-stack-of-gold-coins-icon.jpg" class="card-img-top">
                        <div class="card-body">
                            <h5 class="fw-bold">Kelola Donasi</h5>
                            <p class="text-muted">Pantau dan kelola semua donasi.</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 d-flex">
                    <a href="{{ route('users.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                        <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" class="card-img-top">
                        <div class="card-body">
                            <h5 class="fw-bold">Kelola User</h5>
                            <p class="text-muted">Lihat dan kelola semua pengguna sistem.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    @endif



    <div class="container my-5">
        <div class="section-header text-center">
            <h2 class="section-title" style="text-align: center; margin-bottom: 0;">Rekomendasi Donasi Pohon</h2>
            <p class="section-subtitle">Pilih jenis pohon yang ingin Anda donasikan untuk penghijauan Indonesia</p>
        </div>

        <div class="row g-4">
            @forelse($treeSpecies as $index => $species)
                <div class="col-md-{{ $index >= 3 ? '6' : '4' }} d-flex">
                    <a href="{{ route('donate.general') }}?tree_type={{ urlencode($species->name) }}&amount={{ $species->price }}"
                        class="card card-feature w-100 text-decoration-none text-dark h-100">
                        @if($species->image)
                            <img src="{{ asset('storage/' . $species->image) }}" class="card-img-top" alt="{{ $species->name }}">
                        @else
                            <img src="https://via.placeholder.com/400x300?text={{ urlencode($species->name) }}" class="card-img-top" alt="{{ $species->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="fw-bold">{{ $species->name }}</h5>
                            <p class="text-muted">{{ $species->description ?? 'Pohon pilihan untuk penghijauan Indonesia.' }}</p>
                            <p class="text-success fw-bold">Rp {{ number_format($species->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada jenis pohon tersedia. Silakan hubungi admin untuk menambahkannya.</p>
                </div>
            @endforelse
        </div>
    </div>

    <footer class="footer text-center">
        <p class="mb-1">© 2025 GreenFund - Bersama Kita Hijaukan Indonesia</p>
        <small>Aksi nyata, dampak nyata </small>
    </footer>


    <script>
        // --- Dark Mode Toggle Logic ---
        const darkModeToggle = document.getElementById('darkModeToggle');
        const htmlElement = document.documentElement;

        function initDarkMode() {
            const savedMode = localStorage.getItem('darkMode');
            if (savedMode === 'enabled' || (!savedMode && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                htmlElement.classList.add('dark-mode');
                updateDarkModeIcon();
            }
        }

        function updateDarkModeIcon() {
            const icon = darkModeToggle.querySelector('i');
            if (htmlElement.classList.contains('dark-mode')) {
                icon.classList.remove('bi-moon-stars');
                icon.classList.add('bi-sun');
            } else {
                icon.classList.remove('bi-sun');
                icon.classList.add('bi-moon-stars');
            }
        }

        darkModeToggle.addEventListener('click', () => {
            htmlElement.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', htmlElement.classList.contains('dark-mode') ? 'enabled' : 'disabled');
            updateDarkModeIcon();
        });

        initDarkMode();

        // --- Photo Upload Logic ---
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

        // --- Sidebar Visibility Logic ---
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

        // --- Search functionality ---
        const searchInput = document.getElementById('headerSearch');
        const clearBtn = document.getElementById('clearSearch');
        const searchUrls = {
            trees: '{{ route("trees.index") }}?search=',
            donations: '{{ route("notifications.index") }}?search='
        };

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query.length > 0) {
                    window.location.href = searchUrls.trees + encodeURIComponent(query);
                }
            }
        });

        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            searchInput.value = '';
            searchInput.focus();
        });
    </script>
</body>

</html>