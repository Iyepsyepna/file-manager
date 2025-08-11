<?php
// Pastikan ini di baris pertama file

require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Redirect jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];


?>
<!DOCTYPE html>
<!-- ... (rest of your HTML) ... -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - File Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <h2>Dashboard</h2>
        
        
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">File Anda</h5>
                        <p class="card-text">Total file: </p>
                        <p class="card-text">Total ukuran: </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quick Actions</h5>
                        <a href="file_manager.php" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-folder-open me-2"></i> File Manager
                        </a>
                        <a href="file_history.php" class="btn btn-secondary w-100 mb-2">
                            <i class="fas fa-history me-2"></i> Riwayat File
                        </a>
                        <?php if (isAdmin()): ?>
                            <a href="admin/users.php" class="btn btn-dark w-100">
                                <i class="fas fa-users-cog me-2"></i> Kelola User
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (isAdmin()): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Aktivitas Semua User</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Upload</th>
                                        <th>Edit</th>
                                        <th>Hapus</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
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