<?php
require_once 'm_koneksi.php';

class M_Siswa {
    private $koneksi;

    public function __construct(){
        global $koneksi;
        $this->koneksi = $koneksi->koneksi;
    }

    public function getKoneksi(){ return $this->koneksi; }

    public function getKelasBySiswa($id_siswa){
        return $this->koneksi->query(" SELECT k.id, k.nama_kelas 
            FROM kelas k   -- 'k' = alias untuk tabel 'kelas'
            JOIN siswa_kelas sk ON k.id = sk.id_kelas   -- 'sk' = alias untuk tabel 'siswa_kelas'
            WHERE sk.id_siswa=$id_siswa
        ");
    }

    public function getTugasByKelas($id_kelas){
        return $this->koneksi->query("SELECT * FROM tugas WHERE id_kelas=$id_kelas");
    }

    public function kirimTugas($id_siswa,$id_tugas,$file){
        return $this->koneksi->query("INSERT INTO pengumpulan(id_siswa,id_tugas,file_tugas) VALUES($id_siswa,$id_tugas,'$file')");
    }

    public function getNilaiSiswa($id_siswa){
        return $this->koneksi->query(" SELECT t.judul, p.nilai, p.komentar 
            FROM pengumpulan p   -- 'p' = alias untuk tabel 'pengumpulan', ambil nilai tugas
            JOIN tugas t ON p.id_tugas=t.id    -- 't' = alias untuk tabel 'tugas', ambil kolom judul tugas
            WHERE p.id_siswa=$id_siswa
        ");
    }
}
?>
