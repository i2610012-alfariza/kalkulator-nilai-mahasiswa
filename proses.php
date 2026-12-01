
<?php

require_once "functions.php";

// Mengambil data dari form
$nama = $_POST['nama'];
$nim = $_POST['nim'] ?? '-';
$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];

// Menghitung nilai akhir
$nilaiAkhir = hitungNilaiAkhir($tugas, $uts, $uas);

// Menentukan nilai huruf dan keterangan
$huruf = nilaiHuruf($nilaiAkhir);
$status = keterangan($nilaiAkhir);


// ======================================
// MENYIMPAN DATA KE RIWAYAT JSON
// ======================================

// Lokasi file JSON
$file = __DIR__ . '/data/riwayat.json';

// Membuat folder data jika belum tersedia
if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0775, true);
}

// Membaca riwayat sebelumnya
$riwayat = [];

if (file_exists($file)) {
    $isi = file_get_contents($file);
    $riwayat = json_decode($isi, true) ?? [];
}

// Menambahkan data mahasiswa baru
$riwayat[] = [
    'nama' => $nama,
    'nim' => $nim,
    'tugas' => $tugas,
    'uts' => $uts,
    'uas' => $uas,
    'nilai_akhir' => $nilaiAkhir,
    'nilai_huruf' => $huruf,
    'keterangan' => $status
];

// Menyimpan ke file JSON
file_put_contents(
    $file,
    json_encode($riwayat, JSON_PRETTY_PRINT),
    LOCK_EX
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Kalkulator Nilai Mahasiswa</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 30px;
        }

        .container {
            width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .lulus {
            color: green;
            font-weight: bold;
        }

        .tidak {
            color: red;
            font-weight: bold;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            background: #007bff;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>HASIL NILAI MAHASISWA</h2>

    <table>
        <tr>
            <td>Nama Mahasiswa</td>
            <td><?php echo htmlspecialchars($nama); ?></td>
        </tr>

        <tr>
            <td>Nilai Tugas</td>
            <td><?php echo htmlspecialchars($tugas); ?></td>
        </tr>

        <tr>
            <td>Nilai UTS</td>
            <td><?php echo htmlspecialchars($uts); ?></td>
        </tr>

        <tr>
            <td>Nilai UAS</td>
            <td><?php echo htmlspecialchars($uas); ?></td>
        </tr>

        <tr>
            <td>Nilai Akhir</td>
            <td>
                <b><?php echo number_format($nilaiAkhir, 2); ?></b>
            </td>
        </tr>

        <tr>
            <td>Nilai Huruf</td>
            <td><b><?php echo $huruf; ?></b></td>
        </tr>

        <tr>
            <td>Keterangan</td>
            <td class="<?php echo $status == 'LULUS' ? 'lulus' : 'tidak'; ?>">
                <?php echo $status; ?>
            </td>
        </tr>
    </table>

    <a href="index.php">Kembali ke Kalkulator</a>

    <a href="riwayat.php">Lihat Riwayat Mahasiswa</a>

    <a href="statistik.php">Lihat Statistik Nilai</a>

</div>

</body>
</html>
