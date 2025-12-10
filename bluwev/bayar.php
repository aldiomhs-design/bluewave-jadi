<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Defensive check: ensure DB connection exists
if (!isset($conn) || !($conn instanceof mysqli)) {
    die('Database connection not established. Check database.php');
}

$order_id = (int)($_GET['order_id'] ?? $_SESSION['current_order'] ?? 0);

// Get order details using plain SQL (safe-cast integers)
$order_id = (int)$order_id;
$user_session_id = (int)($_SESSION['user_id'] ?? 0);
$sql = "SELECT t.*, u.username 
         FROM topup t 
        JOIN users u ON t.id_akun = u.id 
        WHERE t.id = $order_id AND t.id_akun = $user_session_id
        LIMIT 1";
$result = $conn->query($sql);
if (!$result) {
    die('Database error: ' . $conn->error);
}
$order = $result->fetch_assoc();

if (!$order) {
    echo "<script>
        alert('Pesanan tidak ditemukan!');
        window.location.href='tokenhok.php';
    </script>";
    exit();
}

// Process payment proof upload
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bukti_bayar'])) {
    $upload_dir = "uploads/bukti_bayar/";
    
    // Create directory if not exists
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate filename
    $file_ext = strtolower(pathinfo($_FILES['bukti_bayar']['name'], PATHINFO_EXTENSION));
    $file_name = $order['order_id'] . '_' . time() . '.' . $file_ext;
    $target_file = $upload_dir . $file_name;
    
    // Validate file
    $check = getimagesize($_FILES['bukti_bayar']['tmp_name']);
    if ($check === false) {
        $message = "File yang diupload bukan gambar!";
        $message_type = 'error';
    } elseif ($_FILES['bukti_bayar']['size'] > 5000000) {
        $message = "Ukuran file terlalu besar! Maksimal 5MB";
        $message_type = 'error';
    } elseif (!in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        $message = "Hanya format JPG, JPEG, PNG & GIF yang diizinkan!";
        $message_type = 'error';
    } elseif (move_uploaded_file($_FILES['bukti_bayar']['tmp_name'], $target_file)) {
        // Update database
        $update_stmt = $conn->prepare("UPDATE topup SET bukti_bayar = ?, status = 'pending' WHERE id = ?");
        $update_stmt->bind_param("si", $target_file, $order_id);
        
        if ($update_stmt->execute()) {
            $message = "✅ Bukti pembayaran berhasil diupload! Admin akan memverifikasi dalam 1x24 jam.";
            $message_type = 'success';
            $order['bukti_bayar'] = $target_file;
            $order['status'] = 'pending';
        } else {
            $message = "❌ Gagal menyimpan bukti pembayaran!";
            $message_type = 'error';
        }
        $update_stmt->close();
    } else {
        $message = "❌ Terjadi kesalahan saat upload file!";
        $message_type = 'error';
    }
}

// Calculate remaining time
$expired_time = new DateTime($order['expired_time']);
$current_time = new DateTime();
$time_diff = $current_time->diff($expired_time);
$minutes_remaining = ($time_diff->h * 60) + $time_diff->i;
$seconds_remaining = $time_diff->s;

// Auto expire if time is up
if ($minutes_remaining <= 0 && $order['status'] == 'waiting') {
    $update_stmt = $conn->prepare("UPDATE topup SET status = 'expired' WHERE id = ?");
    $update_stmt->bind_param("i", $order_id);
    $update_stmt->execute();
    $update_stmt->close();
    $order['status'] = 'expired';
}

// Get status color
$status_colors = [
    'waiting' => '#f39c12',
    'pending' => '#3498db',
    'processing' => '#9b59b6',
    'success' => '#27ae60',
    'failed' => '#e74c3c',
    'expired' => '#95a5a6'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - BlueWave Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/bayar.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-water"></i>
            BlueWave Store
        </div>
        
        <div class="user-menu">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?>">
                <i class="fas fa-<?= $message_type == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="page-title">
            <h1><i class="fas fa-credit-card"></i> Pembayaran BlueWave</h1>
            <p>Selesaikan pembayaran Anda dengan scan QRIS</p>
            <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #6c757d;">
                Order ID: <strong><?= htmlspecialchars($order['order_id']) ?></strong>
            </p>
        </div>

        <?php if ($order['status'] != 'waiting' && $order['status'] != 'pending'): ?>
            <div class="completed-section">
                <div class="completed-icon">
                    <i class="fas fa-<?= $order['status'] == 'success' ? 'check-circle' : 'times-circle' ?>"></i>
                </div>
                <h2 style="color: #065f46; margin-bottom: 1rem;">
                    <?= $order['status'] == 'success' ? 'Pembayaran Berhasil!' : 
                       ($order['status'] == 'failed' ? 'Pembayaran Gagal' : 'Pembayaran Expired') ?>
                </h2>
                <p style="color: #047857; margin-bottom: 1.5rem;">
                    <?= $order['status'] == 'success' ? 
                        'Pesanan Anda telah dikonfirmasi dan sedang diproses.' : 
                        'Silakan buat pesanan baru atau hubungi admin.' ?>
                </p>
                <div class="action-buttons">
                    <a href="rp.php" class="btn btn-primary">
                        <i class="fas fa-history"></i> Lihat Riwayat
                    </a>
                    <a href="tokenhok.php" class="btn btn-success">
                        <i class="fas fa-shopping-cart"></i> Pesan Lagi
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="payment-container">
            <!-- QRIS Payment -->
            <div class="card">
                <h2 class="card-title"><i class="fas fa-qrcode"></i> QRIS Payment</h2>
                
                <div class="amount-display">
                    <div style="font-size: 1rem; color: #6c757d;">Total Pembayaran</div>
                    <div class="amount">Rp <?= number_format($order['harga'], 0, ',', '.') ?></div>
                    <div style="font-size: 0.9rem; color: #6c757d;">Transfer sesuai nominal</div>
                </div>

                <?php if ($order['status'] == 'waiting'): ?>
                    <?php $total_seconds = ($minutes_remaining * 60) + $seconds_remaining; ?>
                    <div class="countdown-timer">
                        <h3><i class="fas fa-clock"></i> Selesaikan dalam:</h3>
                        <div class="timer" id="countdown-timer" data-time="<?= $total_seconds ?>">
                            <?= sprintf('%02d:%02d', $minutes_remaining, $seconds_remaining) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="qris-container">
                    <div class="qris-code">
                        <div class="qris-code-inner">
                            QRIS<br>Rp <?= number_format($order['harga'], 0, ',', '.') ?>
                        </div>
                    </div>
                    
                    <div class="instructions">
                        <h4><i class="fas fa-list-ol"></i> Cara Pembayaran:</h4>
                        <ol>
                            <li>Buka aplikasi e-wallet atau mobile banking</li>
                            <li>Pilih fitur scan QRIS</li>
                            <li>Arahkan kamera ke kode QR di atas</li>
                            <li>Pastikan nominal: <strong>Rp <?= number_format($order['harga'], 0, ',', '.') ?></strong></li>
                            <li>Konfirmasi pembayaran</li>
                            <li>Simpan bukti transfer</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Payment Confirmation -->
            <div class="card">
                <h2 class="card-title"><i class="fas fa-check-circle"></i> Konfirmasi Pembayaran</h2>
                
                <div class="order-info">
                    <div class="info-item">
                        <span class="info-label">Order ID:</span>
                        <span class="info-value"><?= htmlspecialchars($order['order_id']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Game:</span>
                        <span class="info-value"><?= htmlspecialchars($order['game']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">User ID:</span>
                        <span class="info-value"><?= htmlspecialchars($order['user_id']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Server:</span>
                        <span class="info-value"><?= htmlspecialchars($order['server_id']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Produk:</span>
                        <span class="info-value"><?= htmlspecialchars($order['produk']) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            <span class="status-badge" style="background: <?= $status_colors[$order['status']] ?>; color: white;">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </span>
                    </div>
                </div>

                <?php if (!empty($order['bukti_bayar'])): ?>
                    <div class="upload-section">
                        <h3 style="color: var(--primary); margin-bottom: 1rem;">
                            <i class="fas fa-file-image"></i> Bukti Pembayaran
                        </h3>
                        
                        <?php if (file_exists($order['bukti_bayar'])): ?>
                            <img src="<?= htmlspecialchars($order['bukti_bayar']) ?>" 
                                 alt="Bukti Pembayaran" 
                                 class="preview-image"
                                 style="cursor: pointer;"
                                 onclick="window.open('<?= htmlspecialchars($order['bukti_bayar']) ?>', '_blank')">
                        <?php else: ?>
                            <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: var(--radius);">
                                <i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #f39c12; margin-bottom: 1rem;"></i>
                                <p>File bukti bayar tidak ditemukan</p>
                            </div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 1.5rem; padding: 1rem; background: #e3f2fd; border-radius: var(--radius);">
                            <p style="color: var(--primary); margin: 0;">
                                <i class="fas fa-info-circle"></i> 
                                Status: <strong><?= ucfirst($order['status']) ?></strong> - 
                                <?= $order['status'] == 'pending' ? 'Menunggu verifikasi admin' : 'Telah diverifikasi' ?>
                            </p>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="rp.php" class="btn btn-primary">
                                <i class="fas fa-history"></i> Lihat Riwayat
                            </a>
                        </div>
                    </div>
                <?php elseif ($order['status'] == 'waiting'): ?>
                    <div class="upload-section">
                        <p style="margin-bottom: 1rem; color: var(--dark);">
                            Setelah melakukan pembayaran, upload bukti transfer Anda:
                        </p>
                        
                        <form id="uploadForm" method="POST" enctype="multipart/form-data">
                            <div id="upload-area" class="upload-area">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="upload-text">
                                    Klik atau drag & drop file di sini
                                </div>
                                <div class="upload-hint">
                                    Format: JPG, PNG (Maks. 5MB)
                                </div>
                                <input type="file" id="file-input" name="bukti_bayar" class="file-input" accept="image/*" required>
                            </div>
                            
                            <div id="preview-container" class="preview-container">
                                <img id="preview-image" class="preview-image" src="" alt="Preview">
                                <div id="file-name" style="text-align: center; color: #6c757d; margin-bottom: 1rem;"></div>
                                <button type="button" id="remove-file" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Hapus File
                                </button>
                            </div>
                            
                            <button type="submit" id="submit-btn" class="btn btn-primary" disabled>
                                <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="js/bayar.js"></script>
</body>
</html>