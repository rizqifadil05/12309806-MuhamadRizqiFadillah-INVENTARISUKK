<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-600 text-white min-h-screen p-5">
        <h1 class="text-2xl font-bold mb-8">Inventaris</h1>

        <ul class="space-y-4">
            <li>
                <a href="/admin/dashboard"
                   class="block p-2 rounded {{ request()->is('admin/dashboard') ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
                   Dashboard
                </a>
            </li>

            <li>
                <a href="/admin/categories"
                   class="block p-2 rounded {{ request()->is('admin/categories*') ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
                   Kategori Item
                </a>
            </li>

            <li>
                <a href="/admin/items"
                   class="block p-2 rounded {{ request()->is('admin/items*') ? 'bg-blue-500' : 'hover:bg-blue-500' }}">
                   Data Barang
                </a>
            </li>

            <li x-data="{ open: false }">
                <button @click="open = !open"
                    class="w-full text-left p-2 rounded hover:bg-blue-500">
                    User
                </button>

                <ul x-show="open" class="ml-4 mt-2 space-y-2">
                    <li>
                        <a href="/admin/users/admin"
                            class="block p-2 rounded hover:bg-blue-500">
                            Admin
                        </a>
                    </li>
                    <li>
                        <a href="/admin/users/staff"
                        class="block p-2 rounded hover:bg-blue-500">
                        Staff
                    </a>
                </li>
             </ul>
            </li>
        </ul>

        <form method="POST" action="/logout" class="mt-10">
            @csrf
            <button class="w-full bg-white text-blue-600 py-2 rounded">
                Logout
            </button>
        </form>
    </aside>

    <!-- Content -->
    <div class="flex-1">

        <!-- Navbar -->
        <div class="bg-white shadow p-4">
            Halo, {{ auth()->user()->name }} 👋
        </div>

        <!-- ISI HALAMAN -->
        <div class="p-6">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>