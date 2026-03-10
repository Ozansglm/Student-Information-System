<?php
session_start();
include 'veritabani_baglanti.php';

// Öğretmenin atanmış olduğu sınıfları almak için SQL sorgusu
$sql = "SELECT sınıf FROM ogretmen_sınıf_atama WHERE ogretmen_no = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $_SESSION['ogretmen_no']);
    $stmt->execute();
    $resultSiniflar = $stmt->get_result();
} else {
    echo "Sorgu hazırlık hatası: " . $conn->error;
}

// Giriş yapan öğretmenin ders adını almak için SQL sorgusu
$dersAdi = "";
$sqlDers = "SELECT ders FROM ogretmen WHERE ogretmen_no = ?";
if ($stmtDers = $conn->prepare($sqlDers)) {
    $stmtDers->bind_param("s", $_SESSION['ogretmen_no']);
    $stmtDers->execute();
    $resultDers = $stmtDers->get_result();
    if ($resultDers->num_rows > 0) {
        $dersAdi = $resultDers->fetch_assoc()['ders'];
    }
}

// Silme işlemi kontrolü
if (isset($_POST['sil_id'])) {
    $not_id = $_POST['sil_id'];
    $sqlSil = "DELETE FROM not_giris WHERE id = ?";
    if ($stmtSil = $conn->prepare($sqlSil)) {
        $stmtSil->bind_param("i", $not_id);
        if ($stmtSil->execute()) {
            echo "<p style='color:green;'>Not başarıyla silindi.</p>";
        } else {
            echo "<p style='color:red;'>Hata oluştu: " . $stmtSil->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>Sorgu hazırlık hatası: " . $conn->error . "</p>";
    }
}

// Öğrenci listesini almak için sınıf seçildiğinde çalışacak kod
$ogrenci_listesi = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sinif']) && !empty($_POST['sinif'])) {
    $sinif = $_POST['sinif'];
    $sql = "SELECT ogrenci_no, ad, soyad, sinif FROM ogrenciler WHERE sinif = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $sinif);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $ogrenci_listesi[] = $row;
            }
        }
    } else {
        echo "Sorgu hazırlık hatası: " . $conn->error;
    }
}

// Not giriş işlemi
if (isset($_POST['devamsizlik_gir'])) {
    $ogrenci_no = $_POST['ogrenci_no'];
    $sinif = $_POST['sinif'];
    $not1 = $_POST['not1'];
    $not2 = $_POST['not2'];
    $sozlu1 = $_POST['sozlu1'];
    $sozlu2 = $_POST['sozlu2'];

    // Öğrenci bilgilerini getir
    $sqlOgrenci = "SELECT ad, soyad FROM ogrenciler WHERE ogrenci_no = ?";
    if ($stmtOgrenci = $conn->prepare($sqlOgrenci)) {
        $stmtOgrenci->bind_param("s", $ogrenci_no);
        $stmtOgrenci->execute();
        $resultOgrenci = $stmtOgrenci->get_result();
        $ogrenci = $resultOgrenci->fetch_assoc();
        $ad = $ogrenci['ad'];
        $soyad = $ogrenci['soyad'];

        // Not giriş tablosuna ekleme
        $sqlInsert = "INSERT INTO not_giris (ogrenci_no, sinif, not1, not2, sozlu1, sozlu2, ad, soyad, ders, tarih) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        if ($stmtInsert = $conn->prepare($sqlInsert)) {
            $stmtInsert->bind_param("sssssssss", $ogrenci_no, $sinif, $not1, $not2, $sozlu1, $sozlu2, $ad, $soyad, $dersAdi);
            if ($stmtInsert->execute()) {
                echo "<p style='color:green;'>Notlar başarıyla kaydedildi.</p>";
                header("Refresh: 0; url=" . $_SERVER['PHP_SELF']);
                exit;
            } else {
                echo "<p style='color:red;'>Hata oluştu: " . $stmtInsert->error . "</p>";
            }
        } else {
            echo "<p style='color:red;'>Sorgu hazırlık hatası: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>Öğrenci bilgisi alınamadı: " . $conn->error . "</p>";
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
            <a href="Ögrenci_Sayfa.php"><img src="logo.png" alt="logo" width="70"></a>
        </div>
        <div class="Başlik_isim">Öğrenci Bilgi Sistemi(ÖBS)</div>
    </div>
    
    <input type="checkbox" id="tiklack" class="tiklack">
    <label for="tiklack" class="tiklabt">&#9776;</label> 
    
<div class="bar">
        <h2>Menü</h2>
        <ul class="Menü_bar">
            <li><a href="Ögretmen_Sayfa.php"><i class="fas fa-home"></i> Ana Sayfa</a>
            </li>          
            <li class="tiklama_menü">
                <input type="checkbox" id="menu1">
                <label for="menu1"><i class="fa-solid fa-book"></i>Not Girişi</label>
                <ul>
                    <li><a href="Ogretmen_Not_Gir.php">Not Girişi</a></li>
                    <li><a href="ogretmen_program.php">Ders Programı</a></li>
                    <li><a href="ogrenci_akademik_takvim.php">Sınav Takvimi</a></li>
                   </ul> 
            </li>
            <li class="tiklama_menü">
                <input type="checkbox" id="menu2">
                <label for="menu2"><i class="fa-solid fa-user"></i>Öğretmen</label>
                <ul>
                    <li><a href="Öğretmen_Bilgi.php">Öğretmen Bilgileri</a></li>
                    <li><a href="Ogretmen_Bilgi_Düzenle.php">Öğretmen Bilgi Düzenleme</a></li>
                </ul>
            </li>
            <li><a href="ogretmen_bilgiler.php"><i class="fas fa-envelope"></i> Bilgiler</a></li>
            <li class="çikiş"><a href="cikis.php"><i class="fa-solid fa-right-from-bracket"></i> Çıkış</a></li>
        </ul>
    </div>
    
    <div class="content">
        <div class="Giriş_kutu3">
            <h2 class="sinif-ogrencileri-baslik">Not Giriş</h2>
            <form method="POST" action="">
                <label for="sinif" class="yazı">Sınıf Seç:</label>
                <select class="sinif_label2" name="sinif" id="sinif" onchange="this.form.submit()" required>
                    <option value="">Sınıf Seç</option>
                    <?php
                    if ($resultSiniflar->num_rows > 0) {
                        while ($row = $resultSiniflar->fetch_assoc()) {
                            $selected = (isset($sinif) && $sinif == $row['sınıf']) ? "selected" : "";
                            echo "<option value='" . $row['sınıf'] . "' $selected>" . $row['sınıf'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Hiç sınıf bulunamadı</option>";
                    }
                    ?>
                </select>

                <label for="ogrenci_no" class="yazı">Öğrenci Seç:</label>
                <select class="sinif_label2" name="ogrenci_no" id="ogrenci_no" required>
                    <option value="">Öğrenci Seç</option>
                    <?php
                    if (!empty($ogrenci_listesi)) {
                        foreach ($ogrenci_listesi as $ogrenci) {
                            echo "<option value='" . $ogrenci['ogrenci_no'] . "'>" . $ogrenci['ogrenci_no'] . " - " . $ogrenci['ad'] . " " . $ogrenci['soyad'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Öğrenci bulunamadı</option>";
                    }
                    ?>
                </select>

                <label for="not1" class="yazı">1. Not:</label>
                <input type="text" name="not1" id="not1" class="isim_giris_k" required>

                <label for="not2" class="yazı">2. Not:</label>
                <input type="text" name="not2" id="not2" class="isim_giris_k" required>

                <label for="sozlu1" class="yazı">1. Sözlü:</label>
                <input type="text" name="sozlu1" id="sozlu1" class="isim_giris_k" required>

                <label for="sozlu2" class="yazı">2. Sözlü:</label>
                <input type="text" name="sozlu2" id="sozlu2" class="isim_giris_k" required>

                <button class="buton3" type="submit" name="devamsizlik_gir">Notları Kaydet</button>
            </form>
        </div>

        <h2 class="sinif-ogrencileri-baslik">Öğrenci Notları</h2>
        <table class="ogrenci-tablosu">
            <tr>
                <th>Öğrenci No</th>
                <th>Ad</th>
                <th>Soyad</th>
                <th>Not 1</th>
                <th>Not 2</th>
                <th>Sözlü 1</th>
                <th>Sözlü 2</th>
                <th>Tarih</th>
                <th>Sil</th>
            </tr>
            <?php
            $sqlNotlar = "SELECT * FROM not_giris";
            if ($resultNotlar = $conn->query($sqlNotlar)) {
                if ($resultNotlar->num_rows > 0) {
                    while ($row = $resultNotlar->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['ogrenci_no']}</td>
                                <td>{$row['ad']}</td>
                                <td>{$row['soyad']}</td>
                                <td>{$row['not1']}</td>
                                <td>{$row['not2']}</td>
                                <td>{$row['sozlu1']}</td>
                                <td>{$row['sozlu2']}</td>
                                <td>{$row['tarih']}</td>
                                <td>
                                    <form method='POST' >
                                        <input type='hidden' name='sil_id' value='{$row['id']}'>
                                        <button type='submit' class='sec-ogr-btn'>Sil</button>
                                    </form>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>Hiç not bulunamadı.</td></tr>";
                }
            } else {
                echo "Sorgu hatası: " . $conn->error;
            }
            ?>
        </table>
    </div>
</body>
</html>
