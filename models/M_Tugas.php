<?php
// require_once 'm_koneksi.php';
// class M_Tugas {
//     private $db;
//     public function __construct(){
//         $this->db = (new m_koneksi())->koneksi;
//     }

//     public function getTugasByKelas($id_kelas){
//         $sql = "SELECT tugas.*, guru.nama as guru FROM tugas
//                 JOIN guru ON tugas.id_guru=guru.id
//                 WHERE tugas.id_kelas=$id_kelas ORDER BY tugas.id DESC";
//         return $this->db->query($sql);
//     }

//     public function tambahTugas($data){
//         $stmt = $this->db->prepare("INSERT INTO tugas (id_guru,id_kelas,judul,deskripsi,deadline) VALUES (?,?,?,?,?)");
//         $stmt->bind_param("iisss",$data['id_guru'],$data['id_kelas'],$data['judul'],$data['deskripsi'],$data['deadline']);
//         return $stmt->execute();
//     }

//     public function getTugasById($id){
//         $sql = "SELECT * FROM tugas WHERE id=$id";
//         return $this->db->query($sql);
//     }

//     public function updateTugas($data){
//         $stmt = $this->db->prepare("UPDATE tugas SET id_kelas=?, judul=?, deskripsi=?, deadline=? WHERE id=?");
//         $stmt->bind_param("isssi", $data['id_kelas'], $data['judul'], $data['deskripsi'], $data['deadline'], $data['id']);
//         return $stmt->execute();
//     }

//     public function deleteTugas($id){
//         $stmt = $this->db->prepare("DELETE FROM tugas WHERE id=?");
//         $stmt->bind_param("i",$id);
//         return $stmt->execute();
//     }
// }
