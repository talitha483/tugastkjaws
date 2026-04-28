<?php
$nama_kelompok = "SnoopyFan";
$kelas = "XI RPL 7";

$anggota = [
    ["nama" => "Keyza Alvaro Faiq", "absen" => 14, "foto" => "varo.jpeg"],
    ["nama" => "Keyza Nadine Kusuma Ramadani", "absen" => 15, "foto" => "keyza.jpeg"],
    ["nama" => "Lanang Tegar Cahyo Islam", "absen" => 17, "foto" => "tegar.jpeg"],
    ["nama" => "Shifa Zahra Novrisha", "absen" => 31, "foto" => "shifa.jpeg"],
    ["nama" => "Talitha Alya Aurely", "absen" => 33, "foto" => "talitha.jpeg"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Web Kelompok <?= $nama_kelompok; ?></title>

<style>
:root{
    --primary:#7b6ccf;
    --soft:#f5f3ff;
    --card:#ffffff;
    --border:#e1dcfa;
    --text:#2e2e2e;
}

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family: "Segoe UI", Arial, sans-serif;
    background:var(--soft);
    color:var(--text);
}

.container{
    max-width:820px;
    margin:auto;
    padding:30px 20px;
}

/* ===== HEADER ===== */
.header{
    text-align:center;
    padding-bottom:20px;
    margin-bottom:30px;
    border-bottom:2px solid var(--border);
}

.header h1{
    margin:0;
    font-size:30px;
    color:var(--primary);
    letter-spacing:0.5px;
}

.header p{
    margin-top:6px;
    font-size:14px;
    color:#666;
}

/* ===== CARD ===== */
.card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:14px;
    padding:16px 18px;
    margin-bottom:18px;
    display:flex;
    align-items:center;
    position:relative;
}

/* accent line */
.card::before{
    content:"";
    width:5px;
    height:100%;
    background:var(--primary);
    border-radius:14px 0 0 14px;
    position:absolute;
    left:0;
    top:0;
}

.card img{
    width:105px;
    height:135px;
    object-fit:cover;
    border-radius:10px;
    margin-left:10px;
    margin-right:18px;
    border:2px solid var(--border);
    background:#fff;
}

/* ===== BIODATA ===== */
.biodata h3{
    margin:0;
    font-size:17px;
    color:var(--primary);
}

.divider{
    width:40px;
    height:3px;
    background:var(--primary);
    border-radius:2px;
    margin:6px 0 10px;
}

.biodata p{
    margin:4px 0;
    font-size:14px;
}

/* ===== FOOTER ===== */
.footer{
    text-align:center;
    margin-top:36px;
    font-size:13px;
    color:#777;
    border-top:1px solid var(--border);
    padding-top:16px;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Kelompok <?= $nama_kelompok; ?></h1>
        <p>Pemrograman Web • Kelas <?= $kelas; ?></p>
    </div>

    <?php foreach ($anggota as $a): ?>
    <div class="card">
        <img src="images/<?= $a['foto']; ?>" alt="<?= $a['nama']; ?>">
        <div class="biodata">
            <h3><?= $a['nama']; ?></h3>
            <div class="divider"></div>
            <p>No Absen : <?= $a['absen']; ?></p>
            <p>Kelas : <?= $kelas; ?></p>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="footer">
        Praktikum Web Server Dinamis PHP • <?= date("Y"); ?>
    </div>

</div>

</body>
</html>
