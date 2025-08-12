<!DOCTYPE html>
<html>
<head>
    <title>Form Surat Keterangan Sehat - UKS</title>
</head>
<body>
    <h2>Form Surat Keterangan Sehat</h2>
    <form method="post" action="">
        Nama Lengkap: <input type="text" name="nama" required><br><br>
        Umur: <input type="number" name="umur" required> tahun<br><br>
        Kelas: <input type="text" name="kelas" required><br><br>
        Tinggi Badan: <input type="number" name="tinggi" required> cm<br><br>
        Berat Badan: <input type="number" name="berat" required> kg<br><br>
        Tekanan Darah: <input type="text" name="tekanan" required> mmHg<br><br>
        Keterangan Tambahan: <input type="text" name="keterangan"><br><br>
        <input type="submit" name="cetak" value="Cetak Surat">
    </form>

    <?php
    if (isset($_POST['cetak'])) {
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $kelas = $_POST['kelas'];
        $tinggi = $_POST['tinggi'];
        $berat = $_POST['berat'];
        $tekanan = $_POST['tekanan'];
        $keterangan = $_POST['keterangan'];

        echo "<hr>";
        echo "<h3>Surat Keterangan Sehat</h3>";
        echo "<p>Yang bertanda tangan di bawah ini, menyatakan bahwa:</p>";
        echo "<p>Nama: <strong>$nama</strong><br>";
        echo "Umur: <strong>$umur</strong> tahun<br>";
        echo "Kelas: <strong>$kelas</strong><br>";
        echo "Tinggi Badan: <strong>$tinggi</strong> cm<br>";
        echo "Berat Badan: <strong>$berat</strong> kg<br>";
        echo "Tekanan Darah: <strong>$tekanan</strong> mmHg<br>";
        echo "Keterangan Tambahan: <strong>$keterangan</strong></p>";
        echo "<p>Dengan ini dinyatakan dalam kondisi <strong>Sehat</strong> untuk mengikuti kegiatan sekolah.</p>";
        echo "<br><p><em>Petugas UKS</em></p>";
    }
    ?>
</body>
</html>
