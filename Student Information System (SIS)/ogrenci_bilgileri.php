<?php
session_start();
include 'veritabani_baglanti.php';

// Kullanıcı adı ve şifre alınıyor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM kayitli_ogrenciler WHERE ogrenci_no = ? AND sifre = MD5(?)";
    $stmt = $conn->prepare($sql);

    // Hata kontrolü
    if (!$stmt) {
        die("Hazırlama hatası: " . $conn->error);
    }

    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['ogrenci_no'] = $user['ogrenci_no'];
        header("Location: Admin_Sayfa.php");
    } else {
        echo "Geçersiz kullanıcı adı veya şifre.";
    }
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'veritabani_baglanti.php';

if (!isset($_SESSION['ogrenci_no'])) {
    header("Location: öğrenci_giris.php");
    exit();
}

$ogretmen_no = $_SESSION['ogrenci_no'];


$sql = "SELECT ogrenci_no, ad, soyad, email, adres, sinif FROM ogrenciler WHERE ogrenci_no = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Sorgu hazırlanamıyor: " . $conn->error);
}

$stmt->bind_param("s", $ogretmen_no);
$stmt->execute();
$result = $stmt->get_result();

$ogretmen = $result->fetch_assoc();

$stmt->close();
$conn->close();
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
    <div class="admin_bilgi">
                <div class="ad_div">
                    <p class="adll">Ad:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['ad']); ?></p>
                </div>
                <div class="soyad_div">
                    <p class="adll">Soyad:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['soyad']); ?></p>
                </div>
                <div class="no_div">
                    <p class="adll">No:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['ogrenci_no']); ?></p>
                </div>
                <div class="rol_div">
                    <p class="adll" >Sınıf:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['sinif']); ?></p>
                </div>
                <div class="mail_div">
                    <p class="adll" >Mail:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['email']); ?></p>
                </div>
                <div class="adres_div">
                    <p class="adll" >Adres:</p>
                    <p class="adl"><?php echo htmlspecialchars($ogretmen['adres']); ?></p>
                </div>

                <button  class="Admin_Düzenle_Bilgi" onclick="window.location.href='ogrenci_bilgi_düzenleme.php'" ><i class="fa-solid fa-pen"></i></button>
        </div>
    </div>

</body>
</html>

