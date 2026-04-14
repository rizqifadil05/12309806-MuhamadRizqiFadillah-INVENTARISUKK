<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    
    <div class="w-64 bg-blue-700 text-white p-4">

        <h2 class="text-2xl font-bold mb-6">Staff Panel</h2>

        <ul class="space-y-2">

            <li>
                <a href="/staff/dashboard"
                   class="block p-2 rounded hover:bg-blue-500">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/staff/borrowed-items"
                   class="block p-2 rounded hover:bg-blue-500">
                    Peminjaman
                </a>
            </li>

            <li>
                <a href="/staff/items"
                   class="block p-2 rounded hover:bg-blue-500">
                    Item
                </a>
            </li>

            <li>
                <a href="/staff/returned-items"
                   class="block p-2 rounded hover:bg-blue-500">
                    Pengembalian
                </a>
            </li>

            <li class="mt-4 pt-4 border-t border-blue-600">
                <span class="block px-2 text-sm text-blue-300 font-semibold mb-2">User</span>
                <a href="/staff/users/staff"
                   class="block p-2 rounded hover:bg-blue-500">
                    Role Staff
                </a>
            </li>

        </ul>

    </div>

    
    <div class="flex-1 flex flex-col">

       
        <div class="bg-white shadow p-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold">
                Dashboard Staff
            </h1>

            <div class="flex items-center gap-3">
                <span class="text-gray-700">
                    {{ Auth::user()->name ?? 'Staff' }}
                </span>

                <form method="POST" action="/logout" style="display: inline;">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>

        </div>

        
        <div class="p-6">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>
