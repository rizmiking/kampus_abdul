<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Tambahkan di dalam <head> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Memuat Lucide Icons untuk ikon yang bersih -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fc;
        }

        .sidebar {
            transition: transform 0.3s ease-in-out;
        }

        .icon-size {
            width: 20px;
            height: 20px;
        }
    </style>
</head>

<body>

    <script>
        // Fungsi untuk toggle sidebar di mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Memastikan ikon Lucide terrender
        window.onload = function() {
            lucide.createIcons();
        }
    </script>

    <div class="flex h-screen bg-gray-50">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto bg-white border-r shadow-lg lg:static lg:translate-x-0 transform -translate-x-full">
            <div class="flex items-center justify-center h-16 border-b bg-indigo-600 text-white">
                <span class="text-2xl font-semibold tracking-wider">KAMPUS ABDUL</span>
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <!-- Menu Item -->
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-3 font-medium text-sm text-white bg-indigo-500 rounded-lg shadow-md transition duration-150 ease-in-out hover:bg-indigo-700">
                    <i data-lucide="layout-dashboard" class="icon-size mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('mahasiswa.index') }}"
                    class="flex items-center p-3 font-medium text-gray-700 text-sm rounded-lg transition duration-150 ease-in-out hover:bg-gray-100 hover:text-indigo-600">
                    <i data-lucide="graduation-cap" class="icon-size mr-3"></i>
                    Data Mahasiswa
                </a>
                <a href="{{ route('dosen.index') }}"
                    class="flex items-center p-3 font-medium text-gray-700 text-sm rounded-lg transition duration-150 ease-in-out hover:bg-gray-100 hover:text-indigo-600">
                    <i data-lucide="user-cog" class="icon-size mr-3"></i>
                    Data Dosen
                </a>
                <a href="{{ route('mata_kuliah.index') }}"
                    class="flex items-center p-3 font-medium text-gray-700 text-sm rounded-lg transition duration-150 ease-in-out hover:bg-gray-100 hover:text-indigo-600">
                    <i data-lucide="book-open-text" class="icon-size mr-3"></i>
                    Mata Kuliah
                </a>
                <a href="{{ route('krs.index') }}"
                    class="flex items-center p-3 font-medium text-gray-700 text-sm rounded-lg transition duration-150 ease-in-out hover:bg-gray-100 hover:text-indigo-600">
                    <i data-lucide="file-text" class="icon-size mr-3"></i>
                    KRS
                </a>
                <a href="#"
                    class="flex items-center p-3 font-medium text-gray-700 text-sm rounded-lg transition duration-150 ease-in-out hover:bg-gray-100 hover:text-indigo-600">
                    <i data-lucide="settings" class="icon-size mr-3"></i>
                    Pengaturan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header/Navbar -->
            <header class="flex items-center justify-between h-16 bg-white border-b shadow-sm px-6">
                <!-- Mobile Menu Button -->
                <button @click="toggleSidebar()" class="text-gray-500 lg:hidden focus:outline-none"
                    onclick="toggleSidebar()">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <div class="text-xl font-semibold text-gray-800 hidden lg:block">Selamat Datang, Admin!</div>

                <!-- Profile Dropdown (Sederhana) -->
                <div class="flex items-center space-x-3">
                    <span class="text-gray-700 text-sm hidden sm:block">Admin Abdul</span>
                    <div class="relative">
                        <img class="w-10 h-10 rounded-full object-cover border-2 border-indigo-400"
                            src="https://placehold.co/40x40/4f46e5/ffffff?text=A" alt="Avatar">
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6">

                @yield('content')

            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
