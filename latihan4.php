<?php
$ar_buah = ['Pepaya', 'Mangga', 'Pisang', 'Jambu'];
// ganti sebuah element 
$ar_buah[2] = 'Jeruk';
// hapus sebuah element
unset($ar_buah[3]);
// tambah buah baru
$ar_buah[] = 'Alpukat';
$ar_buah[] = 'Blewah';
echo '===== cetak data saja =====';
foreach($ar_buah as $buah) {
    echo '<br/> Buah ' .$buah;
}
echo '<br/>===== cetak key dari value =====';
foreach($ar_buah as $id => $buah) {
    echo '<br/> Buah ' .$id. ' = ' .$buah;
}