<header class="bg-white shadow-sm sticky top-0 z-20 px-8 py-5 flex justify-between items-center">
        
    <div>
        <h1 class="text-2xl font-extrabold text-[#123C76]">
            @if(request()->is('pesanan*')) Pesanan Saya
            @elseif(request()->is('ulasan*')) Ulasan Saya
            @elseif(request()->is('bantuan*')) Bantuan & Keluhan  
            @elseif(request('menu') == 'bantuan') Bantuan & Keluhan
            @elseif(request()->is('syarat-ketentuan*')) Syarat & Ketentuan
            @elseif(request()->is('profil')) Profil Saya
            @elseif(request()->is('mobil*')) Mobil
            @else Dashboard
            @endif
        </h1>

        <p class="text-sm text-gray-500 hidden sm:block">
            @if(request()->is('pesanan*')) Kelola semua pesanan dan riwayat rental Anda
            @elseif(request()->is('ulasan*')) Lihat dan kelola ulasan/rating Anda
            @elseif(request()->is('bantuan*')) Kami siap membantu Anda 
            @elseif(request('menu') == 'bantuan') Kami siap membantu Anda
            @elseif(request()->is('syarat-ketentuan*')) Syarat & Ketentuan
            @elseif(request()->is('profil')) Kelola informasi profil dan pengaturan akun Anda
            @elseif(request()->is('mobil*')) Temukan berbagai pilihan mobil terbaik untuk perjalanan Anda
            @else Pantau aktivitas penyewaan kendaraan dengan mudah
            @endif
        </p>
    </div>
        
    <div class="flex items-center gap-6">
        <button class="relative text-[#123C76] text-2xl hover:text-[#12B8B4] transition-colors">
            <i class="fa-regular fa-bell"></i>
            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
        </button>

        <div class="flex items-center gap-3 border-l border-gray-200 pl-6 cursor-pointer">
            
            <div class="hidden sm:block text-right">
                <h4 class="font-extrabold text-sm text-[#123C76]">{{ auth()->user()?->nama }}</h4>
                <p class="text-[10px] font-bold text-[#12B8B4]">{{ ucfirst(auth()->user()?->role ?? '') }}</p>
            </div>

            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->nama ?? 'G') }}&background=D8FAF8&color=12B8B4&bold=true"
                alt="{{ auth()->user()?->nama ?? 'User' }}"
                class="w-11 h-11 rounded-full object-cover shadow-sm">

            <i class="fa-solid fa-chevron-down text-[#123C76] text-xs ml-1"></i>
        </div>
    </div>

</header>