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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sınıf Ders Programı için dosya yükleme
    if (isset($_FILES['resim']) && isset($_POST['sinif'])) {
        $sinif = $_POST['sinif'];
        $dosyaAdi = $_FILES['resim']['name'];
        $dosyaYolu = "uploads/" . $dosyaAdi;

        // Aynı sınıfa birden fazla kayıt kontrolü
        $kontrolSql = "SELECT * FROM sınıf_ders_program WHERE sinif = ?";
        $stmtKontrol = $conn->prepare($kontrolSql);

        if ($stmtKontrol === false) {
            die("SQL Hazırlama Hatası: " . $conn->error);
        }

        $stmtKontrol->bind_param("s", $sinif);
        if (!$stmtKontrol->execute()) {
            die("SQL Çalıştırma Hatası: " . $stmtKontrol->error);
        }

        $resultT = $stmtKontrol->get_result();
        if ($resultT->num_rows > 0) {
            echo "Bu sınıf için zaten bir ders programı mevcut.<br>";
        } else {
            if (move_uploaded_file($_FILES['resim']['tmp_name'], $dosyaYolu)) {
                $sql = "INSERT INTO sınıf_ders_program (sinif, dosya_yolu) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt === false) {
                    die("SQL Hazırlama Hatası: " . $conn->error);
                }

                $stmt->bind_param("ss", $sinif, $dosyaYolu);
                if ($stmt->execute()) {
                    echo "Sınıf ders programı başarıyla kaydedildi.<br>";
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

    if (isset($_FILES['resim2']) && isset($_POST['ogretmen_no'])) {
        $ogretmen_no = $_POST['ogretmen_no'];
        $dosyaAdi = uniqid() . "_" . $_FILES['resim2']['name']; // Benzersiz dosya adı oluşturma
        $dosyaYolu = "uploads/" . $dosyaAdi;
    
        // Dosya yükleme işlemi
        if (move_uploaded_file($_FILES['resim2']['tmp_name'], $dosyaYolu)) {
            // Veritabanına kayıt ekleme
            $sql = "INSERT INTO ogretmen_ders_program (ogretmen_no, dosya_yolu) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
    
            if ($stmt === false) {
                die("SQL Hazırlama Hatası: " . $conn->error);
            }
    
            $stmt->bind_param("ss", $ogretmen_no, $dosyaYolu);
    
            if ($stmt->execute()) {
                echo "Öğretmen ders programı başarıyla kaydedildi.<br>";
            } else {
                echo "Kayıt başarısız: " . $stmt->error . "<br>";
            }
    
            $stmt->close();
        } else {
            echo "Dosya yükleme başarısız!<br>";
        }
    } else {
        echo "Lütfen bir dosya ve öğretmen numarası seçin.<br>";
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

            <div class="sinif_ders_ekle">

                <div class="ders_ekle">
                        <h2 class="sinif-ogrencileri-baslik">Sınıf Ders Programı</h2><br><br>
                        <div class="Yükleme">
    <br>
    <select name="sinif" id="sinif" class="sinif_labelll" form="sinifForm">
        <?php
        $sql = "SELECT sınıf_adı FROM sınıflar ORDER BY sınıf_adı ASC";
        $resultT = $conn->query($sql);

        if ($resultT->num_rows > 0) {
            while ($row = $resultT->fetch_assoc()) {
                echo "<option value='" . $row['sınıf_adı'] . "'>" . $row['sınıf_adı'] . "</option>";
            }
        } else {
            echo "<option value=''>Hiç sınıf bulunamadı</option>";
        }
        ?>
    </select>
    <br>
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
    $sil_sql = "DELETE FROM sınıf_ders_program WHERE id = ?";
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
$sql = "SELECT id, sinif, dosya_yolu FROM sınıf_ders_program ORDER BY sinif ASC";
$ders_programlari = $conn->query($sql);
?>

<table class="ogrenci-tablosu">
    <thead>
        <tr>
            <th class="tablo-baslik">Sınıf Adı</th>
            <th class="tablo-baslik">Dosya Yolu</th>
            <th class="tablo-baslik"></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($ders_programlari->num_rows > 0): ?>
            <?php while ($row = $ders_programlari->fetch_assoc()): ?>
                <tr class="ogrenci-satir">
                    <td class="tablo-hucre"><?= htmlspecialchars($row['sinif']) ?></td>
                    <td class="tablo-hucre"><a href="<?= htmlspecialchars($row['dosya_yolu']) ?>" target="_blank">Dosyayı Görüntüle</a></td>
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

                <div class="sinif_ekle">
                        <h2 class="sinif-ogrencileri-baslik">Öğretmen Ders Programı</h2><br><br>
                        <div class="Yükleme">
    <br>
    <select name="ogretmen_no" id="ogretmen_no" class="sinif_labelll" form="ogretmenForm">
        <?php
        $sql = "SELECT ogretmen_no FROM ogretmen ORDER BY ogretmen_no ASC";
        $resultT = $conn->query($sql);

        if ($resultT->num_rows > 0) {
            while ($row = $resultT->fetch_assoc()) {
                echo "<option value='" . $row['ogretmen_no'] . "'>" . $row['ogretmen_no'] . "</option>";
            }
        } else {
            echo "<option value=''>Hiç öğretmen bulunamadı</option>";
        }
        ?>
    </select>
    <br>
    <form id="ogretmenForm" method="post" enctype="multipart/form-data">
        <label for="resim2" class="yükle_yazı">Resim Yükle:</label>
        <input type="file" name="resim2" id="resim2" accept="image/*" class="yükle_yazı" required>
        <button type="submit" class="bton">Yükle</button>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sil_ders_programi'])) {
    $sil_id = $_POST['sil_id'];

    // Veritabanından silme işlemi
    $sil_sql = "DELETE FROM ogretmen_ders_program WHERE id = ?";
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
$sql = "SELECT id, ogretmen_no, dosya_yolu FROM ogretmen_ders_program ORDER BY ogretmen_no ASC";
$ders_programlari = $conn->query($sql);
?>

<table class="ogrenci-tablosu">
    <thead>
        <tr>
            <th class="tablo-baslik">Ogretmen ID</th>
            <th class="tablo-baslik">Dosya Yolu</th>
            <th class="tablo-baslik"></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($ders_programlari->num_rows > 0): ?>
            <?php while ($row = $ders_programlari->fetch_assoc()): ?>
                <tr class="ogrenci-satir">
                    <td class="tablo-hucre"><?= htmlspecialchars($row['ogretmen_no']) ?></td>
                    <td class="tablo-hucre"><a href="<?= htmlspecialchars($row['dosya_yolu']) ?>" target="_blank">Dosyayı Görüntüle</a></td>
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

    </div>


</body>
</html>