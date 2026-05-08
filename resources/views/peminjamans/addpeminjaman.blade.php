<!DOCTYPE html>
<html lang="id">
<head>
    <x-sipus-head title="Catat Peminjaman | SIPUS Admin" />
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- ========== SIDEBAR ========== -->
    <x-sipus-sidebar active="peminjaman" />

    <!-- ========== MAIN ========== -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-8 z-10 sticky top-0 shadow-sm">
            <div>
                <h1 class="text-base font-bold text-slate-800">Manajemen <span class="text-indigo-600">Transaksi Peminjaman</span></h1>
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
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Form Peminjaman Baru</h2>
                        <p class="text-slate-500 text-sm mt-1">Pilih peminjam dan buku yang dipesan, lalu tentukan tanggal kembalinya.</p>
                    </div>
                    <a href="{{ route('peminjaman.index') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 bg-white text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-colors font-medium shadow-sm text-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Form Card -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500">
                    <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Pilih Siswa (Peminjam) -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="siswa_id" class="text-sm font-bold text-slate-700">Nama Peminjam (Anggota) <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-user-graduate"></i></div>
                                    <select id="siswa_id" name="siswa_id" required class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none appearance-none font-medium cursor-pointer">
                                        <option value="" disabled selected>-- Cari / Pilih Peminjam --</option>
                                        @foreach($siswas as $siswa)
                                            <option value="{{ $siswa->id }}">{{ $siswa->nama }} ({{ $siswa->nis ?? '-' }})</option>
                                        @endforeach
                                    </select>
                                    <div class="pr-4 pointer-events-none text-slate-400"><i class="fas fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>

                            <!-- Pilih Buku -->
                            <div class="md:col-span-2 space-y-2">
                                <label for="buku_id" class="text-sm font-bold text-slate-700">Buku yang Dipinjam <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-book"></i></div>
                                    <select id="buku_id" name="buku_id" required class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none appearance-none font-medium cursor-pointer">
                                        <option value="" disabled selected>-- Cari / Pilih Buku (Tersedia) --</option>
                                        @forelse($bukus as $buku)
                                            <option value="{{ $buku->id }}">{{ $buku->judul }} - Stok: {{ $buku->stok }}</option>
                                        @empty
                                            <option value="" disabled>Tidak ada buku yang tersedia (stok kosong).</option>
                                        @endforelse
                                    </select>
                                    <div class="pr-4 pointer-events-none text-slate-400"><i class="fas fa-chevron-down text-xs"></i></div>
                                </div>
                            </div>

                            <!-- Tanggal Pinjam -->
                            <div class="space-y-2">
                                <label for="tanggal_pinjam" class="text-sm font-bold text-slate-700">Tanggal Pinjam <span class="text-red-500">*</span></label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-calendar-check"></i></div>
                                    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required value="{{ date('Y-m-d') }}" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none font-medium">
                                </div>
                            </div>

                            <!-- Tanggal Kembali -->
                            <div class="space-y-2">
                                <label for="tanggal_kembali" class="text-sm font-bold text-slate-700">Jatuh Tempo (Kembali)</label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-xl input-focus-ring transition-all duration-200" id="tanggal_kembali_wrapper">
                                    <div class="pl-4 text-slate-400"><i class="fas fa-calendar-times"></i></div>
                                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="w-full bg-transparent border-0 ring-0 focus:ring-0 py-3 px-4 text-slate-800 focus:outline-none font-medium">
                                </div>
                                <p class="text-xs mt-1 hidden" id="batas_warning">
                                    <i class="fas fa-exclamation-triangle mr-1"></i><span id="batas_warning_text"></span>
                                </p>
                                <p class="text-xs text-slate-400 mt-1" id="batas_info"></p>
                            </div>

                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                            <a href="{{ route('peminjaman.index') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-500 hover:bg-slate-100 transition-colors text-sm">Batal</a>
                            <button type="submit" class="px-7 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 text-sm">
                                <i class="fas fa-check-circle"></i> Setujui Pinjaman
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

    const BATAS_PINJAM = parseInt(localStorage.getItem('sipus_batas_pinjam') || '30');
    let isDateValid = true;
    let swalShown = false; // Mencegah popup muncul berulang

    function toInputDate(date) {
        return date.toISOString().split('T')[0];
    }

    function checkTanggalKembali(showPopup = false) {
        const tglPinjamInput  = document.getElementById('tanggal_pinjam');
        const tglKembaliInput = document.getElementById('tanggal_kembali');
        const batasInfo       = document.getElementById('batas_info');
        const warning         = document.getElementById('batas_warning');
        const warningText     = document.getElementById('batas_warning_text');
        const wrapper         = document.getElementById('tanggal_kembali_wrapper');
        const submitBtn       = document.querySelector('button[type="submit"]');

        if (!tglPinjamInput.value) return;

        const pinjam     = new Date(tglPinjamInput.value);
        const maxKembali = new Date(pinjam);
        maxKembali.setDate(maxKembali.getDate() + BATAS_PINJAM);

        // Set default jika belum diisi
        if (!tglKembaliInput.value) {
            tglKembaliInput.value = toInputDate(maxKembali);
        }

        tglKembaliInput.min = tglPinjamInput.value;

        const selected = new Date(tglKembaliInput.value);
        const maxLabel = maxKembali.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

        if (tglKembaliInput.value && selected > maxKembali) {
            // Melebihi batas
            isDateValid = false;
            warning.className = 'text-xs mt-1 text-red-600 font-semibold flex items-center gap-1';
            warningText.textContent = `Tanggal melebihi batas maksimal ${BATAS_PINJAM} hari! Batas: ${maxLabel}`;
            wrapper.style.borderColor = '#ef4444';
            batasInfo.textContent = '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:-translate-y-0.5');
            }

            // Tampilkan popup peringatan (hanya saat user ubah manual)
            if (showPopup && !swalShown) {
                swalShown = true;
                Swal.fire({
                    icon: 'warning',
                    title: 'Batas Waktu Terlampaui!',
                    html: `<div class="text-sm text-slate-600 space-y-2">
                        <p>Tanggal kembali yang dipilih melebihi batas peminjaman yang telah dikonfigurasi.</p>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-3 mt-3 text-left">
                            <p class="font-bold text-red-700"><i class="fas fa-calendar-times mr-1"></i> Maksimal: <strong>${BATAS_PINJAM} hari</strong></p>
                            <p class="text-red-600 text-xs mt-1">Batas tanggal kembali: <strong>${maxLabel}</strong></p>
                        </div>
                        <p class="text-xs text-slate-400 mt-2">Silakan pilih tanggal yang sesuai batas peminjaman.</p>
                    </div>`,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Mengerti, Saya Perbaiki',
                    showClass: { popup: 'animate__animated animate__shakeX' },
                }).then(() => {
                    swalShown = false;
                    tglKembaliInput.value = toInputDate(maxKembali);
                    checkTanggalKembali(false);
                });
            }
        } else {
            // Normal
            isDateValid = true;
            swalShown = false;
            warning.className = 'text-xs mt-1 hidden';
            warningText.textContent = '';
            wrapper.style.borderColor = '';
            batasInfo.textContent = `Maksimal ${BATAS_PINJAM} hari sejak tanggal pinjam. Batas: ${maxLabel}`;
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('hover:-translate-y-0.5');
            }
        }
    }

    // Inisialisasi (tanpa popup)
    checkTanggalKembali(false);

    document.getElementById('tanggal_pinjam').addEventListener('change', function() {
        document.getElementById('tanggal_kembali').value = '';
        checkTanggalKembali(false);
    });

    // Saat user ubah tanggal kembali secara manual → tampilkan popup jika melebihi
    document.getElementById('tanggal_kembali').addEventListener('change', function() {
        checkTanggalKembali(true);
    });
</script>
</body>
</html>
