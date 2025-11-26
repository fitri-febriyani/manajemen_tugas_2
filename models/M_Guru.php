<?php
require_once 'm_koneksi.php';

class M_Guru {
    private $koneksi;

    public function __construct(){
        global $koneksi;
        $this->koneksi = $koneksi->koneksi;
    }

    public function getKoneksi(){ return $this->koneksi; }

   public function getKelasByGuru($id_guru){
    return $this->koneksi->query("SELECT k.*
        FROM kelas k     -- 'k' = alias untuk tabel 'kelas'
        JOIN guru_kelas gk ON k.id = gk.id_kelas    -- 'gk' = alias untuk tabel 'guru_kelas'
        WHERE gk.id_guru = $id_guru  -- Hubungkan tabel 'kelas' dan 'guru_kelas' berdasarkan kolom id_kelas
    ");
}


    public function getTugasByKelas($id_kelas){
        return $this->koneksi->query("SELECT * FROM tugas WHERE id_kelas=$id_kelas");
    }

    public function tambahTugas($judul,$deskripsi,$id_kelas,$deadline){
        return $this->koneksi->query("INSERT INTO tugas(judul,deskripsi,id_kelas,deadline) VALUES('$judul','$deskripsi',$id_kelas,'$deadline')");
    }

    public function getTugas($id){
        return $this->koneksi->query("SELECT * FROM tugas WHERE id=$id")->fetch_assoc();
    }

    public function updateTugas($id,$judul,$deskripsi,$id_kelas,$deadline){
        return $this->koneksi->query("UPDATE tugas SET judul='$judul', deskripsi='$deskripsi', id_kelas=$id_kelas, deadline='$deadline' WHERE id=$id");
    }

    public function hapusTugas($id){
        return $this->koneksi->query("DELETE FROM tugas WHERE id=$id");
    }

    public function getPengumpulan($id_tugas){
        return $this->koneksi->query("SELECT p.id, p.id_tugas, p.id_siswa, s.nama as siswa, p.file_tugas, p.nilai, p.komentar 
            FROM pengumpulan p   -- 'p' = alias untuk tabel 'pengumpulan'
            JOIN siswa s ON p.id_siswa=s.id   -- 's' = alias untuk tabel 'siswa'
            WHERE id_tugas=$id_tugas");
    }

    public function beriNilai($id,$nilai,$komentar){
        return $this->koneksi->query("UPDATE pengumpulan SET nilai=$nilai, komentar='$komentar' WHERE id=$id");
    }
}
?>
