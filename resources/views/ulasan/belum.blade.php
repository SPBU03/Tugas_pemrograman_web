<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belum Diulas - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
@include('sections.sidebar')
<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">
@include('sections.topbar')
<main class="p-4 md:p-8">
    <div class="space-y-6">

        @if(session('error'))
            <div class="bg-[#FFF0F0] border border-[#EF4444] text-[#EF4444] px-4 py-3 rounded-2xl font-bold mb-4">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <section class="bg-white rounded-3xl shadow-sm p-8 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <div class="w-[260px] flex justify-center">
                    <div class="bg-[#12B8B4] text-white px-10 py-8 rounded-3xl text-2xl shadow-sm">
                        ★ ★ ★ ★ <br> ★
                    </div>
                </div>
                <div>
                    <h2 class="text-2xl font-extrabold text-[#123C76]">Pendapat Anda sangat berarti! 🙂</h2>
                    <p class="text-gray-500 mt-3 leading-7">
                        Berikan ulasan dan rating untuk pengalaman rental mobil Anda bersama GoRent.<br>
                        Ulasan Anda membantu kami untuk terus memberikan layanan terbaik.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-3xl shadow-sm p-8">
            <div class="flex gap-10 border-b font-bold mb-5">
                <a href="{{ route('ulasan.index') }}" class="pb-5 text-[#344054] hover:text-[#12B8B4]">Semua Ulasan</a>
                <button class="pb-5 text-[#12B8B4] border-b-4 border-[#12B8B4]">Belum Diulas</button>
            </div>

            <div class="divide-y">
                @forelse($belumDiulas as $item)
                <div class="py-8 grid grid-cols-1 xl:grid-cols-[1.1fr_1fr_0.8fr] gap-6 items-center">
                    <div class="flex items-center gap-6">
                        <img src="{{ $item->mobil->gambar }}" onerror="this.src='https://via.placeholder.com/150'" class="w-36 h-24 object-contain rounded-xl border p-2">
                        <div>
                            <h3 class="text-xl font-extrabold text-[#123C76]">{{ $item->mobil->nama_mobil }}</h3>
                            <p class="text-gray-500 mt-2"><i class="fa-regular fa-calendar mr-2"></i>{{ \Carbon\Carbon::parse($item->tanggal_pengambilan)->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <span class="bg-[#FFF4DE] text-[#F59E0B] px-4 py-2 rounded-full font-semibold">{{ $item->status_pemesanan }}</span>
                        <div>
                            <h4 class="font-extrabold text-[#123C76]">Tunggu apa lagi?</h4>
                            <p class="text-gray-500 mt-1 text-sm">Bagikan pengalaman Anda menggunakan mobil ini.</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('ulasan.buat', ['mobil_id' => $item->mobil->id]) }}" class="inline-block bg-[#12B8B4] text-white px-10 py-4 rounded-xl font-bold hover:bg-[#0fa39f] transition-colors">Buat Ulasan</a>
                    </div>
                </div>
                @empty
                <div class="text-center pt-10 pb-5">
                    <div class="text-5xl mb-3">📦</div>
                    <h3 class="text-[#123C76] font-extrabold">Tidak ada pesanan yang perlu diulas</h3>
                    <p class="text-gray-500 mt-1">Semua pesanan Anda sudah diulas atau Anda belum melakukan pesanan baru.</p>
                </div>
                @endforelse
            </div>
        </section>

        <p class="text-center text-sm text-gray-500">© 2026 GoRent. All rights reserved.</p>
    </div>
</main>
</div>
</body>
</html>