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



                try {
                    $baglanti = new PDO("mysql:host=localhost;dbname=rehber;charset=utf8", "root", "");
                    $baglanti->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    die("Veritabanı bağlantı hatası: " . $e->getMessage());
                }
                ?>




    <form action="" method="post">
        <input type="text" placeholder="ad soyad" name="adi" />
        <input type="text" placeholder="mail" name="mail" />
        <input type="text" placeholder="sifre" name="sifre" />
        <button type="submit" name="kayit">kayıt ekle</button>
    </form>

    <?php
    if (isset($_GET['sil_id'])) {
        $basari = $baglanti->query("delete from admin where id=" . $_GET['sil_id']);
        if ($basari) {
            echo "İşlem Başarılı";
        }
    }
    ?> <?php
        if (isset($_POST['kayit'])) {
            $ad = $_POST['adi'];
            $mail = $_POST['mail'];
            $sifre = $_POST['sifre'];

            $basari = $baglanti->query("insert into admin set admin_adsoyad='$ad', admin_email='$mail', admin_sifre='$sifre'");
            if ($basari) {
                echo "Kayıt Başarılı<br>";
            } else {
                echo "Kayıt Başarısız<br>";
            }
            header("Location: home.html");
            exit(); // Yönlendirme sonrası scriptin devam etmesini engellemek için exit ekliyoruz
        }

        $kayitlar = $baglanti->query("select * from admin")->fetchAll(PDO::FETCH_ASSOC);
        ?>

    <table border="1" width="500">
        <tr>
            <th>ADI</th>
            <th>E-POSTA</th>
            <th>ŞİFRE</th>
            <th>[SİL!!!]</th>
        </tr>
        <?php foreach ($kayitlar as $kayit): ?>
            <tr>
                <td><?= $kayit['admin_adsoyad'] ?></td>
                <td><?= $kayit['admin_email'] ?></td>
                <td><?= $kayit['admin_sifre'] ?></td>
                <td>
                    <a href="?sil_id=<?= $kayit['id'] ?>">Sil</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <style>
        table {
            width: 50%;
            margin: 50px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #262f59;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        /* Silme butonu stili */
        a {
            color: #262f59;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #262f59;
            text-decoration: underline;
        }
    </style>