<?php

// Fungsi menghitung nilai akhir
function hitungNilaiAkhir($tugas, $uts, $uas) {
    $nilaiAkhir = ($tugas * 0.30) +
                  ($uts * 0.30) +
                  ($uas * 0.40);

    return $nilaiAkhir;
}

// Fungsi menentukan nilai huruf
function nilaiHuruf($nilai) {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 65) {
        return "C";
    } elseif ($nilai >= 50) {
        return "D";
    } else {
        return "E";
    }
}

// Fungsi menentukan keterangan
function keterangan($nilai) {
    if ($nilai >= 65) {
        return "LULUS";
    } else {
        return "TIDAK LULUS";
    }
}

?>
