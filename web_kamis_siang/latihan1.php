<?php
//deklarasi & inisialisasi variabel
$nama_siswa = "Kim Mingyu";
$berat_badan = 60;
$umur = 25; 
//cetak dengan concate
echo "Nama Siswa : " .$nama_siswa;
?>
<br><b>Data siswa</b></br>
<ul>
    <li>Nama Siswa: <?= $nama_siswa ?></li>
    <li>Umur: <?= $umur ?> tahun</li>
    <li>Berat Badan: <?= $berat_badan ?> kg</li>
</ul>