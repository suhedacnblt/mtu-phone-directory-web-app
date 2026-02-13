<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTÜ | Telefon Rehberi</title>
    <link rel="stylesheet" href="connection.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <header class="header">
        <div class="header-content">
            <a href="tel:04228461265" class="header-link">
                <i class="fas fa-phone"></i> 0(422)8461265
            </a>
            <a href="mailto:basinyayin@erciyes.edu.tr" class="header-link">
                <i class="fas fa-envelope"></i> oidb@ozal.edu.tr
            </a>
            <div class="social-icons">
                <a href="https://www.facebook.com/malatyaturgutozaledu/?locale=tr_TR" target="_blank"><i
                        class="fab fa-facebook"></i></a>
                <a href="https://x.com/MTU_ozaledu?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"
                    target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/malatyaturgutozaledu/" target="_blank"><i
                        class="fab fa-instagram"></i></a>
                <a href="https://tr.linkedin.com/school/malatya-turgut-ozal-universitesi/" target="_blank"><i
                        class="fab fa-linkedin"></i></a>
                <a href="https://www.youtube.com/channel/UC1vdFuS3OMIn5jwOIUyAdKQ" target="_blank"><i
                        class="fab fa-youtube"></i></a>

            </div>

        </div>
    </header>
    <header>
        <nav>
            <ul class="nav-bar">
                <li class="logo"><a href="home.html"> <img src="images/logo.png" alt=""></a></li>
                <input type="checkbox" id="check">
                <span class="menu">
                    <li><a href="home.html">ANA SAYFA</a></li>
                    <li><a href="santral.html">SANTRAL</a></li>
                    <li><a href="epostafax.html">E-POSTA FAX </a></li>
                    <li><a href="kampustelefon.html">KAMPÜS TELEFON</a></li>
                    <li><a href="malatyatelefon.html">MALATYA TELEFON</a></li>
                    <li class="menu-search-bar">
                        <input type="text" placeholder="   Akademik-İdari Personel, Birim Adı?">
                        <button>Arama</button>
                    </li>
                    <label for="check" class="close-menu"><i class="fas fa-times"></i></label>
                </span>
                <label for="check" class="open-menu"><i class="fas fa-bars"></i></label>
            </ul>
        </nav>
    </header><?php
                if (isset($_POST['kayit'])) {
                    // Veritabanı bağlantısı
                    $baglanti = new PDO("mysql:host=localhost;dbname=rehber", "root", "");

                    // Formdan gelen verileri al
                    $adsoyad = $_POST['adsoyad'];
                    $email = $_POST['email'];
                    $sifre = $_POST['sifre'];

                    // Şifreyi hash'leme (güvenlik için)
                    $hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);

                    // Admin kaydını veritabanına ekleme
                    $stmt = $baglanti->prepare("INSERT INTO admin (admin_adsoyad, admin_email, admin_sifre) VALUES (:adsoyad, :email, :sifre)");
                    $stmt->execute([':adsoyad' => $adsoyad, ':email' => $email, ':sifre' => $hashed_sifre]);

                    echo "Kayıt başarılı!";
                    // Kayıt başarılı olduktan sonra login sayfasına yönlendirme
                    header("Location: login.php");
                    exit(); // Yönlendirme sonrası scriptin devam etmesini engellemek için exit ekliyoruz
                }

                ?>

    <form action="" method="POST">
        <input type="text" name="adsoyad" placeholder="Ad Soyad" required />
        <input type="email" name="email" placeholder="E-posta" required />
        <input type="password" name="sifre" placeholder="Şifre" required />
        <button type="submit" name="kayit">Kaydı Tamamla</button>
    </form>

    <style>
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="email"]:focus {
            border-color: #262f59;
            outline: none;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        input[type="password"]:focus {
            border-color: #262f59;
            outline: none;
        }
    </style>

</body>

</html>