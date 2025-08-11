<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

$file_id = $_GET['file_id'] ?? null;

if ($file_id) {
    $stmt = $pdo->prepare("SELECT fa.*, u.username 
        FROM file_actions fa 
        JOIN users u ON fa.user_id = u.id 
        WHERE fa.file_id = ? 
        ORDER BY fa.action_time DESC");
    $stmt->execute([$file_id]);
    $actions = $stmt->fetchAll();
    
    // Get file info
    $stmt = $pdo->prepare("SELECT f.*, u.username 
        FROM files f 
        JOIN users u ON f.user_id = u.id 
        WHERE f.id = ?");
    $stmt->execute([$file_id]);
    $file = $stmt->fetch();
} else {
    // Get all actions
    $stmt = $pdo->prepare("SELECT fa.*, u.username, f.filename 
        FROM file_actions fa 
        JOIN users u ON fa.user_id = u.id 
        LEFT JOIN files f ON fa.file_id = f.id 
        ORDER BY fa.action_time DESC");
    $stmt->execute();
    $actions = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat File - File Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <?php if (isset($file)): ?>
            <h2>Riwayat File: <?= htmlspecialchars($file['filename']) ?></h2>
            <p class="text-muted">Diupload oleh <?= $file['username'] ?> pada <?= date('d M Y H:i', strtotime($file['created_at'])) ?></p>
        <?php else: ?>
            <h2>Riwayat Semua File</h2>
        <?php endif; ?>
        
        <div class="table-responsive mt-4">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <?php if (!isset($file)): ?>
                            <th>File</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actions as $action): ?>
                    <tr>
                        <td><?= date('d M Y H:i', strtotime($action['action_time'])) ?></td>
                        <td><?= $action['username'] ?></td>
                        <td>
                            <?php 
                            $badge_class = [
                                'upload' => 'bg-success',
                                'edit' => 'bg-warning',
                                'delete' => 'bg-danger'
                            ][$action['action_type'] ?? 'bg-secondary';
                            ?>
                            <span class="badge <?= $badge_class ?>"><?= ucfirst($action['action_type']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($action['action_details']) ?></td>
                        <?php if (!isset($file)): ?>
                            <td>
                                <?php if ($action['file_id']): ?>
                                    <a href="file_history.php?file_id=<?= $action['file_id'] ?>"><?= htmlspecialchars($action['filename']) ?></a>
                                <?php else: ?>
                                    File dihapus
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($actions)): ?>
                        <tr>
                            <td colspan="<?= isset($file) ? 4 : 5 ?>" class="text-center">Tidak ada riwayat</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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