<?php
session_start();
include 'veritabani_baglanti.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Dosya yükleme işlemi
    if (isset($_FILES['resim'])) {
        $dosyaAdi = $_FILES['resim']['name'];
        $dosyaYolu = "uploads/" . $dosyaAdi;

        // Aynı sınıfa birden fazla kayıt kontrolü
        $kontrolSql = "SELECT * FROM dınav_takvimi WHERE id = ?";
        $stmtKontrol = $conn->prepare($kontrolSql);

        if ($stmtKontrol === false) {
            die("SQL Hazırlama Hatası: " . $conn->error);
        }

        $sinif = 'SINIF_ADI'; // Burada sınıf bilgisi manuel olarak set edilmeli ya da bir formdan alınmalı
        $stmtKontrol->bind_param("s", $sinif);
        if (!$stmtKontrol->execute()) {
            die("SQL Çalıştırma Hatası: " . $stmtKontrol->error);
        }

        $resultT = $stmtKontrol->get_result();
        if ($resultT->num_rows > 0) {
            echo "Zaten bir takvim mevcut.<br>";
        } else {
            if (move_uploaded_file($_FILES['resim']['tmp_name'], $dosyaYolu)) {
                $sql = "INSERT INTO dınav_takvimi(id, yuklenecek_fotograf) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt === false) {
                    die("SQL Hazırlama Hatası: " . $conn->error);
                }

                $stmt->bind_param("ss", $sinif, $dosyaYolu);
                if ($stmt->execute()) {
                    echo "Takvim başarıyla kaydedildi.<br>";
                } else {
                    echo "Kayıt başarısız: " . $stmt->error . "<br>";
                }
                $stmt->close();
            } else {
                echo "Dosya yükleme başarısız!<br>";
            }
        }
        $stmtKontrol->close();
    }
}

// Sınıf ders programlarını silme
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sil_ders_programi'])) {
    $sil_id = $_POST['sil_id'];

    $sil_sql = "DELETE FROM dınav_takvimi WHERE id = ?";
    $stmt = $conn->prepare($sil_sql);
    $stmt->bind_param("i", $sil_id);

    if ($stmt->execute()) {
        echo "Ders programı başarıyla silindi.<br>";
    } else {
        echo "Silme işlemi başarısız: " . $stmt->error . "<br>";
    }

    $stmt->close();
}

// Sınıf ders programlarını listeleme
$sql = "SELECT id, yuklenecek_fotograf FROM dınav_takvimi ORDER BY id ASC";
$ders_programlari = $conn->query($sql);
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

                <div class="ders_ekle2">
                        <h2 class="sinif-ogrencileri-baslik">Akademik Takvim</h2><br><br>
                        <div class="Yükleme">

    <form id="sinifForm" method="post" enctype="multipart/form-data">
        <label for="resim" class="yükle_yazı">Resim Yükle:</label>
        <input type="file" name="resim" id="resim" accept="image/*" class="yükle_yazı" required>
        <button type="submit" class="bton">Yükle</button>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sil_ders_programi'])) {
    $sil_id = $_POST['sil_id'];

    // Veritabanından silme işlemi
    $sil_sql = "DELETE FROM dınav_takvimi WHERE id = ?";
    $stmt = $conn->prepare($sil_sql);
    $stmt->bind_param("i", $sil_id);

    if ($stmt->execute()) {
        echo "Ders programı başarıyla silindi.<br>";
    } else {
        echo "Silme işlemi başarısız: " . $stmt->error . "<br>";
    }

    $stmt->close();
}

// sınıf_ders_program tablosunu çekme
$sql = "SELECT id, yuklenecek_fotograf FROM dınav_takvimi ORDER BY id ASC";
$ders_programlari = $conn->query($sql);
?>

<table class="ogrenci-tablosu">
    <thead>
        <tr>
            <th class="tablo-baslik">Dosya Yolu</th>
            <th class="tablo-baslik"></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($ders_programlari->num_rows > 0): ?>
            <?php while ($row = $ders_programlari->fetch_assoc()): ?>
                <tr class="ogrenci-satir">
                    <td class="tablo-hucre"><a href="<?= htmlspecialchars($row['yuklenecek_fotograf']) ?>" target="_blank">Dosyayı Görüntüle</a></td>
                    <td class="tablo-hucre">
                        <form method="POST" action="">
                            <input type="hidden" name="sil_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="sil_ders_programi" class="sec-ogr-btnN">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr class="ogrenci-satir">
                <td class="tablo-hucre" colspan="3">Hiç ders programı bulunamadı.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

                </div>


</div>


</body>
</html>