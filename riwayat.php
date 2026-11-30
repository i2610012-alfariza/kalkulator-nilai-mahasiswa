
<?php
// Membaca data riwayat dari file JSON
$file = __DIR__ . '/data/riwayat.json';

$riwayat = [];

if (file_exists($file)) {
    $isi = file_get_contents($file);
    $riwayat = json_decode($isi, true) ?? [];
}

// Urutkan data terbaru di bagian atas
$riwayat = array_reverse($riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Nilai Mahasiswa</title>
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
            max-width: 1100px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 13px 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #667eea;
            color: white;
        }

        tr:hover {
            background: #f4f5ff;
        }

        .lulus {
            color: #16803c;
            font-weight: bold;
        }

        .tidak-lulus {
            color: #dc3545;
            font-weight: bold;
        }

        .kosong {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .tombol {
            display: inline-block;
            padding: 11px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }

        .tombol:hover {
            background: #5366ce;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Riwayat Nilai Mahasiswa</h1>
    <p class="subtitle">Daftar hasil perhitungan nilai mahasiswa</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                    <th>Nilai Huruf</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($riwayat)): ?>
                    <?php foreach ($riwayat as $index => $data): ?>
                        <?php
                        $status = strtoupper($data['keterangan'] ?? $data['status'] ?? '-');
                        $kelas = ($status === 'LULUS') ? 'lulus' : 'tidak-lulus';
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($data['nama'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($data['nim'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($data['tugas'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($data['uts'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($data['uas'] ?? '-') ?></td>
                            <td>
                                <?= isset($data['nilai_akhir'])
                                    ? number_format((float)$data['nilai_akhir'], 2)
                                    : '-' ?>
                            </td>
                            <td><?= htmlspecialchars($data['nilai_huruf'] ?? '-') ?></td>
                            <td class="<?= $kelas ?>">
                                <?= htmlspecialchars($status) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="kosong">
                            Belum ada riwayat perhitungan nilai mahasiswa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="tombol">Kembali ke Kalkulator</a>
    <a href="statistik.php" class="tombol">Lihat Statistik</a>

</div>

</body>
</html>

