<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";

// Veritabanı bağlantısı
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı hatası kontrolü
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// Silme işlemi
if (isset($_POST['sil'])) {
    $ogrenci_no = $_POST['ogrenci_no'];
    $sil_sql = "DELETE FROM ogrenciler WHERE ogrenci_no = '$ogrenci_no'";
    if ($conn->query($sil_sql) === TRUE) {
        echo "Öğrenci başarıyla silindi.";
    } else {
        echo "Silme hatası: " . $conn->error;
    }
}

// Sınıf seçimi ve öğrencilerin listelenmesi
$sinif = isset($_POST['sinif']) ? $_POST['sinif'] : '';

$sql = '';
if ($sinif) {
    // Seçilen sınıfa ait öğrencileri listeleme
    $sql = "SELECT * FROM ogrenciler WHERE sinif = '$sinif'";
    $result = $conn->query($sql);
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
        <form method="POST" class="sinif-seçim-form">
            <label class="sinif_label2" for="sinif">Sınıf Seçin:</label>
            <select  name="sinif" id="sinif">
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
            <button type="submit" class="sec-ogr-btn2">Listele</button>
        </form>

        <?php if ($sinif && $result->num_rows > 0): ?>
            <h2 class="sinif-ogrencileri-baslik"><?= $sinif ?> Sınıfı Öğrencileri</h2>
            <table class="ogrenci-tablosu">
                <thead>
                    <tr>
                        <th class="tablo-baslik">Öğrenci No</th>
                        <th class="tablo-baslik">Ad</th>
                        <th class="tablo-baslik">Soyad</th>
                        <th class="tablo-baslik">E-posta</th>
                        <th class="tablo-baslik">Adres</th>
                        <th class="tablo-baslik"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="ogrenci-satir">
                            <td class="tablo-hucre"><?= $row['ogrenci_no'] ?></td>
                            <td class="tablo-hucre"><?= $row['ad'] ?></td>
                            <td class="tablo-hucre"><?= $row['soyad'] ?></td>
                            <td class="tablo-hucre"><?= $row['email'] ?></td>
                            <td class="tablo-hucre"><?= $row['adres'] ?></td>
                            <td class="tablo-hucre">
                                <form method="POST" action="">
                                    <input type="hidden" name="ogrenci_no" value="<?= $row['ogrenci_no'] ?>">
                                    <button type="submit" name="sil" class="sec-ogr-btn"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php elseif ($sinif): ?>
            <p class="sinif-yok">Bu sınıfta öğrenci bulunmamaktadır.</p>
        <?php endif; ?>

        <?php $conn->close(); ?>
    </div>
</body>
</html>
