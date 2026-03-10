<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "öğrenci_bilgi_sistemi";

// Bildirim mesajı değişkeni
$notification = "";

// Veritabanına bağlan
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// Admin ekleme işlemi
if (isset($_POST['ogrenci_ekle'])) {
    // POST verilerini al
    $kullanici_adi = $_POST['ad'];
    $isim = $_POST['soyad'];
    $sifre = md5($_POST['sifre']); // Şifreyi hashleyerek kaydet
    $rol = $_POST['adres'];
    $email = $_POST['email'];

    // Veritabanına güvenli ekleme işlemi
    $stmt = $conn->prepare("INSERT INTO admin_giriş (kullanıcı_adı, isim, şifre, rol, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $kullanici_adi, $isim, $sifre, $rol, $email); 
    if ($stmt->execute()) {
        $notification = "";
    } else {
        $notification = "Hata: " . $conn->error;
    }
    $stmt->close();
}

// Adminleri listele
$sql = "SELECT * FROM admin_giriş";
$result = $conn->query($sql);

// Admin silme işlemi
if (isset($_POST['sil'])) {
    $kullanici_adi = $_POST['kullanıcı_adı']; 
    $stmt = $conn->prepare("DELETE FROM admin_giriş WHERE kullanıcı_adı = ?");
    $stmt->bind_param("s", $kullanici_adi);
    if ($stmt->execute()) {
        $notification = "";
    } else {
        $notification = "Silme hatası: " . $conn->error;
    }
    $stmt->close();
}

// Bağlantıyı kapat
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
            <a href="Admin_Sayfa.php"><img src="logo.png" alt="logo" width="70"></a>
        </div>
        <div class="Başlik_isim">Öğrenci Bilgi Sistemi (ÖBS)</div>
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
        <!-- Bildirim mesajı -->
        <?php if ($notification != ""): ?>
            <div class="notification">
                <?php echo $notification; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="sec-form">
            <h2 class="ogr-ekle-h2">Admin Ekle</h2>
            
            <div>
                <label for="ad" class="sec-label">Kullanıcı Adı:</label>
                <input type="text" name="ad" required class="sec-labe" autocomplete="off" placeholder="Kullanıcı Adı">

                <label for="soyad" class="sec-label">İsim:</label>
                <input type="text" name="soyad" required class="sec-labe" autocomplete="off" placeholder="İsim">

                <label for="email" class="sec-label">E-posta:</label>
                <input type="email" name="email" required class="sec-labe" autocomplete="off" placeholder="E-posta">

                <label for="sifre" class="sec-label">Şifre:</label>
                <input type="password" name="sifre" required class="sec-labe" autocomplete="off" placeholder="Şifre">

                <label for="adres" class="sec-label">Rol:</label>
                <select name="adres" required class="sec-labe">
                    <option value="admin">Admin</option>
                    <option value="ogretmen">Admin 2</option>
                    <option value="ogretmen">Admin 3</option>
                </select>
                
                <button type="submit" name="ogrenci_ekle" class="sec-ogr-btn">Admin Ekle</button>
            </div>
        </form>  

        <h2 class="ogr-ekle-h2">Kayıtlı Adminler</h2>
        <table class="ogrenci-tablosu">
            <thead>
                <tr>
                    <th>Kullanıcı Adı</th>
                    <th>İsim</th>
                    <th>E-posta</th>
                    <th>Rol</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0) {
                    // Kullanıcıları listele
                    while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['kullanıcı_adı']; ?></td>
                            <td><?php echo $row['isim']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['rol']; ?></td>
                            <td >
                                <form method="POST" action="">
                                    <input type="hidden" name="kullanıcı_adı" value="<?= $row['kullanıcı_adı'] ?>">
                                    <button type="submit" name="sil" class="sec-ogr-btn"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="4">Hiçbir kullanıcı bulunamadı.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
