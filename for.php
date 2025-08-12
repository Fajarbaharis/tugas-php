<?php
// Masalah: Menentukan jadwal minum obat pasien UKS selama 7 hari

$nama_pasien = "Budi";
$lama_perawatan = 7; // 7 hari

echo "=== Jadwal Minum Obat UKS ===<br>";
echo "Nama Pasien: $nama_pasien<br>";
echo "Lama Perawatan: $lama_perawatan hari<br><br>";

// Solusi menggunakan perulangan for
for ($hari = 1; $hari <= $lama_perawatan; $hari++) {
    echo "Hari ke-$hari:<br>";
    echo "- Pagi: Minum Paracetamol<br>";
    echo "- Siang: Minum Vitamin C<br>";
    echo "- Malam: Minum Paracetamol<br><br>";
}

echo "Semoga pasien cepat sembuh!";
?>

