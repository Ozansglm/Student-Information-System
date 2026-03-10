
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
            <img src="tr_logo.png" alt="usak_uni_logo" width="200" class="uni_logo">
            <p class="proje_ad">Projenin Adı:</p>
            <p class="proje_ad_isim">Öğrenci Bİlgi Sistemi(ÖBS)</p>
            <p class="ad_bigi">Ad:</p>
            <p class="ad_bilgi_isim">Ozan</p>
            <p class="soyad_bilgi">Soyad:</p>
            <p class="soyad_bilgi_isim">Sağlam</p>
            <p class="no_bilgi">Okul No:</p>
            <p class="no_bilgiisim">235501037</p>
    </div>
</body>
