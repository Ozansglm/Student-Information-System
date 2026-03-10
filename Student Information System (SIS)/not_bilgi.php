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
    <h2 class="sinif-ogrencileri-baslik">Notların</h2>
    <table class="ogrenci-tablosu">
        <tr>
            <th>Ders</th>
            <th>Not 1</th>
            <th>Not 2</th>
            <th>Sözlü 1</th>
            <th>Sözlü 2</th>
            <th>Ortalama</th>
            <th>Durum</th>
        </tr>
        <?php
        // Veritabanı bağlantısını dahil et
        include("veritabani_baglanti.php");

        // Giriş yapan öğrencinin bilgilerini al
        session_start();
        $ogrenci_no = $_SESSION['ogrenci_no']; // Öğrenci no oturumdan alınır

        // Genel ortalama hesaplama için toplam değerler
        $toplamOrtalama = 0;
        $dersSayisi = 0;

        // Öğrencinin sınıfını al
        $sqlOgrenci = "SELECT sinif FROM ogrenciler WHERE ogrenci_no = ?";
        $stmtOgrenci = $conn->prepare($sqlOgrenci);
        $stmtOgrenci->bind_param("s", $ogrenci_no);
        $stmtOgrenci->execute();
        $resultOgrenci = $stmtOgrenci->get_result();

        if ($rowOgrenci = $resultOgrenci->fetch_assoc()) {
            $sinif = $rowOgrenci['sinif'];

            // Sınıfa atanmış dersleri al
            $sqlDersler = "SELECT ders FROM ogretmen_sınıf_atama WHERE sınıf = ?";
            $stmtDersler = $conn->prepare($sqlDersler);
            $stmtDersler->bind_param("s", $sinif);
            $stmtDersler->execute();
            $resultDersler = $stmtDersler->get_result();

            while ($rowDers = $resultDersler->fetch_assoc()) {
                $ders = $rowDers['ders'];

                // Öğrencinin bu derse ait notlarını al
                $sqlNotlar = "SELECT not1, not2, sozlu1, sozlu2, ((not1 + not2 + sozlu1 + sozlu2) / 4) AS ortalama 
                              FROM not_giris 
                              WHERE ogrenci_no = ? AND ders = ?";
                $stmtNotlar = $conn->prepare($sqlNotlar);
                $stmtNotlar->bind_param("ss", $ogrenci_no, $ders);
                $stmtNotlar->execute();
                $resultNotlar = $stmtNotlar->get_result();

                if ($rowNotlar = $resultNotlar->fetch_assoc()) {
                    $ortalama = $rowNotlar['ortalama'];
                    $durum = $ortalama >= 50 ? "<span style='color: green; font-weight: bold;'>Geçti</span>" : "<span style='color: red; font-weight: bold;'>Kaldı</span>";
                    
                    // Genel ortalama hesaplaması
                    $toplamOrtalama += $ortalama;
                    $dersSayisi++;

                    echo "<tr>
                            <td>{$ders}</td>
                            <td>{$rowNotlar['not1']}</td>
                            <td>{$rowNotlar['not2']}</td>
                            <td>{$rowNotlar['sozlu1']}</td>
                            <td>{$rowNotlar['sozlu2']}</td>
                            <td>" . number_format($ortalama, 2) . "</td>
                            <td>{$durum}</td>
                          </tr>";
                } else {
                    echo "<tr>
                            <td>{$ders}</td>
                            <td colspan='6'>Not bilgisi bulunamadı.</td>
                          </tr>";
                }
            }
        } else {
            echo "<tr><td colspan='7'>Öğrenci bilgisi bulunamadı.</td></tr>";
        }

        // Genel ortalama hesapla
        $genelOrtalama = $dersSayisi > 0 ? $toplamOrtalama / $dersSayisi : 0;
        $genelDurum = $genelOrtalama >= 50 ? "<span style='color: green; font-weight: bold;'>Geçti</span>" : "<span style='color: red; font-weight: bold;'>Kaldı</span>";
        ?>
    </table>

    <!-- Genel Ortalama Gösterimi -->
    <div class="genel-ortalama" style="position: fixed; bottom: 10px; right: 10px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9; border-radius: 5px;">
        <strong>Genel Ortalama:</strong> <?php echo number_format($genelOrtalama, 2); ?> <br>
        <strong>Durum:</strong> <?php echo $genelDurum; ?>
    </div>
</div>

</body>
</html>
