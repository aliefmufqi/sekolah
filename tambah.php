<?php
require 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_sekolah'];
    $alamat = $_POST['alamat'];
    $jenjang = $_POST['jenjang'];
    $telp = $_POST['no_telp'];
    $email = $_POST['email'];
    $website = $_POST['website'];

    if(empty($nama) || empty($alamat) || empty($jenjang)) {
        $error = "Nama sekolah, alamat, dan jenjang wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO sekolah (nama_sekolah, alamat, jenjang, no_telp, email, website) VALUES (:nama, :alamat, :jenjang, :telp, :email, :website)");
            $stmt->execute([
                ':nama' => $nama,
                ':alamat' => $alamat,
                ':jenjang' => $jenjang,
                ':telp' => $telp,
                ':email' => $email,
                ':website' => $website
            ]);
            $success = "Data sekolah berhasil ditambahkan!";
        } catch(PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Tambah Sekolah - EduDir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { dark: '#0f172a', card: '#1e293b', primary: '#6366f1' } } } }
    </script>
</head>
<body class="bg-dark text-slate-200 p-6 md:p-10 font-sans">
    <div class="max-w-3xl mx-auto">
        
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Tambah Data Sekolah</h1>
            <a href="dashboard.php" class="text-sm px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg hover:bg-slate-700 transition-colors"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
        </div>

        <div class="bg-card p-6 md:p-8 rounded-2xl border border-slate-700 shadow-xl">
            <?php if ($success): ?>
                <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/50 text-green-400 text-sm flex items-center gap-3">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/50 text-red-400 text-sm flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nama Sekolah *</label>
                        <input type="text" name="nama_sekolah" required class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-400 mb-2">Alamat Lengkap *</label>
                        <textarea name="alamat" required rows="3" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Jenjang *</label>
                        <select name="jenjang" required class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all">
                            <option value="">Pilih Jenjang</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="SMK">SMK</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Nomor Telepon</label>
                        <input type="text" name="no_telp" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-2">Website</label>
                        <input type="text" name="website" placeholder="www.contoh.sch.id" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-white outline-none transition-all">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700">
                    <button type="submit" class="px-6 py-3 bg-primary hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-primary/30 transition-all">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>