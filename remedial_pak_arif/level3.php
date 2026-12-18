<?php

function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } else {
        return "C";
    }
}

$siswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

$totalKelas = 0;
$jumlahSiswa = count($siswa);
$nilaiTertinggi = 0;
$namaTertinggi = "";

foreach ($siswa as $nama => $nilai) {

    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);

    if ($rata >= 75) {
        $status = "Lulus";
    } else {
        $status = "Belum Lulus";
    }

    echo "$nama | ";
    echo number_format($rata, 2) . " | ";
    echo "$grade | $status<br>";

    $totalKelas += $rata;

    if ($rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $namaTertinggi = $nama;
    }
}

$rataKelas = $totalKelas / $jumlahSiswa;

echo "Rata-rata kelas: ";
echo number_format($rataKelas, 2) . "<br>";

echo "Tertinggi: $namaTertinggi (";
echo number_format($nilaiTertinggi, 2) . ")";

?>