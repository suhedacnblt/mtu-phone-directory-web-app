<?php
header('Content-Type: application/json');

// Veritabanı bağlantısı
$conn = new mysqli('localhost', 'root', '', 'rehber');
if ($conn->connect_error) {
    die(json_encode(["error" => "Veritabanı bağlantı hatası"]));
}

// Fakülte ve Ünvan parametreleri alınır

$unvan = isset($_GET['unvan']) ? $_GET['unvan'] : '';

// Prepared statement ile güvenli sorgu
$query = "SELECT akademik_unvan, akademik_adsoyad, akademik_fakulte, akademik_bolum
          FROM akademik_personel
          WHERE akademik_unvan = ''";  // Tam eşleşme

$stmt = $conn->prepare($query);

// Parametreleri bağla
$unvan = "%$unvan%";
$stmt->bind_param("ss", $unvan);

// Sorguyu çalıştır
$stmt->execute();
$result = $stmt->get_result();
$data = [];

// Sonuçları JSON formatında döndür
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakülte ve Ünvan ile Arama</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Fakülte ve Ünvan ile Arama</h2>
    <!-- Sonuçların Gösterileceği Tablo -->
    <table id="sonucTablosu">
        <thead>
            <tr>
                <th>Ünvan</th>
                <th>Ad Soyad</th>
                <th>Fakülte</th>
                <th>Bölüm</th>
            </tr>
        </thead>
        <tbody id="tabloGovde">
            <!-- Dinamik veri buraya eklenecek -->
        </tbody>
    </table>

    <script>
        function ara() {
            const fakulte = document.getElementById('fakulte').value; // Fakülteyi al
            const unvan = document.getElementById('unvan').value; // Ünvanı al

            // API'ye istek gönder
            fetch(`adsoyad.php?fakulte=${encodeURIComponent(fakulte)}&unvan=${encodeURIComponent(unvan)}`)
                .then(response => response.json()) // JSON olarak yanıtı al
                .then(data => {
                    const tabloGovde = document.getElementById('tabloGovde');
                    tabloGovde.innerHTML = ""; // Önce tabloyu temizle

                    if (data.length > 0) {
                        data.forEach(personel => {
                            // Her bir satır için tabloya veri ekle
                            const row = `
                            <tr>
                                <td>${personel.akademik_unvan}</td>
                                <td>${personel.akademik_adsoyad}</td>
                                <td>${personel.akademik_fakulte}</td>
                                <td>${personel.akademik_bolum}</td>
                            </tr>
                        `;
                            tabloGovde.innerHTML += row;
                        });
                    } else {
                        tabloGovde.innerHTML = "<tr><td colspan='4'>Sonuç bulunamadı.</td></tr>";
                    }
                })
                .catch(error => {
                    console.error("Veri çekilirken hata oluştu: ", error);
                });
        }
    </script>
</body>

</html>