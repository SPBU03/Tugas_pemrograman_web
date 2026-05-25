<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan & Keluhan - GoRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

@include('sections.sidebar')

<div class="md:ml-[260px] min-h-screen bg-[#F8FCFD]">

@include('sections.topbar')

<main class="p-4 md:p-8">
    <div class="space-y-6">

        @if(session('success'))
            <div class="bg-[#D8FAF8] border border-[#12B8B4] text-[#0fa39f] px-4 py-3 rounded-2xl font-bold mb-4">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <section class="bg-white rounded-3xl shadow-sm p-8 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xl mt-4 leading-8">
                    Punya pertanyaan atau mengalami kendala? <br>
                    Kami siap membantu Anda.
                </p>
            </div>
            <div class="hidden md:flex w-[360px] justify-center">
                <div class="w-48 h-36 bg-[#12B8B4] rounded-[40px] flex items-center justify-center text-white text-7xl">
                    <i class="fa-solid fa-headset"></i>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 xl:grid-cols-[0.8fr_1.2fr] gap-6">

            <div class="space-y-6">
                <section class="bg-white rounded-3xl shadow-sm p-8">
                    <h2 class="text-2xl font-extrabold text-[#123C76] mb-6">Topik Bantuan Populer</h2>
                    @php
                        $topics = [
                            ['fa-regular fa-calendar-check', 'Cara melakukan pemesanan', 'Pelajari langkah mudah memesan mobil di GoRent.'],
                            ['fa-regular fa-credit-card', 'Pembayaran & Refund', 'Informasi metode pembayaran dan kebijakan refund.'],
                            ['fa-regular fa-file-lines', 'Syarat & Dokumen', 'Dokumen apa saja yang diperlukan untuk rental.'],
                            ['fa-solid fa-car', 'Pengambilan & Pengembalian', 'Informasi lokasi dan ketentuan pengambilan mobil.'],
                            ['fa-solid fa-shield-halved', 'Asuransi & Keamanan', 'Perlindungan selama perjalanan bersama GoRent.'],
                        ];
                    @endphp
                    <div class="divide-y">
                        @foreach($topics as $topic)
                        <div class="py-5 flex items-center justify-between cursor-pointer hover:bg-gray-50 transition-colors px-2 rounded-xl">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full bg-[#D8FAF8] flex items-center justify-center text-[#12B8B4] text-2xl">
                                    <i class="{{ $topic[0] }}"></i>
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-[#123C76]">{{ $topic[1] }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $topic[2] }}</p>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right text-[#123C76]"></i>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section class="bg-white rounded-3xl shadow-sm p-8">
                    <h2 class="text-2xl font-extrabold text-[#123C76] mb-4">Hubungi Kami</h2>
                    <p class="text-gray-500 mb-6">Butuh bantuan lebih lanjut? Hubungi tim kami melalui</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-[#D8FAF8] flex items-center justify-center text-[#12B8B4] text-2xl">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-[#123C76]">0812-3456-7890</h3>
                                <p class="text-sm text-gray-500">(08.00 - 20.00 WIB)</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-[#D8FAF8] flex items-center justify-center text-[#12B8B4] text-2xl">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-[#123C76]">support@gorent.id</h3>
                                <p class="text-sm text-gray-500">Respon dalam 1x24 jam</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <section class="bg-white rounded-3xl shadow-sm p-8">
                <h2 class="text-2xl font-extrabold text-[#123C76] mb-6">Kirim Pertanyaan atau Keluhan</h2>
                
                <form action="{{ route('bantuan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label class="font-semibold text-[#123C76]">Pilih Jenis</label>
                        <select name="jenis" class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 outline-none focus:border-[#12B8B4]" required>
                            <option value="" disabled selected>Pilih jenis pertanyaan atau keluhan</option>
                            <option value="Pertanyaan">Pertanyaan Umum</option>
                            <option value="Kendala Teknis">Kendala Aplikasi</option>
                            <option value="Pembayaran">Masalah Pembayaran</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="font-semibold text-[#123C76]">Subjek</label>
                        <input type="text" name="subjek" placeholder="Contoh: Kendala saat pembayaran" class="w-full mt-2 border rounded-xl px-5 py-4 outline-none focus:border-[#12B8B4]" required>
                    </div>

                    <div>
                        <label class="font-semibold text-[#123C76]">Pesan</label>
                        <textarea name="pesan" id="pesanInput" placeholder="Jelaskan pertanyaan atau keluhan Anda secara detail..." class="w-full mt-2 border rounded-xl px-5 py-4 h-52 outline-none resize-none focus:border-[#12B8B4]" required></textarea>
                        <p class="text-right text-gray-400 text-sm mt-1" id="charCount">0/500</p>
                    </div>

                    <div>
                        <label class="font-semibold text-[#123C76]">Lampiran (Opsional)</label>
                        <label class="mt-2 border-2 border-dashed rounded-xl p-6 flex items-center gap-4 max-w-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <i class="fa-solid fa-paperclip text-[#123C76] text-3xl"></i>
                            <div>
                                <p class="font-semibold text-[#123C76]" id="fileDisplay">
                                    Klik untuk upload <span class="font-normal text-gray-500">atau seret file di sini</span>
                                </p>
                                <p class="text-gray-500 text-sm">Maks. 2MB (JPG, PNG, PDF)</p>
                            </div>
                            <input type="file" name="lampiran" id="lampiranInput" class="hidden" accept=".jpg,.jpeg,.png,.pdf">
                        </label>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="bg-[#12B8B4] hover:bg-[#0fa39f] transition-colors text-white px-10 py-4 rounded-xl font-bold flex items-center">
                            <i class="fa-regular fa-paper-plane mr-2"></i> Kirim
                        </button>
                    </div>
                </form>
            </section>

        </div>
        <p class="text-center text-sm text-gray-500">© 2026 GoRent. All rights reserved.</p>
    </div>
</main>
</div>

<script>
    // JS untuk menghitung karakter pesan
    const pesanInput = document.getElementById('pesanInput');
    const charCount = document.getElementById('charCount');
    
    pesanInput.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length + '/500';
        if(length > 500) {
            charCount.classList.add('text-red-500');
        } else {
            charCount.classList.remove('text-red-500');
        }
    });

    // JS untuk mendeteksi file upload
    const lampiranInput = document.getElementById('lampiranInput');
    const fileDisplay = document.getElementById('fileDisplay');

    lampiranInput.addEventListener('change', function(e) {
        if(e.target.files.length > 0) {
            fileDisplay.innerHTML = `<span class="text-[#12B8B4]">${e.target.files[0].name}</span>`;
        } else {
            fileDisplay.innerHTML = `Klik untuk upload <span class="font-normal text-gray-500">atau seret file di sini</span>`;
        }
    });
</script>

</body>
</html>