<?php 
session_start();
include 'veritabani_baglanti.php';

if(!isset($_SESSION['ogrenci_no'])){  // Öğrenci giriş yaptıysa kontrol et
    header("Location: öğrenci_giris.php");
    exit();
}

// Öğrencinin sınıfı
$ogrenci_no = $_SESSION['ogrenci_no'];

// Veritabanından öğrencinin sınıfını almak için sorgu
$sql = "SELECT sinif FROM ogrenciler WHERE ogrenci_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ogrenci_no);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $ogrenci_sinifi = $row['sinif'];  // Öğrencinin sınıfını alıyoruz
} else {
    echo "Öğrenci bilgileri bulunamadı.";
    exit();
}

$stmt->close();

// Ders programını sınıfa göre alıyoruz
$sql_program = "SELECT dosya_yolu FROM sınıf_ders_program WHERE sinif = ?";
$stmt_program = $conn->prepare($sql_program);
$stmt_program->bind_param("s", $ogrenci_sinifi);
$stmt_program->execute();
$result_program = $stmt_program->get_result();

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
            <li><a href="#"><i class="fas fa-home"></i> Ana Sayfa</a></li>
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
        <h2 class="ogr-ekle-h2">Ders Programı</h2>
        <div class="program">
        <?php
            if ($result_program->num_rows > 0) {
                while ($row = $result_program->fetch_assoc()) {
                    echo '
                    <div style="display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;">
                        <img src="uploads/' . htmlspecialchars($row['dosya_yolu']) . '" alt="Ders Programı" style="width: 900px; height: 500px; margin: 10px;">
                    </div>';
                }
            } else {
                echo "Ders programı bulunamadı.";
            }

            $stmt_program->close();
            $conn->close();
        ?>
        </div>
    </div>
</body>
</html>
