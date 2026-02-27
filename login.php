<?php
require 'koneksi.php';

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - EduDir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { dark: '#0f172a', card: '#1e293b', primary: '#6366f1' } } }
        }
    </script>
</head>
<body class="bg-dark text-slate-200 font-sans min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="index.php" class="inline-flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-primary/20">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">EduDir.</span>
            </a>
            <p class="text-slate-400 mt-2">Masuk ke Panel Admin</p>
        </div>

        <div class="bg-card p-8 rounded-2xl border border-slate-700/50 shadow-2xl relative overflow-hidden">
            <!-- Decorative bg -->
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>

            <?php if ($error): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/50 text-red-400 text-sm flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500"><i class="fas fa-user"></i></div>
                            <input type="text" name="username" required class="w-full pl-11 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary placeholder-slate-500 transition-all text-white" placeholder="admin">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-400 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500"><i class="fas fa-lock"></i></div>
                            <input type="password" name="password" required class="w-full pl-11 pr-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary placeholder-slate-500 transition-all text-white" placeholder="admin123">
                        </div>
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 bg-primary hover:bg-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-primary/30 transition-all duration-300 hover:-translate-y-0.5">
                            Masuk ke Dashboard <i class="fas fa-arrow-right ml-2 text-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="mt-6 text-center text-xs text-slate-500 border-t border-slate-700 pt-6">
                Default Login: <br> <span class="text-slate-300 font-mono mt-1 inline-block bg-slate-800 px-2 py-1 rounded">admin / admin123</span>
            </div>
        </div>
    </div>

</body>
</html>