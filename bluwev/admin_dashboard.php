<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];

// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['order_id'])) {
        $order_id = (int)$_POST['order_id'];
        $action = $_POST['action'];
        $admin_notes = $conn->real_escape_string($_POST['admin_notes'] ?? '');
        
        if ($action === 'confirm') {
            $status = 'success';
            $message = "✅ Pesanan #$order_id berhasil dikonfirmasi!";
        } elseif ($action === 'reject') {
            $status = 'failed';
            $message = "❌ Pesanan #$order_id telah ditolak!";
        } elseif ($action === 'processing') {
            $status = 'processing';
            $message = "🔄 Pesanan #$order_id diproses!";
        }
        
        // Update order
        $update_sql = "UPDATE topup SET status = '$status', admin_notes = '$admin_notes', processed_by = $admin_id, processed_at = NOW() WHERE id = $order_id";
        
        if ($conn->query($update_sql)) {
            $success = $message;
        } else {
            $error = "Gagal update status: " . $conn->error;
        }
    }
}

// Get all orders with user info
$sql = "SELECT t.*, u.username 
    FROM topup t 
    LEFT JOIN users u ON t.id_akun = u.id 
    ORDER BY t.created_at DESC";
$result = $conn->query($sql);

// Statistics
$total_orders = $result->num_rows;
$waiting_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE status = 'waiting'")->fetch_assoc()['total'];
$pending_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE status = 'pending'")->fetch_assoc()['total'];
$success_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE status = 'success'")->fetch_assoc()['total'];
$processing_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE status = 'processing'")->fetch_assoc()['total'];
$failed_orders = $conn->query("SELECT COUNT(*) as total FROM topup WHERE status IN ('failed', 'expired')")->fetch_assoc()['total'];

// Total revenue
$revenue_result = $conn->query("SELECT SUM(harga) as total FROM topup WHERE status = 'success'");
$total_revenue = $revenue_result->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BlueWave Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/ad.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-water"></i>
            BlueWave Admin
        </div>
        
        <div class="admin-menu">
            <div class="admin-info">
                <i class="fas fa-user-shield"></i>
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
            
            <a href="index.php" style="color: white; text-decoration: none; padding: 8px 15px; background: rgba(255,255,255,0.2); border-radius: 5px;">
                <i class="fas fa-home"></i> User View
            </a>
            
            <a href="logout.php" style="color: white; text-decoration: none; padding: 8px 15px; background: rgba(255,255,255,0.2); border-radius: 5px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="page-title">
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <p>Kelola semua transaksi dan pesanan</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-number"><?= $total_orders ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-number"><?= $pending_orders ?></div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
            
            <div class="stat-card accent">
                <div class="stat-number"><?= $processing_orders ?></div>
                <div class="stat-label">Diproses</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-number"><?= $success_orders ?></div>
                <div class="stat-label">Berhasil</div>
            </div>
            
            <div class="stat-card danger">
                <div class="stat-number"><?= $failed_orders + $waiting_orders ?></div>
                <div class="stat-label">Gagal + Waiting</div>
            </div>
            
            <div class="stat-card" style="border-left: 4px solid #9b59b6;">
                <div class="stat-number">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <div class="filter-group">
                <label class="filter-label">Status:</label>
                <select class="filter-select" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="waiting">Waiting</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="success">Success</option>
                    <option value="failed">Failed</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Game:</label>
                <select class="filter-select" id="gameFilter">
                    <option value="">Semua Game</option>
                    <?php
                    $games = $conn->query("SELECT DISTINCT game FROM topup ORDER BY game");
                    while ($game = $games->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($game['game']) ?>">
                            <?= htmlspecialchars($game['game']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Tanggal:</label>
                <input type="date" class="filter-select" id="dateFilter">
            </div>
        </div>

        <!-- Orders Table -->
        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order ID</th>
                            <th>User</th>
                            <th>Game</th>
                            <th>User ID</th>
                            <th>Server</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr data-status="<?= $row['status'] ?>" 
                                data-game="<?= htmlspecialchars($row['game']) ?>"
                                data-date="<?= date('Y-m-d', strtotime($row['tanggal'])) ?>">
                                <td><?= $counter++ ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['order_id']) ?></strong>
                                    <?php if ($row['admin_notes']): ?>
                                        <br><small style="color: #6c757d; font-size: 0.8rem;">
                                            <i class="fas fa-sticky-note"></i> <?= htmlspecialchars(substr($row['admin_notes'], 0, 30)) ?>...
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($row['username']) ?></div>
                                    <?php if (!empty($row['email'])): ?>
                                        <small style="color: #6c757d; font-size: 0.8rem;">
                                            <?= htmlspecialchars($row['email']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['game']) ?></td>
                                <td><?= htmlspecialchars($row['user_id']) ?></td>
                                <td><?= htmlspecialchars($row['server_id']) ?></td>
                                <td><?= htmlspecialchars($row['produk']) ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if (!empty($row['bukti_bayar']) && file_exists($row['bukti_bayar'])): ?>
                                        <img src="<?= htmlspecialchars($row['bukti_bayar']) ?>" 
                                             alt="Bukti Bayar" 
                                             class="bukti-bayar"
                                             onclick="viewImage('<?= htmlspecialchars($row['bukti_bayar']) ?>')">
                                    <?php else: ?>
                                        <span style="color: #6c757d;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $status_class = 'status-' . $row['status'];
                                    $status_text = ucfirst($row['status']);
                                    ?>
                                    <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($row['status'] == 'pending'): ?>
                                            <button class="action-btn btn-confirm" 
                                                    onclick="showActionModal('confirm', <?= $row['id'] ?>)">
                                                <i class="fas fa-check"></i> Confirm
                                            </button>
                                            <button class="action-btn btn-reject" 
                                                    onclick="showActionModal('reject', <?= $row['id'] ?>)">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        <?php elseif ($row['status'] == 'processing'): ?>
                                            <button class="action-btn btn-confirm" 
                                                    onclick="showActionModal('confirm', <?= $row['id'] ?>)">
                                                <i class="fas fa-check"></i> Complete
                                            </button>
                                        <?php else: ?>
                                            <button class="action-btn btn-view" 
                                                    onclick="viewOrder(<?= $row['id'] ?>)">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 4rem 2rem; color: #6c757d;">
                    <i class="fas fa-database" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                    <h3>Belum ada data pesanan</h3>
                    <p>Tidak ada transaksi yang ditemukan</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close-modal" onclick="closeImageModal()">&times;</span>
        <img id="modalImage" class="modal-image">
    </div>

    <!-- Action Modal -->
    <div id="actionModal" class="action-modal">
        <div class="action-modal-content">
            <div class="action-modal-title" id="actionModalTitle"></div>
            
            <form id="actionForm" method="POST">
                <input type="hidden" name="order_id" id="actionOrderId">
                <input type="hidden" name="action" id="actionType">
                
                <div class="form-group">
                    <label class="form-label">Catatan Admin (opsional):</label>
                    <textarea name="admin_notes" class="form-textarea" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                </div>
                
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeActionModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="action-btn" id="actionSubmitBtn">
                        <i class="fas fa-check"></i> Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
<script src="js/ad.js"></script>
        
</body>
</html>