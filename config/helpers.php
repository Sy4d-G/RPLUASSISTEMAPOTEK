<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base_url($path = "")
{
    return "/sistem_apotek_uml/" . ltrim($path, "/");
}
function cek_login()
{
    if (!isset($_SESSION["user"])) {
        header("Location: " . base_url("auth/login.php"));
        exit();
    }
}
function role($allowed)
{
    cek_login();
    $allowedRoles = is_array($allowed) ? $allowed : [$allowed];
    if (
        $_SESSION["role"] !== "admin" &&
        !in_array($_SESSION["role"], $allowedRoles)
    ) {
        die('<h2 style="font-family:Arial;padding:32px">Akses ditolak.</h2>');
    }
}
function e($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
function rupiah($n)
{
    return "Rp " . number_format((int) $n, 0, ",", ".");
}
function active($file)
{
    return basename($_SERVER["PHP_SELF"]) === $file ? "active" : "";
}
?>
