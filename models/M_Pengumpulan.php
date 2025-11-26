<?php
// require_once 'm_koneksi.php';
// class M_Pengumpulan {
//     private $db;
//     public function __construct(){
//         $this->db = (new m_koneksi())->koneksi;
//     }

//     public function submitTugas($data){
//         $stmt = $this->db->prepare("INSERT INTO pengumpulan (id_tugas,id_siswa,file_tugas) VALUES (?,?,?)");
//         $stmt->bind_param("iis",$data['id_tugas'],$data['id_siswa'],$data['file_tugas']);
//         return $stmt->execute();
//     }

//     public function getPengumpulanByTugas($id_tugas){
//         $sql = "SELECT pengumpulan.*, siswa.nama as siswa FROM pengumpulan
//                 JOIN siswa ON pengumpulan.id_siswa=siswa.id
//                 WHERE pengumpulan.id_tugas=$id_tugas";
//         return $this->db->query($sql);
//     }

//     public function beriNilai($id,$nilai,$komentar){
//         $stmt = $this->db->prepare("UPDATE pengumpulan SET nilai=?, komentar=? WHERE id=?");
//         $stmt->bind_param("isi",$nilai,$komentar,$id);
//         return $stmt->execute();
//     }

//     public function getNilaiBySiswa($id_siswa){
//         $sql = "SELECT pengumpulan.*, tugas.judul, kelas.nama_kelas FROM pengumpulan
//                 JOIN tugas ON pengumpulan.id_tugas=tugas.id
//                 JOIN kelas ON tugas.id_kelas=kelas.id
//                 WHERE pengumpulan.id_siswa=$id_siswa
//                 ORDER BY pengumpulan.tanggal_kumpul DESC";
//         return $this->db->query($sql);
//     }

//     public function getById($id){
//         $sql = "SELECT * FROM pengumpulan WHERE id=$id";
//         return $this->db->query($sql);
//     }

//     public function updateSubmit($data){
//         $stmt = $this->db->prepare("UPDATE pengumpulan SET file_tugas=? WHERE id=?");
//         $stmt->bind_param("si",$data['file_tugas'],$data['id']);
//         return $stmt->execute();
//     }

//     public function deleteSubmit($id){
//         $stmt = $this->db->prepare("DELETE FROM pengumpulan WHERE id=?");
//         $stmt->bind_param("i",$id);
//         return $stmt->execute();
//     }
// }
