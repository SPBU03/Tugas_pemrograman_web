<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Saya - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

@include('sections.sidebar')

<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">

@include('sections.topbar')

<main class="p-4 md:p-8 relative">
    <div class="space-y-6">

        @if(session('success'))
            <div class="bg-[#D8FAF8] border border-[#12B8B4] text-[#0fa39f] px-4 py-3 rounded-2xl font-bold mb-4">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <section class="bg-white rounded-3xl shadow-sm p-8 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <div class="w-[260px] flex justify-center">
                    <div class="w-44 h-32 rounded-full bg-[#D8FAF8] flex items-center justify-center">
                        <div class="bg-[#12B8B4] text-white px-8 py-5 rounded-2xl text-2xl">
                            ★ ★ ★ ★ ★
                        </div>
                    </div>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-[#123C76]">Pendapat Anda sangat berarti! 🙂</h2>
                    <p class="text-gray-500 mt-3 max-w-xl leading-7">
                        Berikan ulasan dan rating untuk pengalaman rental mobil Anda bersama GoRent.
                        Ulasan Anda membantu kami untuk terus memberikan layanan terbaik.
                    </p>
                </div>
            </div>
            <a href="{{ route('ulasan.buat') }}" class="inline-flex items-center bg-[#12B8B4] text-white px-8 py-4 rounded-xl font-bold hover:bg-[#0fa39f] transition-colors">
                <i class="fa-solid fa-pen mr-2"></i> Buat Ulasan
            </a>
        </section>

        <section class="bg-white rounded-3xl shadow-sm p-8">
            <div class="flex gap-10 border-b pb-5 font-bold">
                <button class="text-[#12B8B4] border-b-4 border-[#12B8B4] pb-5 -mb-5">Semua Ulasan</button>
                <a href="{{ route('ulasan.belum') }}" class="text-[#344054] hover:text-[#12B8B4]">Belum Diulas</a>
            </div>

            <div class="divide-y">
                @forelse($ulasans as $ulasan)
                <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1.4fr_0.9fr] gap-8 py-8 items-start">
                    
                    <div class="flex gap-6 items-center">
                        <img src="{{ $ulasan->mobil->gambar ?? '' }}" onerror="this.onerror=null; this.src='https://placehold.co/150x100?text=Foto+Mobil'" class="w-36 h-24 object-contain rounded-xl border p-2 bg-gray-50 shadow-sm">
                        <div>
                            <div class="flex items-center gap-3">
                                <h3 class="text-xl font-extrabold text-[#123C76]">{{ $ulasan->mobil->nama_mobil ?? 'Mobil Dihapus' }}</h3>
                                <span class="bg-[#D8FAF8] text-[#0FA39F] px-3 py-1 rounded-full text-sm font-bold">Selesai</span>
                            </div>
                            <p class="text-gray-500 mt-2"><i class="fa-solid fa-car mr-2"></i>{{ $ulasan->mobil->merek ?? '-' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-[#123C76] mb-2 font-bold">Ulasan Anda</p>
                        <div class="text-[#FBBF24] text-2xl flex gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $ulasan->rating)
                                    <i class="fa-solid fa-star"></i>
                                @else
                                    <i class="fa-regular fa-star text-gray-300"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="text-gray-600 mt-3 leading-7 italic">"{{ $ulasan->komentar }}"</p>
                    </div>

                    <div class="text-right">
                        <p class="text-gray-500 mb-6"><i class="fa-regular fa-calendar mr-2"></i>Diulas pada {{ $ulasan->created_at->format('d M Y') }}</p>
                        
                        @if($ulasan->foto)
                            <button onclick="bukaModalFoto('{{ asset('uploads/ulasan/' . $ulasan->foto) }}')" class="inline-flex items-center gap-2 bg-[#F8FCFD] border-2 border-[#12B8B4] px-4 py-2 rounded-xl text-sm text-[#12B8B4] font-bold hover:bg-[#12B8B4] hover:text-white transition-all cursor-pointer shadow-sm">
                                <i class="fa-solid fa-image"></i> Lihat Lampiran
                            </button>
                        @endif
                    </div>
                </div>

                @empty
                <div class="py-16 text-center">
                    <div class="w-24 h-24 bg-[#F8FCFD] rounded-full flex items-center justify-center mx-auto mb-4 text-[#12B8B4] text-4xl">
                        <i class="fa-regular fa-star"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-[#123C76]">Belum ada ulasan</h3>
                    <p class="text-gray-500 mt-2">Anda belum memberikan ulasan pada pesanan apa pun.</p>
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

<div id="modalFoto" class="fixed inset-0 z-[100] hidden bg-black bg-opacity-80 flex items-center justify-center p-4 backdrop-blur-sm transition-opacity">
    <div class="relative bg-white rounded-3xl p-4 max-w-3xl w-full shadow-2xl scale-100 transform transition-transform">
        
        <button onclick="tutupModalFoto()" class="absolute -top-5 -right-5 w-12 h-12 bg-red-500 text-white rounded-full font-bold shadow-lg flex items-center justify-center hover:bg-red-600 border-4 border-white transition-transform hover:scale-110">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>

        <div class="text-center mb-4 mt-2">
            <h3 class="text-xl font-extrabold text-[#123C76]">Lampiran Foto Ulasan</h3>
        </div>
        
        <div class="bg-gray-100 rounded-2xl flex items-center justify-center overflow-hidden min-h-[300px]">
            <img id="gambarModal" src="" class="w-full h-auto max-h-[70vh] object-contain rounded-xl">
        </div>
    </div>
</div>

<script>
    function bukaModalFoto(urlGambar) {
        // Masukkan link gambar ke dalam elemen img di modal
        document.getElementById('gambarModal').src = urlGambar;
        // Hapus class 'hidden' untuk menampilkan modal
        document.getElementById('modalFoto').classList.remove('hidden');
    }

    function tutupModalFoto() {
        // Tambahkan kembali class 'hidden' untuk menyembunyikan modal
        document.getElementById('modalFoto').classList.add('hidden');
        // Kosongkan sumber gambar (opsional)
        document.getElementById('gambarModal').src = '';
    }
</script>

</body>
</html>