<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between">
            <h1 class="text-xl font-bold text-blue-600">Inventaris</h1>
            <div>
                <a href="/login" class="text-gray-600 hover:text-blue-600">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="text-center py-20 bg-blue-600 text-white">
        <h2 class="text-4xl font-bold mb-4">Sistem Inventaris Barang</h2>
        <p class="mb-6">Kelola stok, peminjaman, dan pengembalian barang dengan mudah.</p>
        <a href="/login" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold">Mulai Sekarang</a>
    </section>

    <!-- Features -->
    <section class="py-16">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg mb-2">Manajemen Stok</h3>
                <p>Mengelola data barang dan kategori secara efisien.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg mb-2">Peminjaman</h3>
                <p>Catat siapa yang meminjam barang dengan mudah.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-lg mb-2">Pengembalian</h3>
                <p>Monitor pengembalian barang dengan rapi.</p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white text-center py-6 mt-10 shadow-inner">
        <p class="text-gray-500">© 2026 Inventaris App</p>
    </footer>

</body>
</html>
