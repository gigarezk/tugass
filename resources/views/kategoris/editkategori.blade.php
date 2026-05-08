<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Edit Kategori | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="kategori" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Kategori Koleksi</span></h1>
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
            <div class="max-w-3xl mx-auto">

                @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl flex items-center shadow-sm">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                    <span class="text-red-800 font-medium">{{ session('error') }}</span>
                </div>
                @endif

                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Koreksi Data Kategori</h2>
                        <p class="text-slate-500 text-sm mt-1">Perbarui informasi kategori yang sudah tersimpan.</p>
                    </div>
                    <a href="{{ route('kategori.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors shadow-sm text-sm font-medium">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-amber-500">
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Kategori -->
                        <div class="space-y-2">
                            <label for="nama_kategori" class="text-sm font-bold text-slate-700">Nama Kategori <span class="text-red-500">*</span></label>
                            <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                <div class="pl-4 text-slate-400"><i class="fas fa-tag"></i></div>
                                <input type="text" id="nama_kategori" name="nama_kategori" required value="{{ $kategori->nama_kategori }}" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none font-medium">
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="space-y-2">
                            <label for="keterangan" class="text-sm font-bold text-slate-700">Keterangan Singkat</label>
                            <div class="relative flex bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200 pt-3">
                                <div class="pl-4 text-slate-400 mt-0.5"><i class="fas fa-align-left"></i></div>
                                <textarea id="keterangan" name="keterangan" rows="4" class="w-full bg-transparent border-0 ring-0 focus:ring-0 px-4 text-slate-800 focus:outline-none font-medium resize-y mb-3">{{ $kategori->keterangan }}</textarea>
                            </div>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                            <a href="{{ route('kategori.index') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition-colors text-sm">Batal</a>
                            <button type="submit" class="px-7 py-2.5 rounded-xl font-bold text-white bg-amber-500 hover:bg-amber-600 shadow-lg shadow-amber-500/30 transition-all flex items-center gap-2 text-sm">
                                <i class="fas fa-check-circle"></i> Simpan Perubahan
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