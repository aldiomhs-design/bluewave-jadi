<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$idAkun = $_SESSION['user_id'];

if (isset($_POST['pesan'])) {
    $game = 'Call of Duty Mobile';
    $userId = $_POST['activisionId'] ?? '';
    $serverId = $_POST['serverId'] ?? '';
    $namaProduk = $_POST['selectedProductName'] ?? '';
    $hargaProduk = (int)($_POST['selectedProductPrice'] ?? 0);
    $metode = $_POST['selectedPayment'] ?? '';

    $order_id = 'BW' . date('YmdHis') . rand(100, 999);

    $expired_time = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    $buktiPembayaran = null;
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/bukti_pembayaran/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileExt = pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('bukti_') . '.' . $fileExt;
        $uploadPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $uploadPath)) {
            $buktiPembayaran = 'uploads/bukti_pembayaran/' . $fileName;
        }
    }

    $userIdEsc = $conn->real_escape_string($userId);
    $serverIdEsc = $conn->real_escape_string($serverId);
    $produkEsc = $conn->real_escape_string($namaProduk);
    $metodeEsc = $conn->real_escape_string($metode);

    if ($buktiPembayaran) {
        $buktiEsc = $conn->real_escape_string($buktiPembayaran);
        $query = "INSERT INTO topup (order_id, game, user_id, id_akun, server_id, produk, harga, pembayaran, bukti_bayar, status, expired_time, tanggal) 
                            VALUES ('$order_id','Call of Duty Mobile','$userIdEsc','$idAkun','$serverIdEsc','$produkEsc',$hargaProduk,'$metodeEsc','$buktiEsc','waiting','$expired_time', NOW())";
    } else {
        $query = "INSERT INTO topup (order_id, game, user_id, id_akun, server_id, produk, harga, pembayaran, status, expired_time, tanggal) 
                            VALUES ('$order_id','Call of Duty Mobile','$userIdEsc','$idAkun','$serverIdEsc','$produkEsc',$hargaProduk,'$metodeEsc','waiting','$expired_time', NOW())";
    }

    if ($conn->query($query)) {
        $newId = $conn->insert_id;
        header("Location: ../bayar.php?order_id=$newId");
        exit();
    } else {
        $error = 'Gagal membuat pesanan: ' . $conn->error;
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>BlueWaves STORE — Call of Duty Mobile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/game.css">
</head>

<body>

    <header>
        <div class="logo">
            <div class="logo-mark">BW</div>
            <div>
                <h1 style="color:white; margin:0; font-size:1.125rem;">BlueWaves</h1>
                <div style="color:rgba(255,255,255,0.85); font-size:0.85rem;">Top-up Call of Duty Mobile</div>
            </div>
        </div>
        <div style="margin-left:auto; display:flex; gap:0.75rem; align-items:center;">
            <a href="index.php" style="color:white; text-decoration:none; font-weight:600;">← Kembali Ke Beranda</a>
        </div>
    </header>

    <main>
        <form action="" method="post" id="orderForm" enctype="multipart/form-data">
            <input type="hidden" name="selectedProductName" id="selectedProductName">
            <input type="hidden" name="selectedProductPrice" id="selectedProductPrice">
            <input type="hidden" name="selectedPayment" id="selectedPayment">
            <input type="hidden" name="pesan" id="pesanInput" value="0">

            <div class="card">
                <h3>Panduan & Cara Top-up Call of Duty Mobile</h3>
                <div style="display:flex; gap:1rem; align-items:center; margin-top:1rem;">
                    <div style="flex:0 0 180px;">
                        <img src="../img/cod.webp" alt="Panduan Top-up Call of Duty Mobile" style="width:100%; border-radius:8px; border:1px solid #e2e8f0;" onerror="this.style.display='none'">
                    </div>
                    <div style="flex:1;">
                        <h4 style="margin:0 0 8px 0;">Cara Melakukan Top-up</h4>
                        <ol style="margin:0 0 0 18px; color:var(--gray);">
                            <li>Buka Call of Duty Mobile dan pastikan Anda memiliki Activision ID atau User ID.</li>
                            <li>Pilih paket CP (COD Points) yang ingin Anda beli di sini.</li>
                            <li>Masukkan Activision ID (format biasanya username#tag) atau User ID pada kolom di bawah.</li>
                            <li>Pilih platform Anda (Android / iOS) agar penempatan CP tepat.</li>
                            <li>Pilih metode pembayaran lalu klik <strong>BELI SEKARANG</strong>.</li>
                            <li>CP akan masuk dalam 1-15 menit setelah pembayaran dan konfirmasi.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Masukkan Activision ID / User ID Call of Duty Mobile</h3>
                <p style="color:var(--gray); margin-bottom:1rem;">Contoh Activision ID: <code>playername#12345</code> atau masukkan User ID dari dalam game.</p>
                <div style="display:flex; gap:1rem; margin-top:1rem;">
                    <div style="flex:1;">
                        <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Activision ID / User ID</label>
                        <input id="activisionId" name="activisionId" class="input-field" placeholder="Contoh: playername#12345 atau 123456789" style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid #e2e8f0;">
                    </div>
                    <div style="flex:1;">
                        <label style="display:block; font-weight:600; margin-bottom:0.5rem;">Platform</label>
                        <select id="serverId" name="serverId" class="input-field" style="width:100%; padding:0.75rem; border-radius:8px; border:1px solid #e2e8f0;">
                            <option value="">Pilih Platform</option>
                            <option value="Android">Android</option>
                            <option value="iOS">iOS</option>
                            <option value="Cross-Platform">Cross-Platform</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Pilih Nominal</h2>
                <div class="product-list" id="products"></div>
            </div>

            <div class="card">
                <h2>Pilih Pembayaran</h2>
                <div class="payment-item" onclick="selectPayment('QRIS', this)">
                    <div class="payment-name">QRIS</div>
                    <div class="payment-desc" style="margin-left:auto;color:var(--gray);">All Payment</div>
                </div>
                <div class="payment-item" onclick="toggleWalletList()">
                    <div class="payment-name">E-Wallet</div>
                    <div class="payment-desc" style="margin-left:auto;color:var(--gray);">Pilih</div>
                </div>

                <div id="walletList" style="display:none; margin-top:0.5rem;">
                    <div class="payment-item" onclick="selectPayment('Gopay', this)"><div class="payment-name">Gopay</div></div>
                    <div class="payment-item" onclick="selectPayment('DANA', this)"><div class="payment-name">DANA</div></div>
                    <div class="payment-item" onclick="selectPayment('ShopeePay', this)"><div class="payment-name">ShopeePay</div></div>
                    <div class="payment-item" onclick="selectPayment('OVO', this)"><div class="payment-name">OVO</div></div>
                </div>
            </div>

            <input type="file" name="bukti_pembayaran" id="buktiPembayaran" class="file-input" accept="image/*" style="display:none;">

            <div style="height:120px"></div>

            <div class="bottom-bar">
                <div class="total-section">
                    <div class="total-label">Total</div>
                    <div id="totalRp" class="total-amount">Rp 0</div>
                </div>
                <button type="button" id="buyNow" class="btn">BELI SEKARANG <span style="font-size: 1.2rem; margin-left:8px;">▶</span></button>
            </div>
        </form>
    </main>

    <script src="../js/codm.js"></script>

</body>
</html>