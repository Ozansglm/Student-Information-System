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

// Devamsızlık ekleme işlemi
if (isset($_POST['devamsizlik_gir'])) {
    $ogrenci_no = $_POST['ogrenci_no'];
    $tarih = $_POST['tarih'];
    $gun = $_POST['gun'];
    $sinif_ad = $_POST['sinif_ad'];

    // Öğrenci bilgilerini ogrenciler tablosundan al
    $sql = "SELECT * FROM ogrenciler WHERE ogrenci_no = '$ogrenci_no'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        $ad = $student['ad'];
        $soyad = $student['soyad'];
        $sinif = $student['sinif'];

        // Devamsızlık bilgisi ekle
        $insert_sql = "INSERT INTO devamsizlik (ogrenci_no, ad, soyad, sinif, tarih, gun) 
                       VALUES ('$ogrenci_no', '$ad', '$soyad', '$sinif', '$tarih', '$gun')";
        if ($conn->query($insert_sql) === TRUE) {
            echo "Devamsızlık bilgisi başarıyla kaydedildi.";
        } else {
            echo "Hata: " . $conn->error;
        }
    } else {
        echo "Öğrenci bulunamadı!";
    }
}

// Silme işlemi
if (isset($_POST['sil'])) {
    $ogrenci_no = $_POST['ogrenci_no'];
    $sil_sql = "DELETE FROM devamsizlik WHERE ogrenci_no = '$ogrenci_no'";
    if ($conn->query($sil_sql) === TRUE) {
        echo "Öğrenci devamsızlık bilgisi başarıyla silindi.";
    } else {
        echo "Silme hatası: " . $conn->error;
    }
}

// Sınıf seçimi ve devamsızlık bilgilerini listeleme
$sinif = isset($_POST['sinif']) ? $_POST['sinif'] : '';
$sql = '';
if ($sinif) {
    // Seçilen sınıfa ait devamsızlık bilgilerini listeleme
    $sql = "SELECT * FROM devamsizlik WHERE sinif = '$sinif' ORDER BY tarih DESC";
    $result = $conn->query($sql);

    // Sorgu hatası kontrolü
    if (!$result) {
        echo "Sorgu hatası: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devamsızlık Bilgileri</title>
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
        <div class="Giriş_kutu2">
            <h2 class="sinif-ogrencileri-baslik">Devamsızlık Bilgisi Gir</h2>
            <form method="POST" action="">
                <label for="ogrenci_no" class="yazı">Öğrenci No:</label>
                <select class="sinif_label2" name="ogrenci_no" id="ogrenci_no" required>
                    <?php
                    // Öğrenci numarasını al ve listelere
                    $sql = "SELECT ogrenci_no FROM ogrenciler ORDER BY ogrenci_no ASC";
                    $resultT = $conn->query($sql);
                    if ($resultT->num_rows > 0) {
                        while ($row2 = $resultT->fetch_assoc()) {
                            echo "<option value='" . $row2['ogrenci_no'] . "'>" . $row2['ogrenci_no'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Hiç öğrenci bulunamadı</option>";
                    }
                    ?>
                </select>
                <label for="tarih"class="yazı">Tarih:</label>
                <input type="date" name="tarih" id="tarih" class="isim_giris_k" required>

                <label for="gun" class="yazı" >Ders:</label>
                <input type="text" name="gun" id="gun" class="isim_giris_k" required>

                <button type="submit" name="devamsizlik_gir" class="buton3">Devamsızlık Girişi Yap</button>
            </form>
        </div>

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

        <!-- Devamsızlık Bilgileri -->
        <?php if ($sinif && $result->num_rows > 0): ?>
            <h2 class="sinif-ogrencileri-baslik"><?= $sinif ?> Sınıfı Öğrencileri</h2>
            <table class="ogrenci-tablosu">
                <tr>
                    <th>Öğrenci No</th>
                    <th>Ad</th>
                    <th>Soyad</th>
                    <th>Sınıf</th>
                    <th>Tarih</th>
                    <th>Ders</th>
                    <th>İşlemler</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['ogrenci_no'] ?></td>
                        <td><?= $row['ad'] ?></td>
                        <td><?= $row['soyad'] ?></td>
                        <td><?= $row['sinif'] ?></td>
                        <td><?= $row['tarih'] ?></td>
                        <td><?= $row['gun'] ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="ogrenci_no" value="<?= $row['ogrenci_no'] ?>">
                                <button type="submit" name="sil" class="buton3">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
