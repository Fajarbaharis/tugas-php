<?php
// Jika form dikirim, proses datanya
if (isset($_POST['nama']) && isset($_POST['suhu']) && isset($_POST['keluhan'])) {
    $nama = $_POST['nama'];
    $suhu = floatval($_POST['suhu']);
    $keluhan = strtolower($_POST['keluhan']);

    // Tentukan diagnosa berdasarkan suhu
    if ($suhu >= 38) {
        $diagnosa = "Demam";
    } elseif ($suhu >= 36 && $suhu < 38) {
        $diagnosa = "Normal";
    } else {
        $diagnosa = "Suhu rendah";
    }

    // Tentukan obat berdasarkan keluhan
    if ($keluhan == "pusing") {
        $obat = "Paracetamol dan istirahat cukup";
    } elseif ($keluhan == "sakit perut") {
        $obat = "Oralit atau obat maag, minum air hangat";
    } elseif ($keluhan == "batuk") {
        $obat = "Obat batuk sirup dan minum air hangat";
    } elseif ($keluhan == "asma") {
        $obat = "Obat Salbutamol budesonide";
    } else {
        $obat = "Vitamin C dan minum air putih";
    }

    // Tampilkan hasil
    echo "<h2>Hasil Pemeriksaan UKS</h2>";
    echo "Nama: $nama <br>";
    echo "Suhu Badan: $suhu °C<br>";
    echo "Keluhan: $keluhan<br>";
    echo "Diagnosa: $diagnosa<br>";
    echo "Obat yang disarankan: $obat<br>";

    echo "<br><a href=''>Kembali ke Form</a>";
} else {
    // Tampilkan form input
    ?>
    <h2>Form Pemeriksaan UKS Sekolah</h2>
    <form method="POST">
        Nama: <input type="text" name="nama" required><br><br>
        Suhu Badan (°C): <input type="number" step="0.1" name="suhu" required><br><br>
        Keluhan:
        <select name="keluhan" required>
            <option value="">--Pilih Keluhan--</option>
            <option value="pusing">Pusing</option>
            <option value="sakit perut">Sakit Perut</option>
            <option value="batuk">Batuk</option>
            <option value="asma">Asma</option>
            <option value="lainnya">Lainnya</option>
        </select><br><br>
        <input type="submit" value="Periksa">
    </form>
    <?php
}
?>
