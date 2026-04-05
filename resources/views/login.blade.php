<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Filament Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#09090b] text-[#fafafa] flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md p-8 bg-[#18181b] border border-[#27272a] rounded-xl shadow-2xl">
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold tracking-tight text-white">Sign In</h1>
            <p class="text-sm text-gray-400">Masuk ke dashboard.</p>
        </div>

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                <input type="text" name="username" 
                    class="w-full px-4 py-2 bg-[#09090b] border border-[#27272a] rounded-lg focus:ring-2 focus:ring-[#fbbf24] focus:border-transparent outline-none transition duration-200"
                    placeholder="Contoh: hanan_ganteng" required>
                @error('username')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
                class="w-full py-2.5 px-4 bg-[#fbbf24] hover:bg-[#f59e0b] text-[#09090b] font-bold rounded-lg transition duration-200 transform active:scale-[0.98]">
                Sign In
            </button>
        </form>
    </div>

</body>
</html>