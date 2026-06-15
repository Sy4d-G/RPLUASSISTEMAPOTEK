<?php
require "../config/database.php";
require "../config/helpers.php";
if (isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}
$err = "";
if (isset($_POST["login"])) {
    $u = mysqli_real_escape_string($conn, $_POST["username"]);
    $p = md5($_POST["password"]);
    $q = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$u' AND password='$p' LIMIT 1",
    );
    if (mysqli_num_rows($q) >
0) { $d = mysqli_fetch_assoc($q); $_SESSION["user"] = $d["id"];
$_SESSION["nama"] = $d["nama"]; $_SESSION["role"] = $d["role"];
header("Location: ../index.php"); exit(); } $err = "Username atau password
salah."; } ?> <!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login ApotekCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap"
      rel="stylesheet"
    />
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
      .demo {
        display: grid;
        gap: 8px;
        margin-top: 18px;
      }
      .demo span {
        background: #f3fbfb;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 13px;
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
              <!-- Bowl -->
              <path d="M 10 40 L 90 40 Q 50 65 10 40 Z" fill="#fff" />
              <!-- Stem -->
              <rect x="46" y="45" width="8" height="35" fill="#fff" />
              <!-- Base -->
              <path d="M 30 85 L 70 85 L 60 80 L 40 80 Z" fill="#fff" />
              <!-- Snake Body -->
              <path d="M 50 25 C 30 0, 10 30, 40 45 C 60 55, 80 65, 75 80 C 70 95, 30 95, 25 80" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" />
              <!-- Snake Head -->
              <polygon points="50,15 56,22 50,32 44,22" fill="#fff" />
            </svg>
          </div>
          <style>@keyframes spin-slow { 100% { transform: rotate(360deg); } }</style>
          <div class="bubble"></div>
        </section>
        <section class="login-form">
          <h2>Selamat datang 👋</h2>
          <p class="crumb">Silakan masuk ke akun Anda untuk mengakses layanan ApotekCare.</p>
          <?php if (
    $err
): ?>
          <div
            class="alert"
            style="background: #ffe1e6; border-color: #ffc4cc; color: #a51e31"
          >
            <?= e(
    $err,
) ?>
          </div>
          <?php endif; ?>
          <form method="post" class="section" style="display: flex; flex-direction: column; gap: 26px; margin-top: 40px;">
            <div>
              <label style="display: block; margin-bottom: 10px; font-size: 14px;">Username</label>
              <input
                class="input"
                name="username"
                placeholder="contoh: admin"
                required
                style="padding: 16px; font-size: 15px;"
              />
            </div>
            <div>
              <label style="display: block; margin-bottom: 10px; font-size: 14px;">Password</label>
              <input
                class="input"
                name="password"
                type="password"
                placeholder="••••••••"
                required
                style="padding: 16px; font-size: 15px;"
              />
            </div>
            <button class="btn" name="login" style="width: 100%; padding: 18px; font-size: 16px; margin-top: 12px;">
              Login Sekarang
            </button>
            <p style="text-align: center; font-size: 14px; margin-top: 8px;">
              Pasien baru? <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Daftar di sini</a>
            </p>
          </form>
        </section>
      </div>
    </div>
  </body>
</html>
