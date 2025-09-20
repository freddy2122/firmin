<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<script src="//unpkg.com/alpinejs" defer></script>

    <style>
        :root {
            --color-primary: #EF4444;
            --color-secondary: #1F2937;
            --color-background: #FFFFFF;
        }

        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .border-primary { border-color: var(--color-primary); }
        .bg-secondary { background-color: var(--color-secondary); }
        .text-secondary { color: var(--color-secondary); }

        .card {
            background-color: var(--color-background);
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease-in-out;
        }

        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            border-radius: 4px;
            transition: background-color 0.15s ease-in-out, color 0.15s ease-in-out;
        }

        .sidebar-item:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--color-primary);
        }

        .sidebar-item.active {
            background-color: var(--color-primary);
            color: white;
            font-weight: 600;
        }

        .sidebar-item.active .material-icons {
            color: white;
        }

        .sidebar-item .material-icons {
            margin-right: 12px;
            font-size: 20px;
            color: var(--color-secondary);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside id="sidebar"
               class="w-64 bg-white shadow-lg fixed inset-y-0 left-0 z-40 transform transition-transform duration-200 ease-in-out -translate-x-full md:translate-x-0 md:relative">
            <div class="p-4 text-2xl font-bold text-dark border-b border-gray-700 flex items-center">
                <span class="material-icons mr-2 text-primary">dashboard</span> Mon Dashboard
            </div>
            <nav class="p-4">
    <ul class="space-y-2">
        <li>
            <a href="{{ route('dashboard') }}"
               class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="material-icons">home</span> Accueil
            </a>
        </li>

        <li>
            <a href="{{ route('livres.index') }}"
               class="sidebar-item {{ request()->routeIs('livres.*') ? 'active' : '' }}">
                <span class="material-icons">menu_book</span> Livres
            </a>
        </li>

        <li>
            <a href="{{ route('coaching-offers.index') }}"
               class="sidebar-item {{ request()->routeIs('coaching-offers.*') ? 'active' : '' }}">
                <span class="material-icons">category</span> Types de coaching
            </a>
        </li>
        <li>
            <a href="{{ route('admin.calendly.event_types') }}"
               class="sidebar-item ">
                <span class="material-icons">category</span> Evec
            </a>
        </li>
    </ul>
</nav>

        </aside>

        <!-- Backdrop (mobile only) -->
        <div id="sidebarBackdrop"
             class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"
             onclick="closeSidebar()"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col relative z-10">
            <!-- Top Navbar -->
            <header class="bg-white shadow-md p-4 flex justify-between items-center z-30">
                <div class="flex items-center">
                    <button id="sidebarToggle"
                            class="md:hidden p-2 mr-4 text-secondary focus:outline-none">
                        <span class="material-icons">menu</span>
                    </button>
                    <h1 class="text-3xl font-bold text-secondary">@yield('title', 'Dashboard')</h1>
                </div>
                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center text-sm text-gray-600 hover:text-primary transition-colors duration-200">
                            <span class="material-icons text-base mr-1">logout</span> Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 p-6 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar JS -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarBackdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function toggleSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        sidebarToggle.addEventListener('click', toggleSidebar);
    </script>

</body>
</html>
