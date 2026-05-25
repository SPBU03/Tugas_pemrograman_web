<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $mobil->nama_mobil }} - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

@include('sections.sidebar')

<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">

@include('sections.topbar')

<main class="p-4 md:p-8">
    <div class="space-y-6">

        <div class="grid grid-cols-1 xl:grid-cols-[1.1fr_0.9fr] gap-6">
            
            <div class="space-y-0">
                <section class="bg-white rounded-t-3xl shadow-sm p-8">
                    <a href="{{ route('mobil.index') }}" class="text-[#123C76] font-semibold hover:text-[#12B8B4] transition-colors">
                        <i class="fa-solid fa-arrow-left mr-3"></i> Kembali ke daftar mobil
                    </a>

                    <div class="relative mt-8">
                        <button class="absolute right-0 top-0 text-[#123C76] text-3xl">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <img src="https://hargamitsubishimedan.id/assets/img/all-new-xpander-cross/car/new-xpander-cross-white.png" class="w-full h-[330px] object-contain">
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center gap-3">
                            <h1 class="text-4xl font-extrabold text-[#123C76]">
                                {{ $mobil->nama_mobil }}
                            </h1>
                            <span class="bg-[#D8FAF8] text-[#0FA39F] px-3 py-1 rounded-full font-bold">
                                {{ $mobil->tipe }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 mt-4">
                            <span class="text-yellow-400 text-xl">★★★★★</span>
                            <span class="text-[#123C76] font-semibold">Belum ada ulasan</span>
                        </div>

                        <div class="flex flex-wrap gap-8 mt-8 text-[#123C76] font-semibold">
                            <span><i class="fa-solid fa-users mr-2"></i>{{ $mobil->kapasitas }} Kursi</span>
                            <span><i class="fa-solid fa-sliders mr-2"></i>{{ $mobil->transmisi }}</span>
                            <span><i class="fa-solid fa-gas-pump mr-2"></i>{{ $mobil->bahan_bakar }}</span>
                            <span><i class="fa-solid fa-palette mr-2"></i>Warna {{ $mobil->warna }}</span>
                            <span><i class="fa-regular fa-calendar-check mr-2"></i>Tahun {{ $mobil->tahun }}</span>
                        </div>
                    </div>
                </section>

                <section class="bg-white rounded-b-3xl shadow-sm p-8 border-t">
                    <h2 class="text-xl font-extrabold text-[#123C76] mb-4">Deskripsi Singkat</h2>
                    <p class="text-gray-600 leading-8 max-w-xl">
                        Kendaraan {{ $mobil->merek }} seri {{ $mobil->nama_mobil }} ini memiliki plat nomor <strong>{{ $mobil->plat_nomor }}</strong>. Sangat cocok disewa untuk berbagai kebutuhan perjalanan Anda.
                    </p>

                    <h2 class="text-xl font-extrabold text-[#123C76] mt-8 mb-5">Fitur Standard</h2>
                    <div class="grid grid-cols-2 gap-4 text-[#123C76]">
                        <p><i class="fa-solid fa-circle-check text-[#12B8B4] mr-3"></i>AC Dingin</p>
                        <p><i class="fa-solid fa-circle-check text-[#12B8B4] mr-3"></i>Audio MP3/USB</p>
                        <p><i class="fa-solid fa-circle-check text-[#12B8B4] mr-3"></i>Sabuk Pengaman</p>
                        <p><i class="fa-solid fa-circle-check text-[#12B8B4] mr-3"></i>P3K & Dongkrak</p>
                    </div>
                </section>
            </div>

            <div class="space-y-6">
                <form action="{{ route('pemesanan.checkout') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">
                    <input type="hidden" name="harga_per_hari" value="{{ $mobil->harga_per_hari }}">

                    <section class="bg-white rounded-3xl shadow-sm p-8 mb-6">
                        <section class="bg-white rounded-3xl shadow-sm p-8 mb-6">
                        
                        @if ($errors->any())
                            <div class="bg-red-50 text-red-500 p-4 rounded-xl mb-6 border border-red-100">
                                <ul class="list-disc pl-5 text-sm font-bold">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <h2 class="text-2xl font-extrabold text-[#123C76] mb-8">Pilih Tanggal Sewa</h2>
                        <!-- <h2 class="text-2xl font-extrabold text-[#123C76] mb-8">Pilih Tanggal Sewa</h2> -->

                        <div class="space-y-6">
                            <div>
                                <label class="font-semibold text-[#123C76]">Tanggal Pengambilan</label>
                                <input type="date" name="tanggal_pengambilan" class="w-full mt-3 border rounded-xl px-5 py-4 focus:outline-none focus:border-[#12B8B4]" required>
                            </div>
                            <div>
                                <label class="font-semibold text-[#123C76]">Tanggal Pengembalian</label>
                                <input type="date" name="tanggal_pengembalian" class="w-full mt-3 border rounded-xl px-5 py-4 focus:outline-none focus:border-[#12B8B4]" required>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="font-semibold text-[#123C76]">Jam Ambil</label>
                                    <input type="time" name="jam_pengambilan" class="w-full mt-3 border rounded-xl px-5 py-4 focus:outline-none focus:border-[#12B8B4]" required>
                                </div>
                                <div>
                                    <label class="font-semibold text-[#123C76]">Jam Kembali</label>
                                    <input type="time" name="jam_pengembalian" class="w-full mt-3 border rounded-xl px-5 py-4 focus:outline-none focus:border-[#12B8B4]" required>
                                </div>
                            </div>

                            <div>
                                <label class="font-semibold text-[#123C76]">Lokasi Penjemputan / Antar</label>
                                <input type="text" name="lokasi_pengambilan" placeholder="Contoh: Bandara / Stasiun" class="w-full mt-3 border rounded-xl px-5 py-4 focus:outline-none focus:border-[#12B8B4]" required>
                            </div>
                        </div>
                    </section>

                    <section class="bg-white rounded-3xl shadow-sm p-8">
                        <h2 class="text-2xl font-extrabold text-[#123C76] mb-8">Rincian Harga (Per Hari)</h2>
                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-extrabold text-[#123C76]">Harga Sewa / Hari</p>
                                </div>
                                <p class="text-2xl font-extrabold text-[#12B8B4]">
                                    Rp {{ number_format($mobil->harga_per_hari, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="bg-[#F1FAFA] rounded-2xl p-6 mt-8 flex gap-4">
                            <i class="fa-solid fa-circle-info text-[#12B8B4] text-2xl"></i>
                            <div>
                                <h3 class="font-bold text-[#12B8B4]">Informasi Penting</h3>
                                <p class="text-gray-600 mt-2 text-sm">
                                    Total harga akhir akan dikalkulasikan berdasarkan jumlah hari sewa saat Anda menekan tombol Konfirmasi.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-8 flex justify-center items-center gap-3 bg-[#12B8B4] hover:bg-[#0fa39f] transition-colors text-white py-5 rounded-xl font-bold text-lg">
                            Konfirmasi <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </section>
                </form>

            </div>
        </div>
    </div>
</main>
</div>
</body>
</html>