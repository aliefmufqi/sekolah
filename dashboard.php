<?php
require 'koneksi.php';

// Cek Session
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Statistik
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM sekolah")->fetchColumn(),
    'sd' => $pdo->query("SELECT COUNT(*) FROM sekolah WHERE jenjang = 'SD'")->fetchColumn(),
    'smp' => $pdo->query("SELECT COUNT(*) FROM sekolah WHERE jenjang = 'SMP'")->fetchColumn(),
    'sma' => $pdo->query("SELECT COUNT(*) FROM sekolah WHERE jenjang = 'SMA'")->fetchColumn(),
    'smk' => $pdo->query("SELECT COUNT(*) FROM sekolah WHERE jenjang = 'SMK'")->fetchColumn()
];

// Data Table (Ambil Semua)
$stmt = $pdo->query("SELECT * FROM sekolah ORDER BY created_at DESC");
$sekolahList = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EduDir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { dark: '#0f172a', card: '#1e293b', primary: '#6366f1', secondary: '#a855f7' } } }
        }
    </script>
</head>
<body class="bg-dark text-slate-200 font-sans flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-card border-r border-slate-800 hidden md:flex flex-col fixed h-full z-10">
        <div class="h-16 flex items-center px-6 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-primary/20"><i class="fas fa-graduation-cap"></i></div>
                <span class="text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">EduDir.</span>
            </div>
        </div>
        <div class="flex-1 py-6 px-4 space-y-2">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 bg-primary/10 text-primary rounded-xl font-medium border border-primary/20"><i class="fas fa-chart-pie w-5"></i> Dashboard</a>
            <a href="index.php" target="_blank" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl font-medium transition-colors"><i class="fas fa-external-link-alt w-5"></i> Lihat Web</a>
        </div>
        <div class="p-4 border-t border-slate-800">
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl font-medium transition-colors"><i class="fas fa-sign-out-alt w-5"></i> Logout</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 md:ml-64 flex flex-col min-h-screen">
        
        <!-- Top Header -->
        <header class="h-16 bg-card/80 backdrop-blur border-b border-slate-800 flex items-center justify-between px-6 sticky top-0 z-10">
            <h1 class="text-xl font-bold">Dashboard</h1>
            <div class="flex items-center gap-3 bg-slate-800 px-4 py-1.5 rounded-full border border-slate-700">
                <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-xs"><i class="fas fa-user"></i></div>
                <span class="text-sm font-medium">Admin</span>
            </div>
        </header>

        <div class="p-6 flex-1 max-w-7xl mx-auto w-full">
            
            <!-- Statistics Grid -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-card p-5 rounded-2xl border border-slate-700 shadow-sm">
                    <div class="text-slate-400 text-sm font-medium mb-1">Total Sekolah</div>
                    <div class="text-3xl font-bold text-white"><?= $stats['total'] ?></div>
                </div>
                <div class="bg-card p-5 rounded-2xl border border-slate-700 border-l-4 border-l-blue-500 shadow-sm">
                    <div class="text-slate-400 text-sm font-medium mb-1">Tingkat SD</div>
                    <div class="text-2xl font-bold text-white"><?= $stats['sd'] ?></div>
                </div>
                <div class="bg-card p-5 rounded-2xl border border-slate-700 border-l-4 border-l-green-500 shadow-sm">
                    <div class="text-slate-400 text-sm font-medium mb-1">Tingkat SMP</div>
                    <div class="text-2xl font-bold text-white"><?= $stats['smp'] ?></div>
                </div>
                <div class="bg-card p-5 rounded-2xl border border-slate-700 border-l-4 border-l-yellow-500 shadow-sm">
                    <div class="text-slate-400 text-sm font-medium mb-1">Tingkat SMA</div>
                    <div class="text-2xl font-bold text-white"><?= $stats['sma'] ?></div>
                </div>
                <div class="bg-card p-5 rounded-2xl border border-slate-700 border-l-4 border-l-purple-500 shadow-sm">
                    <div class="text-slate-400 text-sm font-medium mb-1">Tingkat SMK</div>
                    <div class="text-2xl font-bold text-white"><?= $stats['smk'] ?></div>
                </div>
            </div>

            <!-- Data Table Section -->
            <div class="bg-card rounded-2xl border border-slate-700 shadow-lg overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h2 class="text-lg font-bold">Kelola Data Sekolah</h2>
                    <a href="tambah.php" class="px-4 py-2 bg-primary hover:bg-indigo-500 text-white text-sm font-medium rounded-lg shadow-lg shadow-primary/30 transition-all flex items-center gap-2">
                        <i class="fas fa-plus"></i> Tambah Data
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-800/50 text-slate-400">
                            <tr>
                                <th class="px-6 py-4 font-medium">No</th>
                                <th class="px-6 py-4 font-medium">Nama Sekolah</th>
                                <th class="px-6 py-4 font-medium">Jenjang</th>
                                <th class="px-6 py-4 font-medium">Kontak</th>
                                <th class="px-6 py-4 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <?php if(count($sekolahList) > 0): ?>
                                <?php $no=1; foreach($sekolahList as $row): ?>
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 text-slate-500"><?= $no++ ?></td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-white"><?= htmlspecialchars($row['nama_sekolah']) ?></div>
                                        <div class="text-xs text-slate-500 mt-1 truncate max-w-xs"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($row['alamat']) ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-800 border border-slate-600">
                                            <?= htmlspecialchars($row['jenjang']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-slate-300"><?= htmlspecialchars($row['no_telp']) ?></div>
                                        <div class="text-xs text-slate-500"><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="w-8 h-8 rounded bg-slate-800 border border-slate-600 text-slate-300 hover:text-primary hover:border-primary flex items-center justify-center transition-colors" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="w-8 h-8 rounded bg-slate-800 border border-slate-600 text-slate-300 hover:text-red-500 hover:border-red-500 flex items-center justify-center transition-colors" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data sekolah. Silahkan tambah data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>