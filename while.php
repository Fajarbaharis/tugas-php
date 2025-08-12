<?php
if (isset($_POST['jumlah'])) {
    $jumlah = intval($_POST['jumlah']); // Jumlah pasien

    echo "=== Pemanggilan Pasien UKS ===<br>";
    $index = 1;

    // While
    while ($index <= $jumlah) {
        echo "Pasien ke-$index: ";
        echo isset($_POST["nama$index"]) ? $_POST["nama$index"] : "Tidak ada nama";
        echo "<br>";
        $index++;
    }

    echo "<br><a href=''>Kembali ke Form</a>";
} else {
    //input jumlah pasien
    if (!isset($_POST['jumlah_pasien'])) {
        ?>
        <h2>Input Jumlah Pasien UKS</h2>
        <form method="POST">
            Jumlah Pasien: <input type="number" name="jumlah_pasien" min="1" required>
            <input type="submit" value="Lanjut">
        </form>
        <?php
    }

    if (isset($_POST['jumlah_pasien'])) {
        $jumlah = intval($_POST['jumlah_pasien']);
        ?>
        <h2>Input Nama Pasien</h2>
        <form method="POST">
            <input type="hidden" name="jumlah" value="<?php echo $jumlah; ?>">
            <?php
            for ($i = 1; $i <= $jumlah; $i++) {
                echo "Nama pasien ke-$i: <input type='text' name='nama$i' required><br><br>";
            }
            ?>
            <input type="submit" value="Panggil Pasien">
        </form>
        <?php
    }
}
?>
