<?php
// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mulai session di paling atas SEBELUM output apapun
session_start();

require_once __DIR__.'/includes/db.php';

// Debug: Cek koneksi database
if (!isset($pdo)) {
    die('Database connection not established!');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Debug: Tampilkan informasi password untuk testing
            // HAPUS INI SETELAH DEBUG
            echo "<pre>Debug Info:\n";
            echo "Password Input: $password\n";
            echo "Password Hash: ".$user['password']."\n";
            echo "Verify Result: ".(password_verify($password, $user['password']) ? 'TRUE' : 'FALSE')."\n";
            echo "</pre>";
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // Redirect ke dashboard
                header('Location: dashboard.php');
                exit();
            }
        }
        
        // Jika sampai sini berarti login gagal
        $error = "Username atau password salah!";
        
    } catch (PDOException $e) {
        $error = "Terjadi kesalahan sistem. Silakan coba lagi nanti.";
        // Log error untuk debugging
        error_log("Login error: ".$e->getMessage());
    }
}
?>
<!DOCTYPE html>
<!-- ... (rest of your HTML remains the same) ... -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - File Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">File Manager</h3>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main JS -->
<script src="assets/js/main.js"></script>

<!-- File Manager Page Specific JS -->
<script src="assets/js/file-manager.js"></script>

<!-- Admin Page Specific JS -->
<script src="assets/js/admin.js"></script>
</body>
</html>