<?php
$servername = "localhost";
$username = "root"; // XAMPP'de varsayılan olarak root'tur
$password = "";     // XAMPP'de varsayılan olarak şifre boş bırakılır
$dbname = "öğrenci_bilgi_sistemi"; // Veritabanınızın adını yazın

// Bağlantıyı oluşturun
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol edin
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}
?>
