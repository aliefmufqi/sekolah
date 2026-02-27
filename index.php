<?php
require 'koneksi.php';

// Pagination config
$limit = 6; // Jumlah kartu per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter & Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$jenjang = isset($_GET['jenjang']) ? $_GET['jenjang'] : '';

$queryStr = "SELECT * FROM sekolah WHERE 1=1";
$params = [];

if ($search) {
    $queryStr .= " AND nama_sekolah LIKE :search";
    $params[':search'] = "%$search%";
}
if ($jenjang) {
    $queryStr .= " AND jenjang = :jenjang";
    $params[':jenjang'] = $jenjang;
}

// Menghitung total data
$stmtTotal = $pdo->prepare($queryStr);
$stmtTotal->execute($params);
$totalData = $stmtTotal->rowCount();
$totalPages = ceil($totalData / $limit);

// Mengambil data dengan limit
$queryStr .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($queryStr);

// Bind params secara spesifik untuk limit & offset karena PDO kadang error jika dikirim sbg string
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$sekolahList = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Sekolah Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: '#0f172a',
                        card: '#1e293b',
                        primary: '#6366f1',
                        secondary: '#a855f7'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-slate-200 font-sans antialiased selection:bg-primary selection:text-white flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-card/80 backdrop-blur-md border-b border-slate-700/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-primary/20">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">web alief</span>
                </div>
                <div>
                    <?php if(isset($_SESSION['admin'])): ?>
                        <a href="dashboard.php" class="text-sm font-medium hover:text-primary transition-colors duration-300">Dashboard</a>
                    <?php else: ?>
                        <a href="login.php" class="px-5 py-2.5 rounded-lg text-sm font-medium bg-slate-800 border border-slate-700 hover:bg-slate-700 hover:border-slate-600 transition-all duration-300">Login Admin</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto text-center">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary/20 via-dark to-dark"></div>
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">Temukan Sekolah Terbaik <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Untuk Masa Depanmu</span></h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg mb-10">Jelajahi database direktori sekolah kami. Filter berdasarkan jenjang dan temukan informasi kontak lengkap dengan mudah.</p>
        
        <!-- Search & Filter Bar -->
        <form method="GET" action="index.php" class="max-w-3xl mx-auto flex flex-col md:flex-row gap-4">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-search text-slate-500"></i>
                </div>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama sekolah..." class="w-full pl-11 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary placeholder-slate-500 transition-all">
            </div>
            <select name="jenjang" class="px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary text-slate-200 transition-all">
                <option value="">Semua Jenjang</option>
                <option value="SD" <?= $jenjang == 'SD' ? 'selected' : '' ?>>SD</option>
                <option value="SMP" <?= $jenjang == 'SMP' ? 'selected' : '' ?>>SMP</option>
                <option value="SMA" <?= $jenjang == 'SMA' ? 'selected' : '' ?>>SMA</option>
                <option value="SMK" <?= $jenjang == 'SMK' ? 'selected' : '' ?>>SMK</option>
            </select>
            <button type="submit" class="px-8 py-3 bg-primary hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-primary/30 transition-all duration-300 hover:-translate-y-0.5">Cari</button>
        </form>
    </div>

    <!-- Main Content: Grid Cards -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pb-20">
        
        <?php if(count($sekolahList) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($sekolahList as $sekolah): ?>
                    <div class="group bg-card border border-slate-700/50 rounded-2xl p-6 hover:shadow-2xl hover:shadow-primary/10 hover:border-primary/50 transition-all duration-300 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4">
                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-slate-800 border border-slate-600 text-slate-300 group-hover:bg-primary/10 group-hover:text-primary group-hover:border-primary/30 transition-colors">
                                <?= htmlspecialchars($sekolah['jenjang']) ?>
                            </span>
                        </div>
                        
                        <div class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-primary/20 transition-all duration-300">
                            <i class="fas fa-school text-xl text-slate-400 group-hover:text-primary"></i>
                        </div>
                        
                        <h3 class="text-xl font-bold mb-2 group-hover:text-white transition-colors"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></h3>
                        <p class="text-slate-400 text-sm mb-6 flex items-start gap-2 h-10 line-clamp-2">
                            <i class="fas fa-map-marker-alt mt-1 text-slate-500"></i>
                            <?= htmlspecialchars($sekolah['alamat']) ?>
                        </p>
                        
                        <div class="space-y-3 pt-4 border-t border-slate-700/50">
                            <div class="flex items-center text-sm text-slate-300">
                                <i class="fas fa-phone w-6 text-slate-500"></i>
                                <?= htmlspecialchars($sekolah['no_telp'] ?: '-') ?>
                            </div>
                            <div class="flex items-center text-sm text-slate-300">
                                <i class="fas fa-envelope w-6 text-slate-500"></i>
                                <?= htmlspecialchars($sekolah['email'] ?: '-') ?>
                            </div>
                            <div class="flex items-center text-sm text-slate-300">
                                <i class="fas fa-globe w-6 text-slate-500"></i>
                                <?php if($sekolah['website']): ?>
                                    <a href="http://<?= htmlspecialchars($sekolah['website']) ?>" target="_blank" class="text-primary hover:text-secondary transition-colors"><?= htmlspecialchars($sekolah['website']) ?></a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if($totalPages > 1): ?>
                <div class="mt-12 flex justify-center gap-2">
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&jenjang=<?= urlencode($jenjang) ?>" 
                           class="w-10 h-10 flex items-center justify-center rounded-xl font-medium transition-all duration-300 <?= ($i == $page) ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'bg-card border border-slate-700 hover:bg-slate-700 hover:border-slate-500' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-20 bg-card rounded-2xl border border-slate-700 border-dashed">
                <i class="fas fa-folder-open text-5xl text-slate-600 mb-4"></i>
                <h3 class="text-xl font-medium text-slate-300">Tidak ada data ditemukan</h3>
                <p class="text-slate-500 mt-2">Coba sesuaikan kata kunci atau filter pencarian Anda.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer class="border-t border-slate-800 py-8 text-center text-slate-500 text-sm">
        <p>&copy; <?= date('Y') ?> EduDir. Dibuat dengan <i class="fas fa-heart text-red-500"></i> menggunakan PHP & TailwindCSS.</p>
    </footer>

</body>
</html>