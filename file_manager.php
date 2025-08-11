<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $description = $_POST['description'] ?? '';
    
    $filename = basename($file['name']);
    $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $filesize = $file['size'];
    $new_filename = time() . '_' . $filename;
    $filepath = UPLOAD_DIR . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $stmt = $pdo->prepare("INSERT INTO files (user_id, filename, filepath, filesize, filetype, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $filename, $new_filename, $filesize, $filetype, $description]);
        
        $file_id = $pdo->lastInsertId();
        logFileAction($file_id, $_SESSION['user_id'], 'upload', "File $filename diupload");
        
        $_SESSION['success'] = "File berhasil diupload!";
        header("Location: file_manager.php");
        exit();
    } else {
        $error = "Gagal mengupload file.";
    }
}

// Handle file delete
if (isset($_GET['delete'])) {
    $file_id = $_GET['delete'];
    
    // Get file info before deleting
    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
    $stmt->execute([$file_id]);
    $file = $stmt->fetch();
    
    if ($file && ($file['user_id'] == $_SESSION['user_id'] || isAdmin())) {
        $filepath = UPLOAD_DIR . $file['filepath'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        logFileAction($file_id, $_SESSION['user_id'], 'delete', "File {$file['filename']} dihapus");
        
        $stmt = $pdo->prepare("DELETE FROM files WHERE id = ?");
        $stmt->execute([$file_id]);
        
        $_SESSION['success'] = "File berhasil dihapus!";
        header("Location: file_manager.php");
        exit();
    } else {
        $error = "Anda tidak memiliki izin untuk menghapus file ini.";
    }
}

// Get all files
$stmt = $pdo->prepare("SELECT f.*, u.username FROM files f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC");
$stmt->execute();
$files = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>File Manager</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-upload me-2"></i>Upload File
            </button>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="row">
            <?php foreach ($files as $file): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <i class="fas <?= getFileIcon($file['filename']) ?> fa-2x text-primary mb-3"></i>
                                <h5 class="card-title"><?= htmlspecialchars($file['filename']) ?></h5>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-user me-1"></i> <?= $file['username'] ?><br>
                                    <i class="fas fa-calendar me-1"></i> <?= date('d M Y H:i', strtotime($file['created_at'])) ?><br>
                                    <i class="fas fa-database me-1"></i> <?= formatFileSize($file['filesize']) ?>
                                </p>
                                <?php if ($file['description']): ?>
                                    <p class="card-text"><?= htmlspecialchars($file['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="fileActions" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="fileActions">
                                    <li><a class="dropdown-item" href="uploads/<?= $file['filepath'] ?>" download><i class="fas fa-download me-2"></i>Download</a></li>
                                    <?php if ($file['user_id'] == $_SESSION['user_id'] || isAdmin()): ?>
                                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editModal<?= $file['id'] ?>"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                        <li><a class="dropdown-item text-danger" href="file_manager.php?delete=<?= $file['id'] ?>" onclick="return confirm('Yakin ingin menghapus file ini?')"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="file_history.php?file_id=<?= $file['id'] ?>"><i class="fas fa-history me-2"></i>Riwayat</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?= $file['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="update_file.php">
                            <div class="modal-body">
                                <input type="hidden" name="file_id" value="<?= $file['id'] ?>">
                                <div class="mb-3">
                                    <label for="filename<?= $file['id'] ?>" class="form-label">Nama File</label>
                                    <input type="text" class="form-control" id="filename<?= $file['id'] ?>" name="filename" value="<?= htmlspecialchars($file['filename']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="description<?= $file['id'] ?>" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="description<?= $file['id'] ?>" name="description" rows="3"><?= htmlspecialchars($file['description']) ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($files)): ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada file yang diupload.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload File Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="file" class="form-label">Pilih File</label>
                            <input class="form-control" type="file" id="file" name="file" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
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