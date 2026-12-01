
<?php
// Membaca data dari file JSON
$file = __DIR__ . '/data/riwayat.json';

$dataMahasiswa = [];

if (file_exists($file)) {
    $isi = file_get_contents($file);
    $dataMahasiswa = json_decode($isi, true) ?? [];
}

$total = count($dataMahasiswa);
$totalNilai = 0;
$nilaiTertinggi = null;
$nilaiTerendah = null;
$totalLulus = 0;
$totalTidakLulus = 0;

$distribusi = [
    'A' => 0,
    'B' => 0,
    'C' => 0,
    'D' => 0,
    'E' => 0
];

foreach ($dataMahasiswa as $mahasiswa) {
    $nilai = (float)($mahasiswa['nilai_akhir'] ?? 0);

    $totalNilai += $nilai;

    if ($nilaiTertinggi === null || $nilai > $nilaiTertinggi) {
        $nilaiTertinggi = $nilai;
    }

    if ($nilaiTerendah === null || $nilai < $nilaiTerendah) {
        $nilaiTerendah = $nilai;
    }

    $huruf = strtoupper($mahasiswa['nilai_huruf'] ?? '');

    if (isset($distribusi[$huruf])) {
        $distribusi[$huruf]++;
    }

    $status = strtoupper(
        $mahasiswa['keterangan'] ?? $mahasiswa['status'] ?? ''
    );

    if ($status === 'LULUS') {
        $totalLulus++;
    } elseif ($status === 'TIDAK LULUS') {
        $totalTidakLulus++;
    }
}

$rataRata = $total > 0 ? $totalNilai / $total : 0;
$nilaiTertinggi = $nilaiTertinggi ?? 0;
$nilaiTerendah = $nilaiTerendah ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Nilai Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 30px 15px;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
        }

        .card {
            padding: 23px;
            background: #f5f6ff;
            border-left: 5px solid #667eea;
            border-radius: 12px;
            text-align: center;
        }

        .card h3 {
            color: #666;
            font-size: 15px;
            margin: 0 0 12px;
        }

        .angka {
            font-size: 29px;
            font-weight: bold;
            color: #667eea;
        }

        .bagian {
            margin-top: 35px;
        }

        .bagian h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .baris {
            margin-bottom: 17px;
        }

        .label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 7px;
            color: #444;
        }

        .bar-bg {
            height: 13px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .bar {
            height: 100%;
            background: #667eea;
            border-radius: 20px;
        }

        .tombol {
            display: inline-block;
            padding: 11px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 25px;
        }

        .tombol:hover {
            background: #5366ce;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Statistik Nilai Mahasiswa</h1>
    <p class="subtitle">Ringkasan hasil perhitungan nilai mahasiswa</p>

    <div class="grid">

        <div class="card">
            <h3>Total Mahasiswa</h3>
            <div class="angka"><?= $total ?></div>
        </div>

        <div class="card">
            <h3>Rata-rata Nilai</h3>
            <div class="angka"><?= number_format($rataRata, 2) ?></div>
        </div>

        <div class="card">
            <h3>Nilai Tertinggi</h3>
            <div class="angka"><?= number_format($nilaiTertinggi, 2) ?></div>
        </div>

        <div class="card">
            <h3>Nilai Terendah</h3>
            <div class="angka"><?= number_format($nilaiTerendah, 2) ?></div>
        </div>

        <div class="card">
            <h3>Mahasiswa Lulus</h3>
            <div class="angka"><?= $totalLulus ?></div>
        </div>

        <div class="card">
            <h3>Tidak Lulus</h3>
            <div class="angka"><?= $totalTidakLulus ?></div>
        </div>

    </div>

    <div class="bagian">
        <h2>Distribusi Nilai Huruf</h2>

        <?php foreach ($distribusi as $huruf => $jumlah): ?>
            <?php
            $persentase = $total > 0 ? ($jumlah / $total) * 100 : 0;
            ?>
            <div class="baris">
                <div class="label">
                    <strong>Nilai <?= $huruf ?></strong>
                    <span><?= $jumlah ?> mahasiswa (<?= number_format($persentase, 1) ?>%)</span>
                </div>

                <div class="bar-bg">
                    <div class="bar" style="width: <?= $persentase ?>%"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <a href="index.php" class="tombol">Kembali ke Kalkulator</a>
    <a href="riwayat.php" class="tombol">Lihat Riwayat</a>

</div>

</body>
</html>

