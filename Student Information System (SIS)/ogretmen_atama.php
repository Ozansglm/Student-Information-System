<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı Hatası: " . $conn->connect_error);
}

// Öğretmen silme işlemi
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sil_sql = "DELETE FROM ogretmen_sınıf_atama WHERE id = '$id'";
    if ($conn->query($sil_sql) === TRUE) {
        echo "Öğretmen başarıyla silindi.";
    } else {
        echo "Silme hatası: " . $conn->error;
    }
}

// Öğretmen sınıf atama işlemi
if (isset($_POST['ekle'])) {
    $ogretmen_no = $_POST['ogretmen_no'];
    $sinif = $_POST['siniff']; 
    $ders = $_POST['ders'];    
    $ad = $_POST['ad'];        
    $soyad = $_POST['soyad'];  
    
 
    $sql_ekle = "INSERT INTO ogretmen_sınıf_atama (sınıf, ders, ad, soyad, ogretmen_no) 
                 VALUES ('$sinif', '$ders', '$ad', '$soyad', '$ogretmen_no')";
                 
    if ($conn->query($sql_ekle) === TRUE) {
        echo "Öğretmen sınıf ataması başarıyla yapıldı.";
    } else {
        echo "Hata: " . $conn->error;
    }
}


$ders = isset($_POST['sinif']) ? $_POST['sinif'] : '';

$sql = "";
$result = null;
if ($ders) {
    $sql = "SELECT * FROM ogretmen WHERE ders = '$ders'";
    $result = $conn->query($sql);
}
// Sınıf seçimi ve öğrencilerin listelenmesi
$sinif = isset($_POST['siniff']) ? $_POST['siniff'] : '';

$sql = '';
if ($sinif) {
    // Seçilen sınıfa ait öğrencileri listeleme
    $sql = "SELECT * FROM sınıflar WHERE sınıf_adı = '$sinif'";
    $result = $conn->query($sql);
}

$ders_sorgu = "SELECT * FROM ogretmen_sınıf_atama ORDER BY ad";
$ders_sonuc = $conn->query($ders_sorgu);


// Öğretmen listeleme işlemi
$liste = isset($_POST['sinif']) ? $_POST['sinif'] : '';

$sql = "";
$result = null;
if ($ders) {
    $sql = "SELECT * FROM ogretmen WHERE ders = '$ders'";
    $result = $conn->query($sql);
}

$query = "SELECT * FROM ogretmen_sınıf_atama";  // Tüm öğretmenleri listele
$teacherResults = $conn->query($query);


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
        <form method="POST" class="sinif-seçim-form">
            <label class="sinif_label2" for="sinif">Ders Seçin:</label>
            <select name="sinif" id="sinif">
                <?php
                $sql = "SELECT ders_adı FROM dersler ORDER BY ders_adı ASC";
                $resultT = $conn->query($sql);

                if ($resultT->num_rows > 0) {
                    while ($row = $resultT->fetch_assoc()) {
                        echo "<option value='" . $row['ders_adı'] . "'>" . $row['ders_adı'] . "</option>";
                    }
                } else {
                    echo "<option value=''>Ders bulunamadı...</option>";
                }
                ?>
            </select>
            <button type="submit" class="sec-ogr-btn2">Listele</button>
        </form>

        <?php if ($ders && $result && $result->num_rows > 0): ?>
            <h2 class="sinif-ogrencileri-baslik"><?= $ders ?> Dersi Öğretmenleri</h2>
            <table class="ogrenci-tablosu">
                <thead>
                    <tr>
                        <th>Öğretmen No</th>
                        <th>Ad</th>
                        <th>Soyad</th>
                        <th>Sınıf</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['ogretmen_no'] ?></td>
                            <td><?= $row['ad'] ?></td>
                            <td><?= $row['soyad'] ?></td>
                            <td>
                                <form method="POST" class="sinif-seçim-formm">
                                    <label class="sinif_label2" for="siniff"></label>
                                    <select name="siniff" id="siniff">
                                        <?php
                                        $sql = "SELECT sınıf_adı FROM sınıflar ORDER BY sınıf_adı ASC";
                                        $resultT = $conn->query($sql);
                                        if ($resultT->num_rows > 0) {
                                            while ($row2 = $resultT->fetch_assoc()) {
                                                echo "<option value='" . $row2['sınıf_adı'] . "'>" . $row2['sınıf_adı'] . "</option>";
                                            }
                                        } else {
                                            echo "<option value=''>Hiç sınıf bulunamadı</option>";
                                        }
                                        ?>
                                    </select>
                            </td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="ogretmen_no" value="<?= $row['ogretmen_no'] ?>"> 
                                    <input type="hidden" name="ad" value="<?= $row['ad'] ?>"> 
                                    <input type="hidden" name="soyad" value="<?= $row['soyad'] ?>"> 
                                    <input type="hidden" name="ders" value="<?= $ders ?>"> 
                                    <button type="submit" name="ekle" class="sec-ogr-btn"><i class="fa-solid fa-plus"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="Liste">
    <?php if ($teacherResults && $teacherResults->num_rows > 0): ?>
        <table class="ogrenci-tablosu">
            <thead>
                <tr>
                    <th>Atama No</th>
                    <th>Ad</th>
                    <th>Soyad</th>
                    <th>Sınıf</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($teacher = $teacherResults->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($teacher['id']) ?></td> <!-- Öğretmen No -->
                        <td><?= htmlspecialchars($teacher['ad']) ?></td> <!-- Ad -->
                        <td><?= htmlspecialchars($teacher['soyad']) ?></td> <!-- Soyad -->
                        <td><?= htmlspecialchars($teacher['sınıf']) ?></td> <!-- Sınıf -->
                        <td>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($teacher['id']) ?>"> <!-- ID'yi gizli input ile gönder -->
                            <button type="submit" class="sec-ogr-btn"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Gösterilecek öğretmen bulunamadı.</p>
    <?php endif; ?>
</div>

</body>
</html>

