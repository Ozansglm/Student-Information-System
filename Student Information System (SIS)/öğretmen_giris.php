<?php
session_start();
include 'veritabani_baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['ogretmen_no'];
    $password = $_POST['isim_giris'];

    // SQL sorgusu ile kullanıcıyı çekiyoruz
    $sql = "SELECT * FROM kayıt_öğretmen WHERE ogretmen_no = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Hazırlama hatası: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Bcrypt hash'ini doğrulamak için password_verify kullanıyoruz
        if (password_verify($password, $user['sifre'])) {
            $_SESSION['ogretmen_no'] = $user['ogretmen_no'];
            header("Location: Ögretmen_Sayfa.php");
            exit;
        } else {
            echo "Geçersiz kullanıcı adı veya şifre.";
        }
    } else {
        echo "Geçersiz kullanıcı adı veya şifre.";
    }
}
?>
