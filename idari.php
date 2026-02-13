<?php
// Veritabanı bağlantısı
$conn = new mysqli('localhost', 'root', '', 'rehber');

// Bağlantı kontrolü
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// Harf parametresi alınır
$harf = isset($_GET['harf']) ? $_GET['harf'] : '';

// Sadece akademik_adsoyad alanında harfe göre arama yapılır
$query = "SELECT * FROM idari_personel WHERE idaripersonel_adsoyad LIKE '$harf%'";
$result = $conn->query($query);

// Sonuçları al
$veri = [];
while ($row = $result->fetch_assoc()) {
    $veri[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTÜ | Telefon Rehberi</title>
    <link rel="stylesheet" href="sytle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="script.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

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
            <div id="adsoyadarama" class="tab-content">
                <form method="GET" action="adsoyad.php">
                    <label for="adsoyad"></label>
                    <input type="text" id="adsoyad" name="adsoyad" placeholder="Ad Soyad Giriniz" value="">
                    <button type="submit">ARAMA</button>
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
    </header>
    <div class="image-container">
        <img src="images/alfabetikarama.png" alt="Fotoğraf">
        <div class="text-overlay">Akademik Personel Harf Listesi</div>
    </div>

    <table id="akademikTablo" class="display">
        <thead>
            <tr>
                <th>Ünvan</th>
                <th>Ad Soyad</th>
                <th>Birim</th>
                <th>Alt Birim</th>
                <th>Dahili</th>

            </tr>
        </thead>
        <tbody>
            <?php
            // Veritabanı bağlantısı
            $conn = new mysqli('localhost', 'root', '', 'rehber');

            // Bağlantı kontrolü
            if ($conn->connect_error) {
                die("Bağlantı hatası: " . $conn->connect_error);
            }

            // Harf parametresi alınır
            $birim = isset($_GET['birim']) ? $_GET['birim'] : '';

            // Sadece akademik_adsoyad alanında harfe göre arama yapılır
            $query = "SELECT * FROM idari_personel WHERE idaripersonel_adsoyad LIKE '$birim%'";
            $result = $conn->query($query);

            // Eğer veri varsa tabloyu doldur
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['idaripersonel_unvan']}</td>
                            <td>{$row['idaripersonel_adsoyad']}</td>
                            <td>{$row['idaripersonel_birim']}</td>
                            <td>{$row['idaripersonel_altbirim']}</td>
                            <td>{$row['idaripersonel_dahili']}</td>
                           
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Sonuç bulunamadı.</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            $('#akademikTablo').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.11.5/i18n/Turkish.json"
                }
            });
        });
    </script>
    <style>
        .dataTables_wrapper {
            width: 80%;
            margin: 0 auto;
        }

        .dataTables_length,
        .dataTables_filter {
            display: inline-block;
            margin: 10px 0;
        }

        .dataTables_filter {
            float: right;
        }

        table.dataTable {
            width: 100%;
            margin-top: 20px;
        }

        table.dataTable thead th {
            background-color: #262f59;
            color: white;
            text-align: center;
            padding: 10px;
        }

        .dataTables_paginate {
            text-align: center;
            margin-top: 10px;
        }

        /* Görsellerin üstündeki yazı */
        .image-container {
            position: relative;
            width: 100%;
            height: auto;
        }

        img {
            height: auto;
            width: 100%;
        }

        .text-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 40px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
            text-align: center;
        }

        /* Responsive Düzenlemeler */
        @media (max-width: 768px) {
            .dataTables_wrapper {
                width: 95%;
                /* Küçük ekranlarda daha geniş görünmesi için */
            }

            .dataTables_filter {
                float: none;
                text-align: center;
                margin-top: 10px;
            }

            table.dataTable thead th {
                font-size: 14px;
                /* Küçük ekranlarda başlık fontunu küçült */
                padding: 8px;
            }

            .text-overlay {
                font-size: 30px;
                /* Küçük ekranlar için yazı boyutunu küçült */
            }
        }

        @media (max-width: 480px) {
            .text-overlay {
                font-size: 24px;
                /* Çok küçük ekranlar için yazıyı daha da küçült */
            }

            table.dataTable thead th {
                font-size: 12px;
                /* Başlık fontunu daha da küçült */
            }

            .dataTables_wrapper {
                width: 100%;
                /* Daha küçük ekranlarda tamamen genişlik kullan */
            }
        }
    </style>
    <div class="footer-img">
        <img src="images/footer1.png" alt="">
    </div>
    <footer>
        <div class="footer-container">
            <p>2018 - 2024 © Malatya Turgut Özal Üniversitesi Bilgi İşlem Daire Başkanlığı</p>
            <div class="social-icons">
                <a href="#" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </footer>
</body>

</html>