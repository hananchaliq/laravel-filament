<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Profil Saya - {{ $nama }}</title>
   <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-900">

   <div class="min-h-screen flex items-center justify-center p-4">

      <div
         class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow duration-300">

         <div class="h-32 bg-sky-600"></div>

         <div class="p-8 pt-0 relative">

            <div class="absolute -top-16 left-8">
               <img src="{{ asset($foto) }}" alt="Foto Profil {{ $nama }}"
                  class="w-32 h-32 rounded-full border-4 border-white shadow-md object-cover">
            </div>

            <div class="h-20"></div>

            <div class="mb-6">
               <h1 class="text-3xl font-bold text-gray-950">{{ $nama }}</h1>
               <p class="text-lg text-sky-700 font-medium">{{ $asal_sekolah }}</p>
            </div>

            <div class="space-y-4 text-sm">
               <div class="flex items-start gap-3">
                  <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <div>
                     <span class="block font-semibold text-gray-600">Alamat:</span>
                     <span class="text-gray-800">{{ $alamat }}</span>
                  </div>
               </div>
            </div>

            <div class="mt-8 border-t border-gray-100 pt-6">
               <h2 class="text-lg font-semibold text-gray-950 mb-3">Tentang Saya (Bio)</h2>
               <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 italic text-gray-700 leading-relaxed">
                  "{{ $bio }}"
               </div>
            </div>

            <div class="mt-8 flex gap-3">
               <a href="/"
                  class="px-5 py-2.5 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-700 transition">
                  Kembali ke Halaman Utama
               </a>
            </div>
         </div>
      </div>
   </div>

</body>

</html>