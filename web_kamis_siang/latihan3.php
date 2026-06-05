<?php
// 1. ARRAY NUMERIC
$ar_buah = ["Jeruk", "Mangga", "Pisang", "Apel"];

// Cetak Array
echo $ar_buah[0];
echo "<br>";
$jumlah = count($ar_buah);
echo 'Jumlah Buah: ' . $jumlah;
echo "<hr>";
// menampilkan semua buah dengan foreach
foreach($ar_buah as $value){
    echo "<br>$value";
}

echo "<hr>";
// 2. ARRAY ASOSIATIF
$ar_hewan = [10=>'kucing','bebek', 20=> 'ayamm', 'sapi'];
foreach ($ar_hewan as $id => $value){
    echo "<br>$id $value";
}  

echo "<hr>";
//3. ARRAY MULTIDIMENSI
$a1=['Nama'=> 'Jennie', 'Alamat'=>'Seoul', 'Usia'=>30];
$a2=['Nama'=> 'Lisa', 'Alamat'=>'Seoul', 'Usia'=>28];
$a3=['Nama'=> 'Rose', 'Alamat'=>'Seoul', 'Usia'=>29];

$ar_siswa = [$a1, $a2, $a3];

//menampilkan semua siswa dengan foreach
foreach ($ar_siswa as $siswa){
    echo '<br>Nama: ' .$siswa['Nama'];
    echo '<br>Alamat: ' .$siswa['Alamat'];
    echo '<br>Usia: ' .$siswa['Usia'];
    echo '<hr>';
}

echo "<hr>";
?>

Bulan:
<select name="bln">
<option value="">Bulan</option>
<?php
$bln = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
foreach ($bln as $id => $value){
    echo "<option value='$id'>$value</option>";
}
?>
</select>