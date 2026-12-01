
<?php
// Menginisialisasi variabel
$nama = "";
$nim = "";
$tugas = "";
$uts = "";
$uas = "";

$nilai_akhir = null;
$nilai_huruf = "";
$keterangan = "";

// Memproses perhitungan nilai
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = htmlspecialchars($_POST["nama"]);
    $nim = htmlspecialchars($_POST["nim"]);

    $tugas = (float) $_POST["tugas"];
    $uts = (float) $_POST["uts"];
    $uas = (float) $_POST["uas"];

    // Menghitung nilai akhir
    $nilai_akhir = ($tugas * 0.30) +
                   ($uts * 0.30) +
                   ($uas * 0.40);

    // Menentukan nilai huruf
    if ($nilai_akhir >= 85) {
        $nilai_huruf = "A";
    } elseif ($nilai_akhir >= 75) {
        $nilai_huruf = "B";
    } elseif ($nilai_akhir >= 65) {
        $nilai_huruf = "C";
    } elseif ($nilai_akhir >= 50) {
        $nilai_huruf = "D";
    } else {
        $nilai_huruf = "E";
    }

    // Menentukan keterangan
    if ($nilai_akhir >= 65) {
        $keterangan = "LULUS";
    } else {
        $keterangan = "TIDAK LULUS";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kalkulator Nilai Mahasiswa</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

    <div class="container">

        <h1>Kalkulator Nilai Mahasiswa</h1>

        <p class="subtitle">
            Program Perhitungan Nilai Akhir Mahasiswa
        </p>

        <form method="POST" action="">

            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama mahasiswa"
                    value="<?php echo $nama; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nomor Induk Mahasiswa (NIM)</label>
                <input
                    type="text"
                    name="nim"
                    placeholder="Masukkan NIM"
                    value="<?php echo $nim; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nilai Tugas (30%)</label>
                <input
                    type="number"
                    name="tugas"
                    min="0"
                    max="100"
                    step="0.01"
                    placeholder="Masukkan nilai tugas"
                    value="<?php echo $tugas; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nilai UTS (30%)</label>
                <input
                    type="number"
                    name="uts"
                    min="0"
                    max="100"
                    step="0.01"
                    placeholder="Masukkan nilai UTS"
                    value="<?php echo $uts; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nilai UAS (40%)</label>
                <input
                    type="number"
                    name="uas"
                    min="0"
                    max="100"
                    step="0.01"
                    placeholder="Masukkan nilai UAS"
                    value="<?php echo $uas; ?>"
                    required
                >
            </div>

            <button type="submit" name="hitung">
                Hitung Nilai
            </button>

            <button type="button" class="reset" onclick="window.location.href='index.php'">
                Reset
            </button>
            
        </form>

        <?php if ($nilai_akhir !== null): ?>

            <div class="hasil">

                <h2>Hasil Perhitungan Nilai</h2>

                <table>
                    <tr>
                        <td>Nama Mahasiswa</td>
                        <td><?php echo $nama; ?></td>
                    </tr>

                    <tr>
                        <td>NIM</td>
                        <td><?php echo $nim; ?></td>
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
                            <strong>
                                <?php echo number_format($nilai_akhir, 2); ?>
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <td>Nilai Huruf</td>
                        <td><?php echo $nilai_huruf; ?></td>
                    </tr>

                    <tr>
                        <td>Keterangan</td>
                        <td>
                            <strong><?php echo $keterangan; ?></strong>
                        </td>
                    </tr>
                </table>

            </div>

        <?php endif; ?>

    </div>

</body>
</html>
