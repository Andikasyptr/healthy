<?php 
include('config.php'); 

// Inisialisasi variabel hasil
$show_result = false;

if (isset($_POST['proses'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $sys = (int)$_POST['systolic'];
    $dia = (int)$_POST['diastolic'];
    $gula = (int)$_POST['sugar'];
    $show_result = true;

    // --- LOGIKA MEDIS TEKANAN DARAH (AHA Standard) ---
    if ($sys < 120 && $dia < 80) {
        $st_tensi = "Normal";
        $color_tensi = "text-green-400";
        $desc_tensi = "Tekanan darah Anda ideal. Jantung bekerja dengan beban yang normal. Tetap pertahankan pola makan rendah garam dan olahraga rutin.";
        $s_tensi = "Tekanan darah Anda ideal.";
    } elseif (($sys >= 120 && $sys <= 129) && $dia < 80) {
        $st_tensi = "Meningkat (Elevated)";
        $color_tensi = "text-yellow-400";
        $desc_tensi = "Kondisi 'Pre-Hipertensi'. Pembuluh darah mulai mengalami tekanan ekstra. Jika tidak dijaga, risiko menjadi hipertensi dalam waktu dekat sangat tinggi.";
        $s_tensi = "Waspada, tekanan darah mulai meningkat.";
    } elseif (($sys >= 130 && $sys <= 139) || ($dia >= 80 && $dia <= 89)) {
        $st_tensi = "Hipertensi Tahap 1";
        $color_tensi = "text-orange-400";
        $desc_tensi = "Ini adalah 'Lampu Kuning'. Tekanan darah secara konsisten merusak elastisitas arteri Anda. Risiko penyakit jantung mulai meningkat secara signifikan.";
        $s_tensi = "Anda masuk kategori Hipertensi Tahap 1.";
    } elseif ($sys >= 140 || $dia >= 90) {
        $st_tensi = "Hipertensi Tahap 2";
        $color_tensi = "text-red-500";
        $desc_tensi = "Kondisi Serius. Jantung dipaksa bekerja sangat keras setiap detiknya. Risiko stroke dan serangan jantung berada pada level yang mengkhawatirkan.";
        $s_tensi = "Segera hubungi tenaga medis (Hipertensi Tahap 2).";
    } else {
        $st_tensi = "Hipotensi";
        $color_tensi = "text-blue-400";
        $desc_tensi = "Tekanan darah rendah. Dapat menyebabkan pusing atau pingsan karena aliran darah ke otak kurang optimal.";
        $s_tensi = "Tekanan darah cenderung rendah.";
    }

    // --- LOGIKA MEDIS GULA DARAH SEWAKTU (WHO Standard) ---
    if ($gula < 140) {
        $st_gula = "Normal";
        $color_gula = "text-green-400";
        $desc_gula = "Tubuh Anda mampu mengolah gula (glukosa) dengan baik. Pankreas berfungsi normal dalam memproduksi insulin.";
    } elseif ($gula >= 140 && $gula <= 199) {
        $st_gula = "Prediabetes";
        $color_gula = "text-yellow-400";
        $desc_gula = "Kadar gula darah lebih tinggi dari normal tetapi belum cukup tinggi untuk diabetes. Ini adalah kesempatan terakhir untuk memutar balik kondisi sebelum menjadi Diabetes tipe 2.";
    } else {
        $st_gula = "Diabetes";
        $color_gula = "text-red-500";
        $desc_gula = "Kadar gula darah sangat tinggi. Tubuh tidak lagi bisa mengelola glukosa, yang jika dibiarkan dapat merusak saraf, ginjal, dan mata.";
    }

    $saran_final = "$s_tensi Pastikan Anda memantau secara berkala.";

    mysqli_query($conn, "INSERT INTO health_checks (patient_name, systolic, diastolic, blood_sugar, status_tensi, status_gula, suggestion) 
                        VALUES ('$nama', '$sys', '$dia', '$gula', '$st_tensi', '$st_gula', '$saran_final')");
}
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HealthCheck Pro | Analisis Medis Akurat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white">

    <nav class="bg-white/90 backdrop-blur-md fixed w-full z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 p-2 rounded-xl">
                    <i class="fas fa-shield-heart text-white text-xl"></i>
                </div>
                <span class="text-xl font-bold text-slate-900 tracking-tight">HealthCheck<span class="text-blue-600">Pro</span></span>
            </div>
            <a href="#cek" class="bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-slate-800 transition">Mulai Cek</a>
        </div>
    </nav>

    <!-- Header & Info Medis Tetap Sama -->
    <header class="pt-32 pb-10 lg:pt-48 px-6 text-center max-w-4xl mx-auto">
        <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-tight mb-6 italic">
            Kenali Tubuh Anda <br><span class="text-blue-600">Lebih Dalam.</span>
        </h1>
        <p class="text-slate-500 text-lg">Gunakan alat analisis di bawah untuk memahami angka kesehatan Anda berdasarkan standar medis dunia.</p>
    </header>

    <!-- Analysis Section -->
    <section id="cek" class="py-12 px-6">
        <div class="max-w-6xl mx-auto bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row">
            
            <!-- Form -->
            <div class="p-10 lg:p-16 flex-1 border-r border-slate-800">
                <h2 class="text-3xl font-bold text-white mb-8">Input Data Medis</h2>
                <form action="#cek" method="POST" class="space-y-6 text-white">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Nama Pasien</label>
                        <input type="text" name="nama" class="w-full bg-slate-800 border-none rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Sistolik (Atas)</label>
                            <input type="number" name="systolic" class="w-full bg-slate-800 border-none rounded-2xl p-4" placeholder="120" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Diastolik (Bawah)</label>
                            <input type="number" name="diastolic" class="w-full bg-slate-800 border-none rounded-2xl p-4" placeholder="80" required>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Gula Darah (mg/dL)</label>
                        <input type="number" name="sugar" class="w-full bg-slate-800 border-none rounded-2xl p-4" placeholder="100" required>
                    </div>
                    <button type="submit" name="proses" class="w-full bg-blue-600 hover:bg-blue-500 py-4 rounded-2xl font-bold text-lg transition-all shadow-lg shadow-blue-900/40">
                        Proses Analisis
                    </button>
                </form>
            </div>

           <!-- Result with Explanations -->
            <div class="p-10 lg:p-16 flex-1 bg-slate-800/30">
                <?php if ($show_result): ?>
                    <div class="animate-in fade-in zoom-in duration-500">
                        <div class="mb-10 flex justify-between items-start">
                            <div>
                                <h3 class="text-4xl font-extrabold text-white"><?php echo $nama; ?></h3>
                                <p class="text-blue-400 font-medium italic">Hasil Analisis Anda</p>
                            </div>
                            <!-- TOMBOL RESET UNTUK PENGGUNA BARU -->
                           <!-- TOMBOL RESET UNTUK PENGGUNA BARU -->
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2">
                                <i class="fas fa-refresh"></i> Cek Baru
                            </a>
                        </div>

                        <!-- Info Cards -->
                        <div class="space-y-6">
                            <!-- Tensi Explanation -->
                            <div class="bg-slate-800/50 p-6 rounded-3xl border border-slate-700">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Tekanan Darah</p>
                                        <h4 class="text-2xl font-bold <?php echo $color_tensi; ?>"><?php echo $st_tensi; ?></h4>
                                    </div>
                                    <span class="bg-slate-900 text-white px-3 py-1 rounded-lg text-xs font-mono"><?php echo "$sys/$dia"; ?> mmHg</span>
                                </div>
                                <p class="text-slate-300 text-sm leading-relaxed italic">"<?php echo $desc_tensi; ?>"</p>
                            </div>

                            <!-- Gula Explanation -->
                            <div class="bg-slate-800/50 p-6 rounded-3xl border border-slate-700">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Gula Darah</p>
                                        <h4 class="text-2xl font-bold <?php echo $color_gula; ?>"><?php echo $st_gula; ?></h4>
                                    </div>
                                    <span class="bg-slate-900 text-white px-3 py-1 rounded-lg text-xs font-mono"><?php echo $gula; ?> mg/dL</span>
                                </div>
                                <p class="text-slate-300 text-sm leading-relaxed italic">"<?php echo $desc_gula; ?>"</p>
                            </div>
                        </div>

                        <!-- Final Warning -->
                        <div class="mt-8 p-6 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2rem] text-white">
                            <p class="text-xs font-medium leading-relaxed">
                                <span class="font-bold block mb-1">Penting:</span>
                                Hasil ini adalah referensi sementara. Klik <b>"Cek Baru"</b> di atas jika orang lain ingin menggunakan alat ini.
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- TAMPILAN KOSONG SAAT BELUM ADA INPUT -->
                    <div class="h-full flex flex-col items-center justify-center text-center py-20 lg:py-0">
                        <div class="w-24 h-24 bg-slate-800 rounded-full flex items-center justify-center mb-6 border border-slate-700 animate-pulse">
                            <i class="fas fa-fingerprint text-4xl text-slate-600"></i>
                        </div>
                        <h4 class="text-white text-xl font-bold mb-2">Sistem Siap Analisis</h4>
                        <p class="text-slate-500 text-sm max-w-xs mx-auto leading-relaxed uppercase tracking-widest text-[10px]">
                            Masukkan data medis untuk memulai deteksi otomatis.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- Education Section -->
    <section class="py-24 px-6 bg-slate-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-widest text-sm uppercase">Pusat Edukasi</span>
                <h2 class="text-4xl font-extrabold text-slate-900 mt-2">Wawasan Kesehatan Untuk Anda</h2>
                <div class="w-20 h-1.5 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1: Tekanan Darah -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-red-500 transition-colors">
                        <i class="fas fa-heartpulse text-red-500 text-2xl group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Manajemen Hipertensi</h3>
                    <ul class="space-y-3 text-slate-500 text-sm">
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Kurangi Garam:</b> Batasi konsumsi natrium maksimal 1 sendok teh per hari.</span></li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Aktivitas Fisik:</b> Jalan cepat 30 menit sehari dapat menurunkan tekanan darah secara alami.</span></li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Kelola Stres:</b> Hormon kortisol saat stres memicu penyempitan pembuluh darah.</span></li>
                    </ul>
                </div>

                <!-- Card 2: Diabetes -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 transition-colors">
                        <i class="fas fa-droplet text-blue-500 text-2xl group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Cegah Lonjakan Gula</h3>
                    <ul class="space-y-3 text-slate-500 text-sm">
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Pilih Karbo Kompleks:</b> Ganti nasi putih dengan beras merah atau ubi untuk pelepasan energi stabil.</span></li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Perbanyak Serat:</b> Sayuran hijau membantu memperlambat penyerapan gula di usus.</span></li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-green-500 mt-1"></i> <span><b>Jam Tidur Teratur:</b> Kurang tidur mengganggu kerja hormon insulin dalam tubuh.</span></li>
                    </ul>
                </div>

                <!-- Card 3: Nutrisi -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-orange-500 transition-colors">
                        <i class="fas fa-apple-whole text-orange-500 text-2xl group-hover:text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Gizi Seimbang (4 Sehat 5 Sempurna)</h3>
                    <p class="text-slate-500 text-sm mb-4 leading-relaxed">Pola makan modern kini menekankan pada keberagaman nutrisi dalam satu piring:</p>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-slate-50 p-2 rounded-lg text-[11px] font-bold text-slate-700">🍚 Makanan Pokok</div>
                        <div class="bg-slate-50 p-2 rounded-lg text-[11px] font-bold text-slate-700">🥬 Sayur Mayur</div>
                        <div class="bg-slate-50 p-2 rounded-lg text-[11px] font-bold text-slate-700">🍗 Lauk Pauk</div>
                        <div class="bg-slate-50 p-2 rounded-lg text-[11px] font-bold text-slate-700">🍎 Buah-Buahan</div>
                    </div>
                    <p class="text-[10px] text-blue-600 mt-4 font-semibold uppercase tracking-tighter">*Susu sebagai pelengkap kalsium & vitamin.</p>
                </div>
            </div>

            <!-- Banner Info Tambahan -->
            <div class="mt-12 bg-slate-900 rounded-[3rem] p-8 lg:p-12 text-white relative overflow-hidden">
                <div class="relative z-10 flex flex-col lg:flex-row items-center gap-8">
                    <div class="lg:w-2/3">
                        <h4 class="text-2xl font-bold mb-4">Tahukah Anda?</h4>
                        <p class="text-slate-400 leading-relaxed italic">
                            "Mencegah jauh lebih ekonomis daripada mengobati. Hipertensi sering disebut sebagai <b>'Silent Killer'</b> karena seringkali tidak menunjukkan gejala sampai terjadi komplikasi serius seperti stroke atau serangan jantung."
                        </p>
                    </div>
                    <div class="lg:w-1/3 flex justify-end">
                        <div class="text-right">
                            <p class="text-xs uppercase tracking-widest text-slate-500 mb-2">Konsultasi Lanjutan</p>
                            <p class="text-xl font-bold">Layanan 24/7 Medis</p>
                            <p class="text-sm text-blue-400">Hubungi Fasilitas Kesehatan Terdekat</p>
                        </div>
                    </div>
                </div>
                <!-- Dekorasi Background -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
            </div>
        </div>
    </section>

    <footer class="py-12 text-center text-slate-400 text-sm border-t border-slate-100">
        &copy; 2026 HealthCheckPro - Keamanan Data & Akurasi Medis Terjamin.
    </footer>

</body>
</html>