<?php

require_once "functions.php";

// Mengambil data dari form
$nama = $_POST['nama'];
$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];

// Menghitung nilai akhir
$nilaiAkhir = hitungNilaiAkhir($tugas, $uts, $uas);

// Menentukan nilai huruf dan keterangan
$huruf = nilaiHuruf($nilaiAkhir);
$status = keterangan($nilaiAkhir);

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
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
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
            <td><?php echo $tugas; ?></td>
        </tr>

        <tr>
            <td>Nilai UTS</td>
            <td><?php echo $uts; ?></td>
        </tr>

        <tr>
            <td>Nilai UAS</td>
            <td><?php echo $uas; ?></td>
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

    <a href="index.php">Kembali</a>

</div>

</body>
</html>
