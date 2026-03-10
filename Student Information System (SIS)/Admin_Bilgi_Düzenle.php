<?php
session_start();
include 'veritabani_baglanti.php';

// Oturum kontrolü
if (!isset($_SESSION['kullanıcı_adı'])) {
    header("Location: Admin_Sayfa.php");
    exit();
}

$ogretmen_no = $_SESSION['kullanıcı_adı'];

// Bilgileri güncelleme işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';

    $sql = "UPDATE admin_giriş SET email = ? WHERE kullanıcı_adı = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $email, $ogretmen_no);
        if ($stmt->execute()) {
            header("Location: admin_bilgi.php");
            exit();
        } else {
            echo "Güncelleme sırasında hata oluştu.";
        }
        $stmt->close();
    } else {
        die("Sorgu hatası: " . $conn->error);
    }
}

// Kullanıcı bilgilerini çekme
$sql = "SELECT kullanıcı_adı, isim, email, rol FROM admin_giriş WHERE kullanıcı_adı = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ogretmen_no);
$stmt->execute();
$result = $stmt->get_result();
$ogretmen = $result->fetch_assoc();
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
            <a href="Admin_Sayfa.php"><img src="logo.png" alt="logo" width="70"></a>
        </div>
        <div class="Başlik_isim">Öğrenci Bilgi Sistemi(ÖBS)</div>
    </div>

    <input type="checkbox" id="tiklack" class="tiklack">
    <label for="tiklack" class="tiklabt">&#9776;</label> 
    
    <div class="bar">
        <h2>Menü</h2>
        <ul class="Menü_bar">
            <li><a href="Admin_Sayfa.php"><i class="fas fa-home"></i> Ana Sayfa</a>
            </li>          
            <li class="tiklama_menü">
                <input type="checkbox" id="menu1">
                <label for="menu1"><i class="fa-solid fa-book"></i> Dersler</label>
                <ul>
                    <li><a href="Devamsızlık.php">Devamsızlık giriş</a></li>
                    <li><a href="Ders_Programı.php">Ders Programı giriş</a></li>
                    <li><a href="Sınav_Takvim.php">Sınav Takvimi giriş</a></li>
                    
                   </ul> 
            </li>
            <li class="tiklama_menü">
                <input type="checkbox" id="menu2">
                <label for="menu2"><i class="fa-solid fa-user"></i>Admin</label>
                <ul>
                    <li><a href="admin_atama.php">Admin Atama</a></li>
                    <li><a href="admin_ogrenci_ekle.php">Öğrenci Bilgileri giriş</a></li>
                    <li><a href="admin_ogrenci_bilgi.php">Öğrenci Bilgileri</a></li>
                    <li><a href="admin_ögretmen_ekle.php">Öğretmen Bilgi Girşİ</a></li>
                    <li><a href="admin_ogretmen_bilgi.php">Öğretmen Bilgileri</a></li>
                    <li><a href="sınıf_ders_ekle.php">Sınıf/Ders Ekle</a></li>
                    <li><a href="ogretmen_atama.php">Öğretmen Atama</a></li>
                    <li><a href="admin_bilgi.php">Admin Bilgi</a></li>
                    <li><a href="Admin_Bilgi_Düzenle.php">Admin Bilgi Düzenleme</a></li>
                </ul>
            </li>
            <li><a href="Admin_bilgiler.php"><i class="fas fa-envelope"></i> Bilgiler</a></li>
            <li class="çikiş"><a href="cikis.php"><i class="fa-solid fa-right-from-bracket"></i> Çıkış</a></li>
        </ul>
    </div>
    
    <div class="content">
    <div class="admin_bilgi">
                <div class="ad_div">
                    <p class="adll">Ad:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['isim']); ?></p>
                </div>
                <div class="soyad_div">
                    <p class="adll">Soyad:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['kullanıcı_adı']); ?></p>
                </div>
                <div class="rol_div">
                    <p class="adll" >Rol:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['rol']); ?></p>
                </div>
                <form method="POST" action="Admin_Bilgi_Düzenle.php">
                <form method="POST" action="Admin_Bilgi_Düzenle.php">
                <form method="POST" action="ogrenci_bilgi_düzenleme.php">
            <div class="mail_div">
                <p class="adll">Mail:</p>
                <input type="text" name="email" value="<?php echo htmlspecialchars($ogretmen['email']); ?>" class="yazı_input" required>
            </div>

            <button class="Admin_Düzenle_Bilgi" type="submit">Kaydet</button>
        </form>

        </div>
    </div>

</body>
</html>