<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - GoRent</title>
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

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <section class="bg-white rounded-3xl shadow-sm p-8 flex items-center justify-between mb-6">
                <div class="flex items-center gap-8">
                    <div class="relative">
                        <img src="{{ auth()->user()->foto_profil ? asset('uploads/profil/' . auth()->user()->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->nama) . '&background=12B8B4&color=fff&size=200&bold=true' }}"
                             class="w-40 h-40 rounded-full object-cover shadow-md border-4 border-white">
                        
                        <label class="absolute right-2 bottom-2 w-10 h-10 bg-white rounded-full shadow flex items-center justify-center text-[#123C76] hover:text-[#12B8B4] transition-colors cursor-pointer">
                            <i class="fa-solid fa-camera"></i>
                            <input type="file" name="foto_profil" class="hidden" accept="image/*">
                        </label>
                    </div>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-3xl font-extrabold text-[#123C76]">{{ auth()->user()->nama }}</h1>
                            <span class="bg-[#D8FAF8] text-[#0FA39F] px-4 py-1 rounded-full font-bold text-sm uppercase">
                                {{ auth()->user()->role ?? 'Penyewa' }}
                            </span>
                        </div>
                        <p class="text-gray-500 mt-4 font-medium"><i class="fa-regular fa-envelope mr-3 text-[#12B8B4]"></i> {{ auth()->user()->email }}</p>
                        <p class="text-gray-500 mt-3 font-medium"><i class="fa-solid fa-phone mr-3 text-[#12B8B4]"></i> {{ auth()->user()->telepon ?? 'Belum diatur' }}</p>
                    </div>
                </div>
                <button type="submit" class="bg-[#12B8B4] hover:bg-[#0fa39f] text-white px-8 py-4 rounded-2xl font-bold shadow-md transition-all">
                    Simpan Perubahan
                </button>
            </section>

            <div class="grid grid-cols-1 xl:grid-cols-[1.2fr_1fr] gap-6">
                
                <section class="bg-white rounded-3xl shadow-sm p-8">
                    <h2 class="text-2xl font-extrabold text-[#123C76] mb-8">Informasi Akun</h2>
                    <div class="space-y-6">
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-regular fa-user text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ auth()->user()->nama }}" class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]"></div>
                        </div>
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-regular fa-envelope text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]"></div>
                        </div>
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-solid fa-phone text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Nomor Telepon</label>
                            <input type="text" name="telepon" value="{{ auth()->user()->telepon }}" placeholder="0812..." class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]"></div>
                        </div>
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-solid fa-location-dot text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Alamat</label>
                            <input type="text" name="alamat" value="{{ auth()->user()->alamat }}" placeholder="Jl. Contoh..." class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]"></div>
                        </div>
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-regular fa-calendar text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ auth()->user()->tanggal_lahir }}" class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]"></div>
                        </div>
                        <div class="grid grid-cols-[30px_1fr] gap-5 items-center">
                            <i class="fa-regular fa-user text-[#123C76] text-2xl"></i>
                            <div><label class="text-[#123C76] font-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full mt-2 border rounded-xl px-5 py-4 text-gray-700 bg-white focus:outline-none focus:border-[#12B8B4]">
                                <option value="">Pilih</option>
                                <option value="Laki-laki" {{ auth()->user()->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ auth()->user()->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select></div>
                        </div>
                    </div>
                </section>
        </form>
        <div class="space-y-6">
                    
                    <section class="bg-white rounded-3xl shadow-sm p-8">
                        <form action="{{ route('profil.password') }}" method="POST">
                            @csrf
                            <h2 class="text-2xl font-extrabold text-[#123C76] mb-6">
                                <i class="fa-solid fa-lock mr-3 text-[#12B8B4]"></i> Keamanan Akun
                            </h2>
                            <div class="space-y-4 mb-4">
                                <input type="password" name="password_baru" placeholder="Masukkan password baru" required class="w-full border rounded-xl px-5 py-4 text-gray-700 focus:outline-none focus:border-[#12B8B4]">
                            </div>
                            <button type="submit" class="w-full border-2 border-[#12B8B4] text-[#12B8B4] hover:bg-[#12B8B4] hover:text-white px-6 py-4 rounded-xl font-bold transition-colors">
                                Perbarui Password
                            </button>
                        </form>
                    </section>

                    <section class="bg-white rounded-3xl shadow-sm p-8 border border-transparent hover:border-red-100 group">
                        <form action="{{ route('profil.hapus') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun secara permanen?');">
                            @csrf
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-bold text-red-500 text-lg"><i class="fa-regular fa-trash-can mr-2"></i> Hapus Akun</h3>
                                    <p class="text-gray-500 mt-1 text-sm">Akun akan dihapus secara permanen</p>
                                </div>
                                <button type="submit" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white p-4 rounded-xl transition-colors font-bold">
                                    Hapus
                                </button>
                            </div>
                        </form>
                    </section>
                    
                </div>
            </div>
    </div>
</main>
</div>
</body>
</html>