<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

if (isset($_POST['Sinifekle'])) {
    $sinif = $_POST['sinif'];
    $sql = "INSERT INTO sınıflar (sınıf_adı) VALUES ('$sinif')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Hata: " . $sql . "<br>" . $conn->error . "<br>";
    }
}

if (isset($_POST['sil_sinif'])) {
    $sinif_no = $_POST['sınıf_no'];
    $sil_sql = "DELETE FROM sınıflar WHERE sınıf_no = '$sinif_no'";
    if ($conn->query($sil_sql) === TRUE) {
        echo "Sınıf başarıyla silindi.";
    } else {
        echo "Silme hatası: " . $conn->error;
    }
}

if (isset($_POST['Dersekle'])) {
    $ders = $_POST['ders'];
    $sql = "INSERT INTO dersler (ders_adı) VALUES ('$ders')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "Hata: " . $sql . "<br>" . $conn->error . "<br>";
    }
}

if (isset($_POST['sil_ders'])) {
    $ders_no = $_POST['ders_no'];
    $sil_sql = "DELETE FROM dersler WHERE ders_no = '$ders_no'";
    if ($conn->query($sil_sql) === TRUE) {
        echo "Ders başarıyla silindi.";
    } else {
        echo "Silme hatası: " . $conn->error;
    }
}

// Sınıfları listeleme sorgusu
$sinif_sorgu = "SELECT * FROM sınıflar ORDER BY sınıf_adı";
$sinif_sonuc = $conn->query($sinif_sorgu);

// Dersleri listeleme sorgusu
$ders_sorgu = "SELECT * FROM dersler ORDER BY ders_adı";
$ders_sonuc = $conn->query($ders_sorgu);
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
       <div class="sinif_ders_ekle">
            <!-- Sınıf Ekleme ve Listeleme -->
            <div class="sinif_ekle">
              <form method="post">
                  <input type="text" name="sinif" class="isim_girisE" placeholder="Sınıf Giriniz" required>
                  <button type="submit" name="Sinifekle" class="butonE">Ekle</button>
              </form>
              
              <h2 class="sinif-ogrencileri-baslik">Sınıflar</h2>
              <table class="ogrenci-tablosu">
                  <thead>
                      <tr>
                          <th class="tablo-baslik">Sınıflar</th>
                          <th class="tablo-baslik"></th>
                      </tr>
                  </thead>
                  <tbody>
                  <?php while ($row = $sinif_sonuc->fetch_assoc()): ?>
                      <tr class="ogrenci-satir">
                          <td class="tablo-hucre"><?= $row['sınıf_adı'] ?></td>
                          <td class="tablo-hucre">
                                <form method="POST" action="">
                                    <input type="hidden" name="sınıf_no" value="<?= $row['sınıf_no'] ?>">
                                    <button type="submit" name="sil_sinif" class="sec-ogr-btnN"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                      </tr>
                  <?php endwhile; ?>
                  </tbody>
              </table>
            </div>

            <div class="ders_ekle">
              <form method="post">
                  <input type="text" name="ders" class="isim_girisE" placeholder="Ders Giriniz" autocomplete="off" required>
                  <button type="submit" name="Dersekle" class="butonE">Ekle</button>
              </form>
              
              <h2 class="sinif-ogrencileri-baslik">Dersler</h2>
              <table class="ogrenci-tablosu">
                  <thead>
                      <tr>
                          <th class="tablo-baslik">Dersler</th>
                          <th class="tablo-baslik"></th>
                      </tr>
                  </thead>
                  <tbody>
                  <?php while ($row = $ders_sonuc->fetch_assoc()): ?>
                      <tr class="ogrenci-satir">
                          <td class="tablo-hucre"><?= $row['ders_adı'] ?></td>
                          <td class="tablo-hucre">
                                <form method="POST" action="">
                                    <input type="hidden" name="ders_no" value="<?= $row['ders_no'] ?>">
                                    <button type="submit" name="sil_ders" class="sec-ogr-btnN"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                      </tr>
                  <?php endwhile; ?>
                  </tbody>
              </table>
            </div>
       </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
