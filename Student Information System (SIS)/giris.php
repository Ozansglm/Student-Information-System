<?php
session_start();
include 'veritabani_baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['admin_id'];
    $password = $_POST['isim_giris'];

    $sql = "SELECT * FROM admin_giriş WHERE kullanıcı_adı = ? AND şifre = MD5(?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Hazırlama hatası: " . $conn->error);
    }
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['kullanıcı_adı'] = $user['kullanıcı_adı'];
        header("Location: Admin_Sayfa.php");
    } else {
        echo "Geçersiz kullanıcı adı veya şifre.";
    }
}
?>