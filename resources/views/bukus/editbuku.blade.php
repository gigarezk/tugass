<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Edit Data Buku | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="buku" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Koleksi Buku</span></h1>
                <p class="text-xs text-slate-400 mt-0.5" id="live-date">Memuat tanggal...</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:flex items-center gap-1.5 text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    Sistem Online
                </span>
                <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-black text-sm">A</div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-100">
            <div class="max-w-4xl mx-auto">

                <!-- Page Header -->
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Edit Data Buku</h2>
                        <p class="text-slate-500 text-sm mt-1">Ubah informasi untuk buku <strong class="text-slate-700">{{ $buku->judul }}</strong>.</p>
                    </div>
                    <a href="{{ route('buku.index') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors font-medium shadow-sm text-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-amber-500">
                    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Judul Buku -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="judul" class="text-sm font-bold text-slate-700">Judul Buku <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-book"></i></div>
                                    <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required placeholder="Judul Buku" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none font-medium">
                                </div>
                            </div>

                            <!-- Penulis -->
                            <div class="space-y-2">
                                <label for="penulis" class="text-sm font-bold text-slate-700">Penulis <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-pen-nib"></i></div>
                                    <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required placeholder="Nama Penulis" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>
                            </div>

                            <!-- Tahun Terbit -->
                            <div class="space-y-2">
                                <label for="tahun_terbit" class="text-sm font-bold text-slate-700">Tahun Terbit <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-calendar-alt"></i></div>
                                    <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required placeholder="Contoh: 2024" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>
                            </div>

                            <!-- Kategori -->
                            <div class="space-y-2">
                                <label for="kategori_id" class="text-sm font-bold text-slate-700">Kategori <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-layer-group"></i></div>
                                    <select id="kategori_id" name="kategori_id" required class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none appearance-none font-medium">
                                        <option value="" disabled>-- Pilih Kategori --</option>
                                        @forelse($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" {{ (old('kategori_id', $buku->kategori_id) == $kategori->id) ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori ?? 'Kategori ' . $kategori->id }}
                                            </option>
                                        @empty
                                            <option value="" disabled>Belum ada kategori!</option>
                                        @endforelse
                                    </select>
                                    <div class="pr-4 pointer-events-none text-slate-400"><i class="fas fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>

                            <!-- Rak -->
                            <div class="space-y-2">
                                <label for="rak_id" class="text-sm font-bold text-slate-700">Rak <span class="text-xs text-slate-400 font-normal">(Opsional)</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-archive"></i></div>
                                    <select id="rak_id" name="rak_id" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none appearance-none font-medium">
                                        <option value="">-- Tidak Ada Rak --</option>
                                        @forelse($raks as $rak)
                                            <option value="{{ $rak->id }}" {{ (old('rak_id', $buku->rak_id) == $rak->id) ? 'selected' : '' }}>
                                                {{ $rak->nama_rak }}{{ $rak->lokasi ? ' — ' . $rak->lokasi : '' }}
                                            </option>
                                        @empty
                                            <option value="" disabled>Belum ada rak tersedia.</option>
                                        @endforelse
                                    </select>
                                    <div class="pr-4 pointer-events-none text-slate-400"><i class="fas fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>

                            <!-- Stok -->
                            <div class="space-y-2">
                                <label for="stok" class="text-sm font-bold text-slate-700">Jumlah Stok <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-box"></i></div>
                                    <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $buku->stok) }}" required placeholder="Masukkan jumlah buku" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>
                            </div>

                            <!-- Cover -->
                            <div class="space-y-2">
                                <label for="cover" class="text-sm font-bold text-slate-700">Gambar Cover <span class="text-xs text-slate-400 font-normal">(Opsional)</span></label>
                                <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 rounded-xl p-2 transition-all duration-200">
                                    @if($buku->cover)
                                        <div class="w-12 h-16 bg-slate-200 rounded overflow-hidden flex-shrink-0">
                                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-12 h-16 bg-slate-200 rounded flex-shrink-0 flex items-center justify-center text-slate-400">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                    <input type="file" id="cover" name="cover" accept="image/*" class="w-full bg-transparent border-0 ring-0 focus:ring-0 p-1 text-slate-800 focus:outline-none file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-slate-500 mt-1">* Biarkan kosong jika tidak ingin mengubah cover.</p>
                            </div>

                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                            <a href="{{ route('buku.index') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition-colors text-sm">Batal</a>
                            <button type="submit" class="px-7 py-2.5 rounded-xl font-bold text-white bg-amber-500 hover:bg-amber-600 shadow-lg shadow-amber-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 text-sm">
                                <i class="fas fa-save"></i> Perbarui Buku
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    // Date initialized via component component head
</script>
</body>
</html>