<aside id="sidebar" class="fixed left-0 top-0 h-screen w-[260px] bg-white border-r border-[#EDF1F4] flex flex-col z-50">

    <div class="px-8 pt-8 pb-10 flex items-center gap-3">
        <div class="w-14 h-14 rounded-full bg-[#D8FAF8] flex items-center justify-center">
            <i class="fa-solid fa-car text-[#12B8B4] text-2xl"></i>
        </div>
        <div>
            <h1 class="text-[22px] font-extrabold text-[#123C76]">
                GoRent
            </h1>
        </div>
    </div>

    <nav class="flex-1 px-4 space-y-1 overflow-y-auto">

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
            {{ request()->is('dashboard') 
            ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]'
            : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
            <i class="fa-solid fa-house text-xl"></i> Dashboard
        </a>

        @if(auth()->user()?->role === 'Admin')
            <div class="px-8 py-3 mt-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Kelola Sistem</div>
            
            <a href="#" class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]">
                <i class="fa-solid fa-car-side text-xl"></i> Data Mobil
            </a>
            
            <a href="#" class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]">
                <i class="fa-solid fa-list-check text-xl"></i> Data Pesanan
            </a>

            <a href="#" class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]">
                <i class="fa-solid fa-headset text-xl"></i> Pesan Bantuan
            </a>
        @endif


        @if(auth()->user()?->role === 'Penyewa')
            <div class="px-8 py-3 mt-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Aktivitas Saya</div>

            <a href="{{ route('mobil.index') }}"
                class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
                {{ request()->is('mobil*') 
                ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]'
                : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
                <i class="fa-solid fa-car text-xl"></i> Katalog Mobil
            </a>

            <a href="{{ route('pesanan.index') }}"
                class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
                {{ request()->is('pesanan*')
                ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]'
                : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
                <i class="fa-regular fa-calendar-check text-xl"></i> Pesanan Saya
            </a>

            <a href="{{ route('ulasan.index') }}"
                class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
                {{ request()->segment(1) == 'ulasan'
                ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]' 
                : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
                <i class="fa-solid fa-star text-xl"></i> Ulasan Saya
            </a>
        @endif

        <div class="px-8 py-3 mt-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Informasi</div>

        <a href="{{ route('bantuan.index') }}"
            class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
            {{ request()->segment(1) == 'bantuan' 
            ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]' 
            : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
            <i class="fa-regular fa-circle-question text-xl"></i> Bantuan & Keluhan
        </a>

        <a href="{{ route('syarat.index') }}" 
            class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
            {{ request()->segment(1) == 'syarat-ketentuan' 
            ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]' 
            : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
            <i class="fa-regular fa-file-lines text-xl"></i> Syarat & Ketentuan
        </a>

        <a href="/profil"
            class="flex items-center gap-4 px-8 py-5 rounded-r-2xl rounded-l-lg font-bold
            {{ request()->is('profil') || request('menu') == 'profil'
            ? 'bg-[#D8FAF8] text-[#12B8B4] border-l-[6px] border-[#12B8B4]'
            : 'text-[#123C76] hover:bg-[#F4FCFC] hover:text-[#12B8B4]' }}">
            <i class="fa-regular fa-user text-xl"></i> Profil Saya
        </a>
    </nav>

    <div class="p-5 border-t border-gray-100">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full border-2 border-[#12B8B4] text-[#12B8B4] rounded-2xl py-4 font-bold hover:bg-[#12B8B4] hover:text-white transition flex items-center justify-center">
                <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
            </button>
        </form>
    </div>

</aside>