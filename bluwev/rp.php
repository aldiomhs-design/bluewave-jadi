<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Process edit request
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_transaksi'])) {
    $order_id = (int) $_POST['order_id'];
    $new_user_id = $conn->real_escape_string($_POST['user_id']);
    $new_server_id = $conn->real_escape_string($_POST['server_id']);
    $mark_paid = isset($_POST['mark_paid']) ? 1 : 0;

    // Check if order belongs to user and status is waiting
    $check_sql = "SELECT * FROM topup WHERE id = $order_id AND id_akun = $user_id AND status = 'waiting'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $set_parts = [];
        $set_parts[] = "user_id = '$new_user_id'";
        $set_parts[] = "server_id = '$new_server_id'";
        // Do not change status here. User will be redirected to bayar.php to upload/confirm payment.

        $update_sql = "UPDATE topup SET " . implode(', ', $set_parts) . " WHERE id = $order_id";
        if ($conn->query($update_sql)) {
            // Setelah update berhasil, kembali ke halaman pembayaran untuk pesanan ini
            header("Location: bayar.php?order_id=$order_id");
            exit();
        } else {
            $message = "❌ Gagal memperbarui data!";
            $message_type = 'error';
        }
    }
}

// Expire any waiting orders that have passed their expired_time for this user
$expire_sql = "UPDATE topup SET status = 'expired' WHERE id_akun = $user_id AND status = 'waiting' AND expired_time <= NOW()";
$conn->query($expire_sql);

// Get user's orders
$sql = "SELECT * FROM topup WHERE id_akun = $user_id ORDER BY created_at DESC";
$result = $conn->query($sql);

// Statistics
$total_orders = $result->num_rows;
$waiting_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE id_akun = $user_id AND status = 'waiting'")->fetch_assoc()['total'];
$success_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE id_akun = $user_id AND status = 'success'")->fetch_assoc()['total'];
$failed_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE id_akun = $user_id AND status IN ('failed', 'expired')")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - BlueWave Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/rp.css">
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
                <span><?= htmlspecialchars($username) ?></span>
            </div>

            <div class="nav-links">
                <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
                <a href="tokenhok.php"><i class="fas fa-shopping-cart"></i> Pesan Baru</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-title">
            <h1><i class="fas fa-history"></i> Riwayat Pesanan</h1>
            <p>Lihat dan kelola semua pesanan Anda</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?>">
                <i class="fas fa-<?= $message_type == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $total_orders ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $waiting_orders ?></div>
                <div class="stat-label">Menunggu Bayar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $success_orders ?></div>
                <div class="stat-label">Berhasil</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $failed_orders ?></div>
                <div class="stat-label">Gagal/Expired</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="tokenhok.php" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Buat Pesanan Baru
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>

        <!-- Orders Table -->
        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Order ID</th>
                            <th>Game</th>
                            <th>User ID</th>
                            <th>Server</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $counter++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['order_id']) ?></strong>
                                    <?php if ($row['status'] == 'waiting'): ?>
                                        <br><small style="color: #f39c12; font-size: 0.8rem;">
                                            <i class="fas fa-clock"></i>
                                            <?php
                                            $expired = new DateTime($row['expired_time']);
                                            $now = new DateTime();
                                            $remaining_seconds = $expired->getTimestamp() - $now->getTimestamp();
                                            if ($remaining_seconds > 0) {
                                                echo floor($remaining_seconds / 60) . ' menit';
                                            } else {
                                                echo 'waktu sudah habis';
                                            }
                                            ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['game']) ?></td>
                                <td>
                                    <span class="user-id-display"><?= htmlspecialchars($row['user_id']) ?></span>
                                </td>
                                <td>
                                    <span class="server-display"><?= htmlspecialchars($row['server_id']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($row['produk']) ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                    $status_class = 'status-' . $row['status'];
                                    $status_text = ucfirst($row['status']);
                                    ?>
                                    <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                                <td>
                                    <button class="edit-btn" onclick="openEditModal(
                                                <?= $row['id'] ?>, 
                                                '<?= htmlspecialchars($row['user_id']) ?>', 
                                                '<?= htmlspecialchars($row['server_id']) ?>',
                                                '<?= $row['status'] ?>'
                                            )" <?= $row['status'] !== 'waiting' ? 'disabled' : '' ?>
                                        title="<?= $row['status'] !== 'waiting' ? 'Hanya status waiting yang bisa diedit' : 'Edit data' ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-history"></i>
                    <h3>Belum ada riwayat pesanan</h3>
                    <p>Mulai dengan membuat pesanan pertama Anda!</p>
                    <a href="tokenhok.php" class="btn btn-primary" style="margin-top: 1rem;">
                        <i class="fas fa-shopping-cart"></i> Buat Pesanan
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-title">
                <i class="fas fa-edit"></i> Edit Data Transaksi
            </div>

            <form id="editForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_transaksi" value="1">
                <input type="hidden" id="editOrderId" name="order_id">

                <div class="form-group">
                    <label class="form-label">User ID Game:</label>
                    <input type="text" id="editUserId" name="user_id" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Server ID:</label>
                    <input type="text" id="editServerId" name="server_id" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <input type="checkbox" id="editMarkPaid" name="mark_paid" value="1">
                        &nbsp;Tandai sebagai sudah bayar (kirim ke proses/verifikasi)
                    </label>
                </div>
                <!-- Upload removed: bukti pembayaran is handled on pembayaran page -->

                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="js/rp.js"></script>
</body>

</html>