<?php
session_start();

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BlueWaves STORE</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/index.css">
</head>

<body>

  <nav>
    <div class="nav-container">
      <div class="logo">
        <i class="fas fa-water"></i>
        <span>BlueWaves</span>
      </div>
      
      <ul class="nav-menu">
        <li><a href="#popular">Produk Populer</a></li>
        <li><a href="#games">Games</a></li>
        <li><a href="rp.php">Riwayat Pesanan</a></li>
        <li><a href="logout.php">keluar</a></li>
        <li><a href="login.php">masuk</a></li>
      </ul>

      <div class="nav-search">
        <input type="text" placeholder="Cari produk atau game...">
        <button><i class="fas fa-search"></i></button>
      </div>
    </div>
  </nav>

  <div class="slider">
    <div class="slides">

      <div class="slide">
        <img src="img/bener3.png" alt="BlueWaves Store Banner 1">
        <div class="slide-content">
        </div>
      </div>

      <div class="slide">
        <img src="img/bener1.png" alt="BlueWaves Store Banner 2">
        <div class="slide-content">
        </div>
      </div>

      <div class="slide">
        <img src="img/bener2.png" alt="BlueWaves Store Banner 3">
        <div class="slide-content">
        </div>
      </div>
    </div>

    <button class="slider-nav slider-prev">&#10094;</button>
    <button class="slider-nav slider-next">&#10095;</button>

    <div class="slider-dots">
      <div class="dot active" data-slide="0"></div>
      <div class="dot" data-slide="1"></div>
      <div class="dot" data-slide="2"></div>
    </div>
  </div>

  <div class="container">

    <section id="popular" class="section">
      <div class="section-header">
        <h2><i class="fas fa-fire"></i> Produk Populer</h2>
      </div>
      
      <div class="product-grid">
        <div class="product-card">
          <div class="card-image">
            <a href="game/dmml.php">
              <img src="img/ml.jpg" alt="Mobile Legends">
            </a>
            <div class="card-badge">Hot</div>
            <div class="card-label">Mobile Legends</div>
          </div>
        </div>
        
        <div class="product-card">
          <div class="card-image">
            <a href="game/ucpubg.php">
              <img src="img/pubg.webp" alt="PUBG">
            </a>
            <div class="card-badge">Trending</div>
            <div class="card-label">PUBG Mobile</div>
          </div>
        </div>
        
        <div class="product-card">
          <div class="card-image">
            <a href="game/dmff.php">
              <img src="img/ff.webp" alt="FREE FIRE">
            </a>
            <div class="card-badge">Hot</div>
            <div class="card-label">Free Fire</div>
          </div>
        </div>
        
        <div class="product-card">
          <div class="card-image">
            <a href="game/goldbs.php">
              <img src="img/bs.webp" alt="BLOOD STRIKE">
            </a>
              <div class="card-badge">Hot</div> 
              <div class="card-label">Blood Strike</div>
          </div>
        </div>
        
        <div class="product-card">
          <div class="card-image">
            <a href="game/tokenhok.php">
              <img src="img/hok.webp" alt="HONOR OF KINGS">
            </a>
            <div class="card-badge">New</div>
            <div class="card-label">Honor Of Kings</div>
          </div>
        </div>
      </div>
    </section>

    <section id="games" class="section">
      <div class="section-header">
        <h2><i class="fas fa-gamepad"></i> Games</h2>
      </div>
      
      <div class="game-grid">
        <div class="game-card">
          <div class="card-image">
            <a href="game/dmmc.php">
              <img src="img/mcgg.webp" alt="MAGIC CHESS: GO GO">
            </a>
            <div class="card-label">Magic Chess: Go Go</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/dmml.php">
              <img src="img/ml.jpg" alt="MOBILE LEGENDS">
            </a>
            <div class="card-label">Mobile Legends</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/goldbs.php">
              <img src="img/bs.webp" alt="BLOOD STRIKE">
            </a>
              <div class="card-label">Blood Strike</div>
            </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/efcoin.php">
              <img src="img/ef.webp" alt="EFOOTBALL">
            </a>
            <div class="card-label">eFootball™</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/starss.php">
              <img src="img/ss.webp" alt="SUPER SUS">
            </a>
            <div class="card-label">Super Sus</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/tokenhok.php">
              <img src="img/hok.webp" alt="HONOR OF KINGS">
            </a>
            <div class="card-label">Honor Of Kings</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/dmff.php">
              <img src="img/ff.webp" alt="FREE FIRE">
            </a>
            <div class="card-label">Free Fire</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/ucpubg.php">
              <img src="img/pubg.webp" alt="PUBG">
            </a>
            <div class="card-label">PUBG Mobile</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/dcdf.php">
              <img src="img/df.webp" alt="DELTA FORCE">
            </a>
            <div class="card-label">Garena Delta Force</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/hsr.php">
              <img src="img/hsr.webp" alt="HONKAI: STAR RAIL">
            </a>
            <div class="card-label">Honkai: Star Rail</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/gi.php">
              <img src="img/gi.webp" alt="GENSHIN IMPACT">
            </a>
              <div class="card-label">Genshin Impact</div>
          </div>
        </div>

        <div class="game-card">
          <div class="card-image">
            <a href="game/coc.php">
              <img src="img/coc.webp" alt="CLASH OF CLANS">
            </a>
            <div class="card-label">Clash OF Clans</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/saus.php">
              <img src="img/sm.webp" alt="SAUSAGE MAN">
            </a>
            <div class="card-label">Sausage Man</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/opbr.php">
              <img src="img/opbr.webp" alt="ONE PIECE BOUNTY RUSH">
            </a>
            <div class="card-label">ONE PIECE Bounty Rush</div>
          </div>
        </div>
        
        <div class="game-card">
          <div class="card-image">
            <a href="game/codm.php">
              <img src="img/cod.webp" alt="CALL OF DUTY">
            </a>
            <div class="card-label">Call Of Duty: Mobile</div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>BlueWaves STORE</h3>
        <p>Tempat terbaik untuk top-up game favorit Anda dengan harga terbaik dan proses cepat!</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      
      <div class="footer-section">
        <h3>Layanan</h3>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-right"></i> Top Up Game</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Voucher Game</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Item Game</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Layanan Lainnya</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h3>Bantuan</h3>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-right"></i> Cara Order</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Kontak Kami</a></li>
          <li><a href="#"><i class="fas fa-chevron-right"></i> Kebijakan Privasi</a></li>
        </ul>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 BlueWaves STORE. All rights reserved. Hubungi kami untuk top-up! 📞</p>
    </div>
  </footer>
  <script src="js/index.js"></script>
</body>

</html>