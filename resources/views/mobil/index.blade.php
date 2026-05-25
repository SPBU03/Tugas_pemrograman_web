<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mobil - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

@include('sections.sidebar')

<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">

@include('sections.topbar')

<main class="p-4 md:p-8">
    <div class="space-y-6">

        <section class="bg-white rounded-3xl shadow-sm p-6">
            <h2 class="text-xl font-extrabold text-[#123C76] mb-5">
                Cari mobil sesuai kebutuhan Anda
            </h2>
<form action="{{ route('mobil.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-5">
                    
                    <div class="md:col-span-2 border rounded-xl px-4 py-3 flex items-center gap-3">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mobil (Avanza, Honda...)" class="w-full outline-none text-sm">
                    </div>

                    <select name="kategori" class="border rounded-xl px-4 py-3">
                        <option value="">Kategori Semua</option>
                        <option value="MPV" {{ request('kategori') == 'MPV' ? 'selected' : '' }}>MPV</option>
                        <option value="SUV" {{ request('kategori') == 'SUV' ? 'selected' : '' }}>SUV</option>
                        <option value="City Car" {{ request('kategori') == 'City Car' ? 'selected' : '' }}>City Car</option>
                    </select>

                    <select name="transmisi" class="border rounded-xl px-4 py-3">
                        <option value="">Transmisi Semua</option>
                        <option value="Automatic" {{ request('transmisi') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                        <option value="Manual" {{ request('transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    </select>

                    <select name="kapasitas" class="border rounded-xl px-4 py-3">
                        <option value="">Kapasitas Semua</option>
                        <option value="5" {{ request('kapasitas') == '5' ? 'selected' : '' }}>5 Kursi</option>
                        <option value="7" {{ request('kapasitas') == '7' ? 'selected' : '' }}>7 Kursi</option>
                    </select>

                    <button type="submit" class="border rounded-xl px-4 py-3 text-[#12B8B4] hover:bg-[#D8FAF8] transition-colors font-bold">
                        Filter <i class="fa-solid fa-sliders ml-2"></i>
                    </button>
                    
                </div>
            </form>

            <div class="flex flex-wrap items-center justify-between border-t pt-5">
                <div class="flex flex-wrap gap-3">
                    <button class="bg-[#12B8B4] text-white px-7 py-3 rounded-xl font-bold">Semua</button>
                    <button class="border px-7 py-3 rounded-xl hover:bg-gray-50">City Car</button>
                    <button class="border px-7 py-3 rounded-xl hover:bg-gray-50">MPV</button>
                    <button class="border px-7 py-3 rounded-xl hover:bg-gray-50">SUV</button>
                </div>
            </div>

            <p class="mt-5 font-semibold text-[#123C76]">{{ $totalMobil }} mobil tersedia</p>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mt-6">
                @forelse($mobils as $mobil)
                <div class="bg-white border rounded-2xl shadow-sm p-5 relative transition-all hover:shadow-md">
                    <button class="absolute right-5 top-5 text-[#123C76] hover:text-red-500 transition-colors">
                        <i class="fa-regular fa-heart text-xl"></i>
                    </button>

                    <img src="https://hargamitsubishimedan.id/assets/img/all-new-xpander-cross/car/new-xpander-cross-white.png" class="w-full h-40 object-contain mb-4">

                    <div class="flex items-center gap-2">
                        <h3 class="text-xl font-extrabold text-[#123C76] truncate">{{ $mobil->nama_mobil }}</h3>
                        <span class="bg-[#D8FAF8] text-[#0FA39F] text-[10px] px-2 py-1 rounded-full font-bold">
                            {{ $mobil->tipe }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-4 text-xs font-semibold text-gray-500 mt-4">
                        <span><i class="fa-solid fa-users mr-1"></i>{{ $mobil->kapasitas }} Kursi</span>
                        <span><i class="fa-solid fa-sliders mr-1"></i>{{ $mobil->transmisi }}</span>
                        <span><i class="fa-solid fa-gas-pump mr-1"></i>{{ $mobil->bahan_bakar }}</span>
                    </div>

                    <p class="text-gray-500 text-sm mt-5">Mulai dari</p>
                    <p class="text-[#12B8B4] text-xl font-extrabold">
                        Rp {{ number_format($mobil->harga_per_hari, 0, ',', '.') }} 
                        <span class="text-xs text-[#123C76] font-semibold">/ hari</span>
                    </p>

                    <a href="{{ route('mobil.show', $mobil->id) }}"
                    class="mt-5 block text-center bg-[#12B8B4] hover:bg-[#0fa39f] transition-colors text-white py-3 rounded-xl font-bold">
                        Lihat Detail
                    </a>
                </div>
                @empty
                <div class="col-span-4 text-center py-10">
                    <p class="text-gray-500 font-bold">Belum ada mobil yang tersedia.</p>
                </div>
                @endforelse
            </div>

        </section>

        <p class="text-center text-sm text-gray-500">
            © 2026 GoRent. All rights reserved.
        </p>

    </div>
</main>

</div>
</body>
</html>