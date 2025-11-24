<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GreenFund</title>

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
            gap: 10px;
        }

        .profil-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profil-img:hover {
            transform: scale(1.1);
        }

        .dark-toggle-btn, .notification-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-right: 10px;
            color: var(--text-primary);
            border: none;
            background: none;
            font-size: 1.2rem;
        }

        .dark-toggle-btn:hover, .notification-icon:hover {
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
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
        }

        .hero p.lead {
            font-size: 1.2rem;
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
            transition: transform 0.4s ease, box-shadow 0.4s ease, background-color 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
        }

        .card-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0px 16px 28px var(--shadow-color);
        }

        .card-feature h5 {
            color: var(--text-primary);
        }

        .card-feature p {
            color: var(--text-secondary);
        }

        .card-feature img {
            height: 180px;
            width: 100%;
            object-fit: cover;
            display: block;
            background-color: var(--border-color);
        }

        .card-feature .card-body {
            flex-grow: 1;
        }

        /* Footer */
        .footer {
            background: #1f2a24;
            color: #ffffffff;
            padding: 40px 0;
            margin-top: 60px;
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
                    placeholder="Cari pengguna, pohon, donasi, atau jenis pohon..."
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
            <a href="#" class="notification-icon">
                <i class="bi bi-bell"></i>
            </a>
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

        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>


    <div id="overlay"></div>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Admin Dashboard</h1>
            <p class="lead mt-3">
                Kelola aplikasi GreenFund dengan mudah.
            </p>
        </div>
    </section>

    <div class="container my-5">
        <h2 class="section-title text-center">Admin Dashboard</h2>
        <p class="text-center mb-4 text-muted">Kelola aplikasi GreenFund</p>

        <div class="row g-4">
            <div class="col-md-4 d-flex">
                <a href="{{ route('admin.trees.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                    <img src="https://awsimages.detik.net.id/community/media/visual/2016/05/25/462dcc0a-8fe9-4208-8881-1e4c61307420_43.jpg?w=1200" alt="Kelola Pohon" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="fw-bold">Kelola Pohon</h5>
                        <p class="text-muted">Lihat, tambah, dan kelola semua pohon beserta gambarnya.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4 d-flex">
                <a href="{{ route('donations.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                    <img src="https://st2.depositphotos.com/1432405/11675/v/950/depositphotos_116759426-stock-illustration-stack-of-gold-coins-icon.jpg" alt="Kelola Donasi" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="fw-bold">Kelola Donasi</h5>
                        <p class="text-muted">Pantau dan kelola semua donasi.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4 d-flex">
                <a href="{{ route('users.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="Kelola User" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="fw-bold">Kelola User</h5>
                        <p class="text-muted">Lihat dan kelola semua pengguna sistem.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4 d-flex">
                <a href="{{ route('tree-species.index') }}" class="card card-feature w-100 text-decoration-none text-dark h-100">
                    <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=500&h=300&fit=crop" alt="Kelola Jenis Pohon" class="card-img-top" loading="lazy">
                    <div class="card-body">
                        <h5 class="fw-bold">Kelola Jenis Pohon</h5>
                        <p class="text-muted">Tambah, edit, dan kelola jenis pohon beserta harganya.</p>
                    </div>
                </a>
            </div>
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
            users: '{{ route("users.index") }}?search=',
            trees: '{{ route("trees.index") }}?search=',
            donations: '{{ route("donations.index") }}?search=',
            treeSpecies: '{{ route("tree-species.index") }}?search='
        };

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query.length > 0) {
                    window.location.href = searchUrls.users + encodeURIComponent(query);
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
