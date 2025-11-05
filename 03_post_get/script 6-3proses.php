<html>
<head>
    <title>Menghitung Selisih Dua Waktu</title>
</head>
<body>
<h1>Menghitung Selisih Dua Waktu</h1>

<?php
// Ambil input dari form
$jam1   = $_POST['jam1'];
$menit1 = $_POST['menit1'];
$detik1 = $_POST['detik1'];

$jam2   = $_POST['jam2'];
$menit2 = $_POST['menit2'];
$detik2 = $_POST['detik2'];

// Ubah semua ke total detik
$totalDetik1 = ($jam1 * 3600) + ($menit1 * 60) + $detik1;
$totalDetik2 = ($jam2 * 3600) + ($menit2 * 60) + $detik2;

// Hitung selisih total detik (gunakan abs agar hasil selalu positif)
$selisih = abs($totalDetik1 - $totalDetik2);

// Konversi kembali ke jam, menit, detik
$jam = floor($selisih / 3600);
$menit = floor(($selisih % 3600) / 60);
$detik = $selisih % 60;

// Tampilkan hasil
echo "<p>Selisih waktu adalah: <b>$jam jam, $menit menit, $detik detik</b></p>";
?>

</body>
</html>