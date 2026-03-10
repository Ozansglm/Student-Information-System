<?php  

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$ogrenci_no = $_POST['ogretmen_no'] ?? '';
$ad = $_POST['ad'] ?? '';
$soyad = $_POST['soyad'] ?? '';
$sifre = $_POST['sifre'] ?? '';
$sifre_tekrar = $_POST['sifre_tekrar'] ?? '';

$hata_mesaji = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($sifre !== $sifre_tekrar) {
        $hata_mesaji = "Şifre eşleşmiyor, lütfen tekrar deneyiniz";
    } else {
        $sql_ogrenci_kontrol = "SELECT * FROM ogretmen WHERE ogretmen_no  = '$ogrenci_no'";
        $result = $conn->query($sql_ogrenci_kontrol);

        if ($result->num_rows > 0) {

            $sql_kayit_kontrol = "SELECT * FROM kayıt_öğretmen WHERE ogretmen_no  = '$ogrenci_no'";
            $result_kayit_kontrol = $conn->query($sql_kayit_kontrol);

            if ($result_kayit_kontrol->num_rows > 0) {
                $hata_mesaji = "Bu öğretmen zaten kayıtlı";
            } else {

                $hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);

                $sql_insert = "INSERT INTO kayıt_öğretmen (ogretmen_no , ad, soyad, sifre) VALUES ('$ogrenci_no', '$ad', '$soyad', '$hashed_sifre')";

                if ($conn->query($sql_insert) === TRUE) {
                    echo "Kayıt başarılı!";
                } else {
                    $hata_mesaji = "Hata: " . $conn->error;
                }
            }
        } else {
            $hata_mesaji = "Bu öğretmen numarası mevcut değil.";
        }
    }
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Öğrenci Bilgi Sistemi (ÖBS)</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="Başlik">
        <div class="logo">
            <a href="ana.html"><img src="logo.png" alt="logo" width="70"></a>
        </div>
        <div class="Başlik_isim">Öğrenci Bilgi Sistemi(ÖBS)</div>
    </div>
    <div class="Kutu_Giris">
        <div class="Giriş_kutu">
            <form  method="post">
                <input type="text" name="ogretmen_no" id="ogretmen_no" class="isim_giris_k" placeholder="Öğretmen İD" required>
                <input type="text" name="ad" id="ad"  class="isim_giris_k" placeholder="Ad" required required>
                <input type="text" name="soyad" id="soyad"  class="isim_giris_k" placeholder="Soyad" required>
                <input type="password" name="sifre" id="sifre"  class="isim_giris_k" placeholder="Şifre" required>
                <input type="password" name="sifre_tekrar" id="sifre_tekrar"  class="isim_giris_k" placeholder="Tekrar şifre" required>
                <button type="submit" class="buton">Kayıt ol</button>
            </form>
            <?php
                // Hata mesajını kontrol et ve göster
                if (!empty($hata_mesaji)) {
                    echo "<div class='hata_mesaji'>$hata_mesaji</div>";
                }
            ?>
        </div>
    </div>

</body>
</html>