<?php
$nama_kelompok = "SnoopyFan";
$kelas = "XI RPL 7";

$anggota = [
    [
        "nama" => "Keyza Alvaro Faiq",
        "absen" => 14,
        "foto" => "varo.jpeg"
    ],
    [
        "nama" => "Keyza Nadine Kusuma Ramadani",
        "absen" => 15,
        "foto" => "keyza.jpeg"
    ],
    [
        "nama" => "Lanang Tegar Cahyo Islam",
        "absen" => 17,
        "foto" => "tegar.jpeg"
    ],
    [
        "nama" => "Shifa Zahra Novrisha",
        "absen" => 31,
        "foto" => "shifa.jpeg"
    ],
    [
        "nama" => "Talitha Alya Aurely",
        "absen" => 33,
        "foto" => "talitha.jpeg"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Web Kelompok <?= $nama_kelompok; ?></title>
    <style>
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top, #1e3c72, #0f2027);
            color: #fff;
        }

        .container {
            width: 92%;
            max-width: 1100px;
            margin: auto;
            padding: 50px 0;
        }

        h1 {
            text-align: center;
            font-size: 34px;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .kelas {
            text-align: center;
            color: #cfd8dc;
            margin-bottom: 50px;
            font-size: 15px;
        }

        .card {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 22px;
            margin-bottom: 28px;

            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            border-radius: 22px;
            border: 1px solid rgba(255,255,255,0.2);

            box-shadow: 0 20px 40px rgba(0,0,0,0.35);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 30px 60px rgba(0,0,0,0.45);
        }

        .card img {
            width: 125px;
            height: 165px;
            object-fit: cover;
            border-radius: 18px;
            border: 3px solid rgba(255,255,255,0.35);
        }

        .biodata p {
            margin: 8px 0;
            font-size: 16px;
            color: #e3f2fd;
        }

        .biodata strong {
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .footer {
            text-align: center;
            margin-top: 70px;
            font-size: 13px;
            color: #b0bec5;
        }

        @media (max-width: 600px) {
            .card {
                flex-direction: column;
                text-align: center;
            }

            .card img {
                width: 140px;
                height: 180px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Kelompok <?= $nama_kelompok; ?></h1>
    <div class="kelas">Kelas <?= $kelas; ?></div>

    <?php foreach ($anggota as $a): ?>
        <div class="card">
            <img src="images/<?= $a['foto']; ?>" alt="<?= $a['nama']; ?>">
            <div class="biodata">
                <p><strong>Nama:</strong> <?= $a['nama']; ?></p>
                <p><strong>No Absen:</strong> <?= $a['absen']; ?></p>
                <p><strong>Kelas:</strong> <?= $kelas; ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="footer">
        Praktikum Web Server Dinamis PHP • <?= date("Y"); ?>
    </div>
</div>

</body>
</html>
