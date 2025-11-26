<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "models/M_Siswa.php";

$siswa = new M_Siswa();

// Cek role
if (!isset($_SESSION['role']) || $_SESSION['role'] != "siswa") {
    header("Location:index.php");
    exit;
}


// =============================
// DASHBOARD SISWA
// =============================
if (isset($_GET['aksi']) && $_GET['aksi'] == "dashboard") {

    // ambil semua kelas siswa
    $kelas_list = $siswa->getKelasBySiswa($_SESSION['user']['id']);

    // supaya bisa pakai getTugasByKelas di view
    $siswaModel = $siswa;

    include "views/siswa/dashboard.php";
    exit;
}



// =============================
// KIRIM TUGAS
// =============================
if (isset($_GET['aksi']) && $_GET['aksi'] == "kirim_tugas") {

    $id_tugas = $_GET['id'];

    if ($_POST) {

        $file = $_FILES['file_tugas']['name'];
        $tmp  = $_FILES['file_tugas']['tmp_name'];

        move_uploaded_file($tmp, "uploads/" . $file);

        $siswa->kirimTugas($_SESSION['user']['id'], $id_tugas, $file);

        echo "<script>
                alert('Tugas berhasil dikirim!');
                window.location='index.php?controller=c_siswa&aksi=dashboard';
              </script>";
        exit;
    }

    include "views/siswa/kirim_tugas.php";
    exit;
}



// =============================
// NILAI SAYA
// =============================
if (isset($_GET['aksi']) && $_GET['aksi'] == "nilai_saya") {

    $nilai_list = $siswa->getNilaiSiswa($_SESSION['user']['id']);

    include "views/siswa/nilai_saya.php";
    exit;
}

?>
