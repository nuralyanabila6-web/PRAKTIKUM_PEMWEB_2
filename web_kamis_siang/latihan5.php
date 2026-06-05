<?php
// memberi variabel (public, private, protected)
class Mahasiswa {
    public $nama;
    public $nim;
    public $jurusan;
    public $matkul;
    public $nilai;

    // member2 konstruktor (wajib public)
    public function __construct($nama, $nim, $jurusan, $matkul, $nilai){
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->matkul = $matkul;
        $this->nilai = $nilai;
    }

    // member3 method (wajib public)
    // method untuk menampilkan data mahasiswa
    public function tampilkandata(){
        echo "Nama: " ,$this->nama, " <br>";
        echo "NIM: " ,$this->nim, " <br>";
        echo "Jurusan: " ,$this->jurusan, " <br>";
        echo "Mata Kuliah: " ,$this->matkul, " <br>";
        echo "Nilai: " ,$this->nilai, " <br>";
        echo "Status: " ,$this->gethasil(), " <br>";
    }

    // member4 class method return value
    public function gethasil()
    {
        if ($this->nilai >= 60) return "Lulus";
        else return "Gagal";   
    }
}

// membuat objek dari class Mahasiswa
$mhs1 = new Mahasiswa("Budi", "123456789", "Informatika", "pemweb", 80);

// memanggil method untuk menampilkan data mahasiswa ke browser
$mhs1->tampilkandata();
?>