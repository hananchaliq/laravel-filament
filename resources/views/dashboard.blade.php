<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#09090b] text-[#fafafa] flex min-h-screen">

    <aside class="w-64 bg-[#18181b] border-r border-[#27272a] p-6 hidden md:block">
        <div class="text-[#fbbf24] font-bold text-xl mb-10 flex items-center gap-2">
            <div class="w-8 h-8 bg-[#fbbf24] rounded-md"></div>
            MY APP
        </div>
        <nav class="space-y-2">
            <a href="#" class="block px-4 py-2 bg-[#27272a] text-[#fbbf24] rounded-lg">Dashboard</a>
            <a href="#" class="block px-4 py-2 text-gray-400 hover:text-white hover:bg-[#27272a] rounded-lg">Profile</a>
            <a href="/logout" class="block px-4 py-2 text-red-400 hover:bg-red-900/20 rounded-lg mt-10">Logout</a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold">Dashboard</h2>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-400 italic">Login Sebagai:</span>
                <span class="px-3 py-1 bg-[#27272a] border border-[#fbbf24]/30 text-[#fbbf24] rounded-full text-sm font-medium">
                    {{ session('username') }}
                </span>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 bg-[#18181b] border border-[#27272a] rounded-xl shadow-sm">
                <p class="text-sm text-gray-400">Total User</p>
                <p class="text-3xl font-bold text-white">1,240</p>
            </div>
            <div class="p-6 bg-[#18181b] border border-[#27272a] rounded-xl shadow-sm border-b-2 border-b-[#fbbf24]">
                <p class="text-sm text-gray-400">Status Session</p>
                <p class="text-3xl font-bold text-[#fbbf24]">Active</p>
            </div>
            <div class="p-6 bg-[#18181b] border border-[#27272a] rounded-xl shadow-sm">
                <p class="text-sm text-gray-400">Pesan Selamat Datang</p>
                <p class="text-lg font-medium text-white italic">"Halo, {{ session('username') }}!"</p>
            </div>
        </div>
    </main>

</body>
</html>