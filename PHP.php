<?php
echo "<b>Variabel adalah sebuah nama atau identifikasi yang diberikan untuk menilai suatu nilai data.</b><br><br>";

//===== 10 VARIABEL =====

$nama = "Fajar bahari";
$umur = 17;
$berat_badan = 40.5;
$ispelajar = true;
$alamat = "Subang";
$hobi = "Tidur";
$nilai = 85;
$kelas = "XI RPL 2";
$tinggi = 167.8;
$status = "Dermawan";

echo"<h3>Contoh 10 variabel:</h3>";

echo "Nama: $nama<br>";
echo "Umur: $umur<br>";
echo "Berat badan: $berat_badan<br>";
echo "Pelajar: " . ($ispelajar ? "Ya" : "Tidak") . "<br>";
echo "Alamat: $alamat<br>";
echo "Hobi: $hobi<br>";
echo "Nilai: $nilai<br>";
echo "Kelas: $kelas<br>";
echo "Tinggi: $tinggi<br>";
echo "Status: $status<br><br>";

//===== 7 TIPE DATA =====

$string = "Hello World";                    //string
$integer = 100;                             //integer
$float = 22.5;                              //float
$boolean = false;                           //boolean
$array = array(1, 2, 3);                    //array
$object = (object)["a" => 1, "b" => 2];     //object
$null = null;                               //null

echo "<h3>Tipe Data</h3>";

echo "String: $string<br>";
echo "Integer: $integer<br>";
echo "Float: $float<br>";
echo "Boolean: " . ($boolean ?"true":"false") . "<br>";
echo "Array: " . implode(", ", $array) ."<br>";
echo "Obeject a: " . $object->a . ", b: " . $object->b . "<br>";
echo "Null : $null<br><br>";

// ====== 3 PERCABANGAN ======
echo "<h3>Contoh Percabangan:</h3>";
$nilaiUjian = 80;

// IF
if ($nilaiUjian > 75) {
    echo "Lulus (IF)<br>";
}

// IF ELSE
if ($nilaiUjian >= 90) {
    echo "Nilai A<br>";
} else {
    echo "Bukan A<br>";
}

// IF ELSEIF
if ($nilaiUjian >= 90) {
    echo "A (IF ELSEIF)<br>";
} elseif ($nilaiUjian >= 80) {
    echo "B (IF ELSEIF)<br>";
} else {
    echo "C atau di bawahnya (IF ELSEIF)<br>";
}

echo "<br>";

// ====== 2 PERULANGAN ======
echo "<h3>Perulangan FOR:</h3>";
for ($i = 1; $i <= 5; $i++) {
    echo "Angka ke-$i<br>";
}

echo "<h3>Perulangan WHILE:</h3>";
$j = 1;
while ($j <= 5) {
    echo "Angka ke-$j<br>";
    $j++;
}
?>
<?php
echo "STUDI KASUS<br>";

// 1. Menghitung Umur dari Tahun Lahir

$tahunLahir = 2007;
$tahunSekarang = 2025;
$umur = $tahunSekarang - $tahunLahir;
echo "<h4>1. Umur</h4>";
echo "Umur kamu sekarang: $umur tahun<br><br>";

// 2. Menghitung Total Belanja Barang

$hargaBarang = 15000;
$jumlah = 3;
$total = $hargaBarang * $jumlah;
echo "<h4>2. Total Belanja</h4>";
echo "Total belanja: Rp$total<br><br>";

// 3. Menentukan Kelulusan Berdasarkan Nilai

$nilai = 80;
echo "<h4>3. Kelulusan</h4>";
if ($nilai >= 75) {
    echo "Kamu lulus!<br><br>";
} else {
    echo "Kamu belum lulus.<br><br>";
}

// 4. Menghitung Kembalian Uang

$uangBayar = 50000;
$totalBelanja = 32000;
$kembalian = $uangBayar - $totalBelanja;
echo "<h4>4. Kembalian</h4>";
echo "Kembalian kamu: Rp$kembalian<br><br>";

// 5. Menentukan Kategori Nilai

$nilai = 87;
echo "<h4>5. Kategori Nilai</h4>";
if ($nilai >= 90) {
    echo "Kategori: A<br><br>";
} elseif ($nilai >= 80) {
    echo "Kategori: B<br><br>";
} else {
    echo "Kategori: C<br><br>";
}

// 6. Cek Suhu Dingin atau Tidak

$suhu = 15;
echo "<h4>6. Suhu</h4>";
if ($suhu < 20) {
    echo "Cuacanya dingin<br><br>";
} else {
    echo "Cuacanya hangat<br><br>";
}

// 7. Menampilkan Menu Favorit

$menu = ["Nasi Goreng", "Mie Ayam", "Bakso"];
echo "<h4>7. Menu Favorit</h4>";
echo "Menu favorit hari ini: $menu[2]<br><br>";

// 8. Menyambung Nama Depan & Belakang

$namaDepan = "Ahmad";
$namaBelakang = "Rizki";
$namaLengkap = $namaDepan . " " . $namaBelakang;
echo "<h4>8. Nama Lengkap</h4>";
echo "Nama lengkap: $namaLengkap<br><br>";

// 9. Hitung Total Halaman yang Dibaca

$halamanPerHari = 15;
$jumlahHari = 4;
$totalHalaman = $halamanPerHari * $jumlahHari;
echo "<h4>9. Total Halaman</h4>";
echo "Total halaman yang dibaca: $totalHalaman<br><br>";

// 10. Mengubah Detik ke Menit

$detik = 300;
$menit = $detik / 60;
echo "<h4>10. Konversi Detik ke Menit</h4>";
echo "$detik detik = $menit menit<br><br>";
?>
<?php
// ========================
// 1. STRING – Menyapa Nama
// ========================
$nama = "Fajar";
echo "<h4>1. String</h4>";
echo "Halo, selamat datang $nama!<br><br>";

// ========================
// 2. INTEGER – Hitung Pembagian Pensil
// ========================
$jmlPensil = 12;
$jmlTeman = 3;
$pembagian = $jmlPensil / $jmlTeman;
echo "<h4>2. Integer</h4>";
echo "Setiap teman mendapat $pembagian pensil.<br><br>";

// ========================
// 3. FLOAT – Hitung Rata-rata Nilai
// ========================
$nilai1 = 80.5;
$nilai2 = 74.5;
$rataRata = ($nilai1 + $nilai2) / 2;
echo "<h4>3. Float</h4>";
echo "Rata-rata nilaimu: $rataRata<br><br>";

// ========================
// 4. BOOLEAN – Cek Status Login
// ========================
$isLoggedIn = true;
echo "<h4>4. Boolean</h4>";
if ($isLoggedIn) {
    echo "Kamu sudah login.<br><br>";
} else {
    echo "Silakan login dulu.<br><br>";
}

// ========================
// 5. ARRAY – Tampilkan Hobi
// ========================
$hobi = ["Membaca", "Menulis", "Ngoding"];
echo "<h4>5. Array</h4>";
echo "Hobi favorit: " . $hobi[0] . "<br><br>";

// ========================
// 6. NULL – Cek Data Kosong
// ========================
$alamat = null;
echo "<h4>6. Null</h4>";
echo "Alamat saat ini: " . ($alamat ?? "Belum tersedia") . "<br><br>";

// ========================
// 7. OBJECT – Data Siswa
// ========================
$siswa = (object)[
    "nama" => "Dina",
    "kelas" => "XII IPA 1"
];
echo "<h4>7. Object</h4>";
echo "Nama siswa: $siswa->nama, Kelas: $siswa->kelas<br><br>";
?>