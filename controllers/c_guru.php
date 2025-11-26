<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "models/M_Guru.php";

$guru = new M_Guru();

// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != "guru") {
    header("Location:index.php");
    exit;
}

// =========================
// DASHBOARD
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "dashboard") {

    $kelas_list = $guru->getKelasByGuru($_SESSION['user']['id']);

    include "views/guru/dashboard.php";
    exit;
}



// =========================
// TAMBAH TUGAS
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "tambah_tugas") {

    $kelas_list = $guru->getKelasByGuru($_SESSION['user']['id']);

    if ($_POST) {
        $guru->tambahTugas($_POST['judul'], $_POST['deskripsi'], $_POST['id_kelas'], $_POST['deadline']);

        echo "<script>
                alert('Tugas berhasil ditambahkan!');
                window.location='index.php?controller=c_guru&aksi=dashboard';
              </script>";
        exit;
    }

    include "views/guru/tambah_tugas.php";
    exit;
}



// =========================
// EDIT TUGAS
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "edit_tugas") {

    $id = $_GET['id'];
    $tugas = $guru->getTugas($id);
    $kelas_list = $guru->getKelasByGuru($_SESSION['user']['id']);

    if ($_POST) {
        $guru->updateTugas($id, $_POST['judul'], $_POST['deskripsi'], $_POST['id_kelas'], $_POST['deadline']);

        echo "<script>
                alert('Tugas berhasil diubah!');
                window.location='index.php?controller=c_guru&aksi=dashboard';
              </script>";
        exit;
    }

    include "views/guru/edit_tugas.php";
    exit;
}



// =========================
// HAPUS TUGAS
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "hapus_tugas") {

    $id = $_GET['id'];
    $guru->hapusTugas($id);

    echo "<script>
            alert('Tugas berhasil dihapus!');
            window.location='index.php?controller=c_guru&aksi=dashboard';
          </script>";
    exit;
}



// =========================
// LIHAT PENGUMPULAN
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "lihat_pengumpulan") {

    $id_tugas = $_GET['id'];
    $list = $guru->getPengumpulan($id_tugas);

    include "views/guru/lihat_pengumpulan.php";
    exit;
}



// =========================
// BERI NILAI
// =========================
if (isset($_GET['aksi']) && $_GET['aksi'] == "beri_nilai") {

    if ($_POST) {
        $guru->beriNilai($_POST['id'], $_POST['nilai'], $_POST['komentar']);

        echo "<script>
                alert('Nilai berhasil diberikan!');
                window.location='index.php?controller=c_guru&aksi=lihat_pengumpulan&id=".$_POST['id_tugas']."';
              </script>";
        exit;
    }
}

?>
