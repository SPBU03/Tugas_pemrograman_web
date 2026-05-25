<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8FCFD] font-sans antialiased flex items-center justify-center min-h-screen py-10">
    
    <div class="w-full max-w-md p-8 bg-white rounded-3xl shadow-lg border border-gray-100">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-extrabold text-[#123C76]">Buat Akun Baru</h2>
            <p class="text-gray-500 mt-2 text-sm font-medium">Bergabunglah dengan GoRent sekarang.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm font-bold mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Nama Lengkap</label>
                <div class="relative">
                    <i class="fa-regular fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Sesuai KTP" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Username</label>
                <div class="relative">
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Buat username" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Alamat Email</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Email yang aktif" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Minimal 6 karakter" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Daftar Sebagai</label>
                <div class="relative">
                    <i class="fa-solid fa-shield-halved absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 z-10"></i>
                    <select name="role" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76] appearance-none" required>
                        <option value="" disabled selected>Pilih jenis akun...</option>
                        <option value="Penyewa">Penyewa (User)</option>
                        <option value="Admin">Pemilik Rental (Admin)</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#12B8B4] hover:bg-[#0e9996] text-white font-bold py-3.5 rounded-xl transition-all shadow-md mt-6">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8 font-medium">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-[#123C76] hover:text-[#0e305e] font-bold transition-colors">Masuk di sini</a>
        </p>
    </div>

</body>
</html>