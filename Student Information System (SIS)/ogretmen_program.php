<?php 
session_start();
include 'veritabani_baglanti.php';

if(!isset($_SESSION['ogretmen_no'])){
    header("Location: ogretmen_giris.php");
    exit();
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
            <a href="Ögretmen_Sayfa.php"><img src="logo.png" alt="logo" width="70"></a>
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

    <h2 class="ogr-ekle-h2">Ders Programı</h2>
       <div class="program">
       <?php

if (!isset($_SESSION['ogretmen_no'])) {
    header("Location: ogretmen_giris.php");
    exit();
}

$ogretmen_no = $_SESSION['ogretmen_no'];

$sql = "SELECT dosya_yolu FROM ogretmen_ders_program WHERE ogretmen_no = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Sorgu hazırlanamadı: " . $conn->error);
}

$stmt->bind_param("s", $ogretmen_no);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '
        <div style="display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;">
            <img src="' . htmlspecialchars($row["dosya_yolu"]) . '" alt="Resim" style="width: 900px; height: 500px; margin: 10px;">
        </div>';
    }
} else {
    echo "Resim bulunamadı.";
}

$stmt->close();
$conn->close();
?>

       </div>
        
    </div>
    

</body>
</html>