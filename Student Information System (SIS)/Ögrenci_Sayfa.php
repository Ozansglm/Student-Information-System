<?php
session_start();
include 'veritabani_baglanti.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['ogrenci_id'];
    $password = $_POST['isim_giris'];

    $sql = "SELECT * FROM kayitli_ogrenciler WHERE ogrenci_no = ? AND sifre = MD5(?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Hazırlama hatası: " . $conn->error);
    }
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['ogrenci_no'] = $user['ogrenci_no'];
        header("Location: Ögrenci_Sayfa.php");
        exit();
    } else {
        echo "Geçersiz kullanıcı adı veya şifre.";
        exit();
    }
}

if (!isset($_SESSION['ogrenci_no'])) {
    header("Location: giriş.html");
    exit();
}

// Öğrenci bilgilerini oturumdan al
$ogrenci_no = $_SESSION['ogrenci_no'];

// Veritabanından öğrenci bilgilerini al
$sql = "SELECT ogrenci_no, ad, soyad, email, adres, sinif FROM ogrenciler WHERE ogrenci_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ogrenci_no);
$stmt->execute();
$result = $stmt->get_result();
$ogrenci = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Öğrenci Bilgi Sistemi (ÖBS)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="Başlik">
        <div class="logo">
            <a href="Ögrenci_Sayfa.php"><img src="logo.png" alt="logo" width="70"></a>
        </div>
        <div class="Başlik_isim">Öğrenci Bilgi Sistemi (ÖBS)</div>
    </div>
    
    <input type="checkbox" id="tiklack" class="tiklack">
    <label for="tiklack" class="tiklabt">&#9776;</label> 

    <div class="bar">
        <h2>Menü</h2>
        <ul class="Menü_bar">
            <li><a href="Ögrenci_Sayfa.php"><i class="fas fa-home"></i> Ana Sayfa</a></li>
            <li class="tiklama_menü">
                <input type="checkbox" id="menu1">
                <label for="menu1"><i class="fa-solid fa-book"></i> Dersler</label>
                <ul>
                    <li><a href="not_bilgi.php">Not Bilgisi</a></li>
                    <li><a href="Devamsızlık_gör.php">Devamsızlık</a></li>
                    <li><a href="ogrenci_ders_programı.php">Ders Programı</a></li>
                    <li><a href="Akademik_Takvim_Görüntüle.php">Sınav Takvimi</a></li>
                </ul> 
            </li>
            <li class="tiklama_menü">
                <input type="checkbox" id="menu2">
                <label for="menu2"><i class="fa-solid fa-user"></i> Öğrenci</label>
                <ul>
                    <li><a href="ogrenci_bilgileri.php">Öğrenci Bilgileri</a></li>
                    <li><a href="ogrenci_bilgi_düzenleme.php">Öğrenci Bilgi Düzenleme</a></li>
                </ul>
            </li>
            <li><a href="ogrenci_bilgiler.php"><i class="fas fa-envelope"></i> Bilgiler</a></li>
            <li class="çikiş"><a href="cikis.php"><i class="fa-solid fa-right-from-bracket"></i> Çıkış</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="kullanici_bilgi">
            <?php if ($ogrenci): ?>
                <p class="adt"><?php echo htmlspecialchars($ogrenci['ad']); ?></p>
                <p class="soyadt"><?php echo htmlspecialchars($ogrenci['soyad']); ?></p>
                <p class="numarat"><?php echo htmlspecialchars($ogrenci['ogrenci_no']); ?></p>
                <p class="derst"><?php echo htmlspecialchars($ogrenci['sinif']); ?></p>
                <p class="mailt"><?php echo htmlspecialchars($ogrenci['email']); ?></p>
            <?php else: ?>
                <p>Öğrenci bilgileri bulunamadı.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
