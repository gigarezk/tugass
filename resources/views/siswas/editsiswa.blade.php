<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Edit Siswa | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="siswa" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Anggota Perpustakaan</span></h1>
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

                @if($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-circle text-red-500 text-lg mr-2"></i>
                        <span class="text-red-800 font-bold">Terjadi Kesalahan!</span>
                    </div>
                    <ul class="text-sm text-red-700 ml-6 list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Page Header -->
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Edit Data Anggota</h2>
                        <p class="text-slate-500 text-sm mt-1">Memperbarui informasi biodata siswa: <strong class="text-slate-700">{{ $siswa->nama }}</strong>.</p>
                    </div>
                    <a href="{{ route('siswa.index') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors font-medium shadow-sm text-sm">
                        <i class="fas fa-arrow-left"></i> Batal / Kembali
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-amber-500">
                    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="nama" class="text-sm font-bold text-slate-700">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-id-badge"></i></div>
                                    <input type="text" id="nama" name="nama" value="{{ old('nama', $siswa->nama) }}" required placeholder="Contoh: Budi Santoso" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none font-medium">
                                </div>
                            </div>

                            <!-- NIS -->
                            <div class="space-y-2">
                                <label for="nis" class="text-sm font-bold text-slate-700">Nomor Induk Siswa (NIS)</label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-hashtag"></i></div>
                                    <input type="text" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" placeholder="Opsional (Misal: 10123...)" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>
                            </div>

                            <!-- Kelas -->
                            <div class="space-y-2">
                                <label for="kelas" class="text-sm font-bold text-slate-700">Jenjang / Kelas</label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-chalkboard"></i></div>
                                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: XII - 3" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>
                            </div>

                            <!-- Jurusan -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="jurusan" class="text-sm font-bold text-slate-700">Konsentrasi / Jurusan</label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-graduation-cap"></i></div>
                                    <select id="jurusan" name="jurusan" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none appearance-none cursor-pointer">
                                        <option value="" disabled {{ old('jurusan', $siswa->jurusan) ? '' : 'selected' }}>Pilih Jurusan...</option>
                                        <option value="PPLG" {{ old('jurusan', $siswa->jurusan) == 'PPLG' ? 'selected' : '' }}>PPLG</option>
                                        <option value="DKV" {{ old('jurusan', $siswa->jurusan) == 'DKV' ? 'selected' : '' }}>DKV</option>
                                        <option value="TJKT" {{ old('jurusan', $siswa->jurusan) == 'TJKT' ? 'selected' : '' }}>TJKT</option>
                                        <option value="BD" {{ old('jurusan', $siswa->jurusan) == 'BD' ? 'selected' : '' }}>BD</option>
                                    </select>
                                    <div class="pr-4 text-slate-400 pointer-events-none"><i class="fas fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>

                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                            <a href="{{ route('siswa.index') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition-colors text-sm">Abaikan Perubahan</a>
                            <button type="submit" class="px-7 py-2.5 rounded-xl font-bold text-white bg-amber-500 hover:bg-amber-600 shadow-lg shadow-amber-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 text-sm">
                                <i class="fas fa-check-double"></i> Perbarui Identitas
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
