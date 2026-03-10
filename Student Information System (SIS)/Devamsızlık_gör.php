<?php
session_start();
include 'veritabani_baglanti.php'; // Veritabanı bağlantısını içeren dosya

if (!isset($_SESSION['ogrenci_no'])) {
    header("Location: login.php");
    exit;
}

$ogrenci_no = $_SESSION['ogrenci_no'];

// Veritabanından devamsızlık bilgilerini çek
$sql = "SELECT tarih, gun FROM devamsizlik WHERE ogrenci_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ogrenci_no);
$stmt->execute();
$result = $stmt->get_result();

$gun_sayisi = 0; // Toplam devamsızlık gününü tutacak değişken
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
        <div class="devamsızlık_kutu">
            <h2 class="sinif-ogrencileri-baslik">Devamsızlık</h2>
            <table class="ogrenci-tablosu">
                <tr>
                    <th>Gün</th>
                    <th>Saat</th>
                </tr>
                <?php
                while ($row = $result->fetch_assoc()) {
                    $gun_sayisi += $row['gun'];
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['tarih']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['gun']) . "</td>";
                    echo "</tr>";
                }
                $stmt->close();
                $conn->close();
                ?>
            </table>

            <?php if ($gun_sayisi >= 50): ?>
            <div class="uyari">
                <p style="color: red; font-weight: bold;">Kırmızı Kart: Devamsızlık sınırını aştınız!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
