<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Ulasan - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
@include('sections.sidebar')
<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">
@include('sections.topbar')
<main class="p-4 md:p-8">
    <div class="space-y-6">

        <div class="flex items-start gap-6">
            <a href="{{ route('ulasan.belum') }}" class="border border-[#12B8B4] text-[#12B8B4] px-8 py-4 rounded-xl font-bold hover:bg-[#12B8B4] hover:text-white transition-colors">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
            <div>
                <h1 class="text-4xl font-extrabold text-[#123C76]">Buat Ulasan</h1>
                <p class="text-gray-500 mt-2 text-lg">Bagikan pengalaman Anda selama menggunakan layanan GoRent</p>
            </div>
        </div>

        <section class="bg-white rounded-3xl shadow-sm p-8">
            <h2 class="text-xl font-extrabold text-[#123C76] mb-6">Detail Pesanan</h2>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-8">
                    <img src="{{ $mobil->gambar }}" onerror="this.src='https://via.placeholder.com/150'" class="w-44 h-28 object-contain">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#123C76]">{{ $mobil->nama_mobil }}</h3>
                        <p class="text-[#123C76] mt-3"><i class="fa-solid fa-car mr-2"></i>Tipe: {{ $mobil->tipe }}</p>
                        <p class="text-[#123C76] mt-1"><i class="fa-solid fa-gas-pump mr-2"></i>Bahan Bakar: {{ $mobil->bahan_bakar }}</p>
                    </div>
                </div>
            </div>
        </section>

        <form action="{{ route('ulasan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="rating" id="ratingInput" value="5">
            <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">

            <section class="bg-white rounded-3xl shadow-sm p-8">
                
                <div class="pb-8 border-b">
                    <h3 class="font-extrabold text-[#123C76]">Bagaimana pengalaman Anda?</h3>
                    <p class="text-gray-500 mt-1">Beri rating untuk pengalaman keseluruhan Anda</p>
                    <div class="flex gap-4 mt-5 text-4xl text-[#FBBF24] cursor-pointer" id="starContainer">
                        <i class="fa-solid fa-star star-btn" data-value="1"></i>
                        <i class="fa-solid fa-star star-btn" data-value="2"></i>
                        <i class="fa-solid fa-star star-btn" data-value="3"></i>
                        <i class="fa-solid fa-star star-btn" data-value="4"></i>
                        <i class="fa-solid fa-star star-btn" data-value="5"></i>
                    </div>
                </div>

                <div class="py-8 border-b">
                    <h3 class="font-extrabold text-[#123C76]">Tulis ulasan Anda</h3>
                    <p class="text-gray-500 mt-1">Ceritakan pengalaman Anda selama menggunakan layanan GoRent</p>
                    <textarea name="komentar" class="w-full h-32 border rounded-xl mt-5 p-5 outline-none resize-none focus:border-[#12B8B4]" placeholder="Tulis ulasan Anda di sini..." required></textarea>
                </div>

                <div class="py-8 border-b">
                    <h3 class="font-extrabold text-[#123C76]">Unggah Foto (Opsional)</h3>
                    <p class="text-gray-500 mt-1">Tambahkan foto untuk melengkapi ulasan Anda</p>
                    <label class="mt-5 border-2 border-dashed rounded-xl w-full max-w-[420px] p-6 flex items-center gap-5 cursor-pointer hover:bg-gray-50 transition-colors">
                        <i class="fa-regular fa-image text-4xl text-[#123C76]"></i>
                        <div>
                            <p class="font-bold text-[#123C76]" id="fileNameDisplay">Klik untuk upload foto</p>
                            <p class="text-gray-500 text-sm">PNG, JPG maks. 5MB</p>
                        </div>
                        <input type="file" name="foto" id="fotoInput" class="hidden" accept="image/png, image/jpeg, image/jpg">
                    </label>
                </div>

                <div class="flex justify-end gap-4 pt-8">
                    <a href="{{ route('ulasan.belum') }}" class="border px-10 md:px-20 py-4 rounded-xl font-bold text-[#123C76] hover:bg-gray-50 transition-colors">Batal</a>
                    <button type="submit" class="bg-[#12B8B4] text-white px-10 md:px-24 py-4 rounded-xl font-bold hover:bg-[#0fa39f] transition-colors">Kirim Ulasan</button>
                </div>
            </section>
        </form>
        
        <p class="text-center text-sm text-gray-500">© 2026 GoRent. All rights reserved.</p>
    </div>
</main>
</div>

<script>
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            ratingInput.value = value;
            
            stars.forEach(s => {
                if(s.getAttribute('data-value') <= value) {
                    s.classList.remove('fa-regular');
                    s.classList.add('fa-solid');
                } else {
                    s.classList.remove('fa-solid');
                    s.classList.add('fa-regular');
                }
            });
        });
    });

    const fotoInput = document.getElementById('fotoInput');
    const fileNameDisplay = document.getElementById('fileNameDisplay');

    fotoInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            fileNameDisplay.textContent = e.target.files[0].name;
            fileNameDisplay.classList.add('text-[#12B8B4]');
        } else {
            fileNameDisplay.textContent = 'Klik untuk upload foto';
            fileNameDisplay.classList.remove('text-[#12B8B4]');
        }
    });
</script>

</body>
</html>