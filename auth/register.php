<?php
require "../config/database.php";
require "../config/helpers.php";

if (isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$err = "";
$success = "";

if (isset($_POST["register"])) {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $u = mysqli_real_escape_string($conn, $_POST["username"]);
    $p = md5($_POST["password"]);
    
    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$u'");
    if (mysqli_num_rows($cek) > 0) {
        $err = "Username sudah digunakan. Silakan pilih username lain.";
    } else {
        // Insert into users
        mysqli_query($conn, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$u', '$p', 'pasien')");
        $success = "Akun berhasil dibuat! Silakan login.";
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Pasien - ApotekCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <style>
      .login-page {
        min-height: 100vh;
        display: grid;
        place-items: center;
        padding: 24px;
      }
      .login-box {
        width: min(980px, 100%);
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        background: #fff;
        border-radius: 34px;
        box-shadow: var(--shadow);
        overflow: hidden;
      }
      .login-art {
        padding: 46px;
        background: linear-gradient(135deg, #04a58f, #2bd4a6 55%, #6c5ce7);
        color: #fff;
        position: relative;
      }
      .login-art h1 {
        font-size: 44px;
        line-height: 1.05;
        margin: 0 0 14px;
      }
      .login-art p {
        opacity: 0.92;
      }
      .bubble {
        height: 150px;
        width: 150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        position: absolute;
        right: 42px;
        bottom: 35px;
      }
      .login-form {
        padding: 46px;
      }
      .login-form h2 {
        font-size: 30px;
        margin: 0 0 8px;
      }
      @media (max-width: 760px) {
        .login-box {
          grid-template-columns: 1fr;
        }
        .login-art {
          display: none;
        }
      }
    </style>
  </head>
  <body>
    <div class="login-page">
      <div class="login-box">
        <section class="login-art">
          <h1>ApotekCare<br />Modern Pharmacy</h1>
          <p style="font-size: 19px; line-height: 1.6; margin-top: 20px; opacity: 0.95; font-weight: 400;">
            <i>"Melayani dengan Sepenuh Hati, Menyembuhkan dengan Pasti."</i>
          </p>
          <div style="margin-top: 50px; display: flex; justify-content: center; align-items: center; position: relative; height: 320px;">
            <div style="position: absolute; width: 340px; height: 340px; border: 2px solid rgba(255, 255, 255, 0.08); border-radius: 50%;"></div>
            <div style="position: absolute; width: 260px; height: 260px; border: 1px dashed rgba(255, 255, 255, 0.12); border-radius: 50%; animation: spin-slow 40s linear infinite;"></div>
            <div style="position: absolute; width: 180px; height: 180px; background: rgba(255, 255, 255, 0.03); border-radius: 50%; backdrop-filter: blur(8px);"></div>
            <svg width="240" height="240" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="z-index: 1; opacity: 0.15;">
              <path d="M 10 40 L 90 40 Q 50 65 10 40 Z" fill="#fff" />
              <rect x="46" y="45" width="8" height="35" fill="#fff" />
              <path d="M 30 85 L 70 85 L 60 80 L 40 80 Z" fill="#fff" />
              <path d="M 50 25 C 30 0, 10 30, 40 45 C 60 55, 80 65, 75 80 C 70 95, 30 95, 25 80" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" />
              <polygon points="50,15 56,22 50,32 44,22" fill="#fff" />
            </svg>
          </div>
          <style>@keyframes spin-slow { 100% { transform: rotate(360deg); } }</style>
          <div class="bubble"></div>
        </section>
        <section class="login-form">
          <h2>Buat Akun ✍️</h2>
          <p class="crumb">Lengkapi data di bawah ini untuk mendaftar sebagai Pasien.</p>
          
          <?php if ($err): ?>
          <div class="alert" style="background: #ffe1e6; border-color: #ffc4cc; color: #a51e31; margin-top: 10px;">
            <?= e($err) ?>
          </div>
          <?php endif; ?>

          <?php if ($success): ?>
          <div class="alert" style="background: #e0f7fa; border-color: #b2ebf2; color: #00838f; margin-top: 10px;">
            <?= e($success) ?> <br>
            <a href="login.php" style="font-weight:bold; color:#006064; text-decoration:none; display:inline-block; margin-top:10px;">➔ Menuju Halaman Login</a>
          </div>
          <?php else: ?>
          <form method="post" class="section" style="display: flex; flex-direction: column; gap: 20px; margin-top: 30px;">
            <div>
              <label style="display: block; margin-bottom: 8px; font-size: 14px;">Nama Lengkap</label>
              <input class="input" name="nama" placeholder="contoh: Budi Santoso" required style="padding: 16px; font-size: 15px;" />
            </div>
            <div>
              <label style="display: block; margin-bottom: 8px; font-size: 14px;">Username</label>
              <input class="input" name="username" placeholder="Buat username Anda" required style="padding: 16px; font-size: 15px;" />
            </div>
            <div>
              <label style="display: block; margin-bottom: 8px; font-size: 14px;">Password</label>
              <input class="input" name="password" type="password" placeholder="••••••••" required style="padding: 16px; font-size: 15px;" />
            </div>
            <button class="btn" name="register" style="width: 100%; padding: 18px; font-size: 16px; margin-top: 12px;">
              Daftar Sekarang
            </button>
            <p style="text-align: center; font-size: 14px; margin-top: 8px;">
              Sudah punya akun? <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Masuk di sini</a>
            </p>
          </form>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </body>
</html>
