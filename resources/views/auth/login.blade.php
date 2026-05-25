<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F8FCFD] font-sans antialiased flex items-center justify-center min-h-screen">
    
    <div class="w-full max-w-md p-8 bg-white rounded-3xl shadow-lg border border-gray-100">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-[#12B8B4] text-white text-3xl font-black shadow-lg shadow-[#12B8B4]/20 mb-5">
                G
            </div>
            <h2 class="text-3xl font-extrabold text-[#123C76]">Selamat Datang!</h2>
            <p class="text-gray-500 mt-2 text-sm font-medium">Silakan masuk untuk melanjutkan ke GoRent.</p>
        </div>

        @if(session('success'))
            <div class="bg-[#D8FAF8] text-[#12B8B4] p-4 rounded-xl text-sm font-bold mb-6 flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-lg"></i> {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Alamat Email</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Contoh: email@anda.com" required>
                </div>
                @error('email')
                    <p class="text-red-500 text-xs font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-[#123C76] mb-2">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" class="w-full bg-[#F8FCFD] border border-gray-200 pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:border-[#12B8B4] focus:ring-1 focus:ring-[#12B8B4] transition-colors text-sm font-medium text-[#123C76]" placeholder="Masukkan kata sandi" required>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-[#123C76] hover:bg-[#0e305e] text-white font-bold py-3.5 rounded-xl transition-all shadow-md mt-4">
                Masuk Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8 font-medium">
            Belum punya akun? <a href="{{ route('register') }}" class="text-[#12B8B4] hover:text-[#0e9996] font-bold transition-colors">Daftar di sini</a>
        </p>
    </div>

</body>
</html>