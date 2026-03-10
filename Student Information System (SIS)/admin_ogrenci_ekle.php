<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
} else {
    echo "Veritabanı bağlantısı başarılı.<br>";
}


if (isset($_POST['ogrenci_ekle'])) {
    // POST verilerini al
    $sinif = $_POST['sinif'];
    $ad = $_POST['ad'];
    $soyad = $_POST['soyad'];
    $email = $_POST['email'];
    $adres = $_POST['adres'];


    $sql = "INSERT INTO ogrenciler (sinif, ad, soyad, email, adres) VALUES ('$sinif', '$ad', '$soyad', '$email', '$adres')";


    if ($conn->query($sql) === TRUE) {
        echo "Yeni öğrenci başarıyla eklendi.<br>";

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Hata: " . $sql . "<br>" . $conn->error . "<br>";
    }
}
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
        <form method="POST" class="sec-form">
            <h2 class="ogr-ekle-h2">Öğrenci Ekle</h2>

            <label class="sinif_label" for="sinif">Sınıf Seçin:</label>
            <select name="sinif" id="sinif">
                <?php
                $sql = "SELECT sınıf_adı FROM sınıflar ORDER BY sınıf_adı ASC";
                $resultT = $conn->query($sql);

                if ($resultT->num_rows > 0) {

                    while($row = $resultT->fetch_assoc()) {
                        echo "<option value='" . $row['sınıf_adı'] . "'>" . $row['sınıf_adı'] . "</option>";
                    }
                } else {
                    echo "<option value=''>Hiç sınıf bulunamadı</option>";
                }
                ?>
            </select>
            
            <div>
                <label for="ad_soyad" class="sec-label">Ad:</label>
                <input type="text" name="ad" required class="sec-labe" autocomplete="off" placeholder="AD">

                <label for="ad_soyad" class="sec-label">Soyad:</label>
                <input type="text" name="soyad" required class="sec-labe" autocomplete="off" placeholder="SOYAD">

                <label for="ad_soyad" class="sec-label">E-Posta:</label>
                <input type="text" name="email" required class="sec-labe" autocomplete="off" placeholder="E-POSTA">

                <label for="ad_soyad" class="sec-label">Adres:</label>
                <input type="text" name="adres" required class="sec-labe" autocomplete="off" placeholder="ADRES">
                
                <button type="submit" name="ogrenci_ekle" class="sec-ogr-btn">Öğrenci Ekle</button>
            </div>
        </form>  
    </div>
</body>
</html>
