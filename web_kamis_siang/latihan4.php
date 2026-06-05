<php?
//membuat variabel untuk menyimpan data mahasiswa
$nama = "Budi";
$nim = "123456789";
$jurusan = "Informatika";

//membuat fungsi untuk menampilkan data mahasiswa
function tampilkandata($nama, $nim, $jurusan){
    echo "Nama: " ,$nama, " <br>";
    echo "NIM: " ,$nim, " <br>";
    echo "Jurusan: " ,$jurusan, " <br>";
}

//memanggil fungsi untuk menampilkan data mahasiswa
tampilkandata($nama, $nim, $jurusan);
?>