<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once "models/M_Guru.php";
require_once "models/M_Siswa.php";


// =============================
// LOGIN
// =============================
if (isset($_GET['aksi']) && $_GET['aksi'] == "login") {

    if ($_POST) {

        $username = $_POST['username'];
        $password = $_POST['password'];

        // CEK GURU
        $guru = new M_Guru();
        $cek_guru = $guru->getKoneksi()
            ->query("SELECT * FROM guru WHERE username='$username' AND password='$password'");

        if ($cek_guru->num_rows) {
            $_SESSION['role'] = "guru";
            $_SESSION['user'] = $cek_guru->fetch_assoc();

            echo "<script>
                    alert('Login berhasil sebagai Guru!');
                    window.location='index.php?controller=c_guru&aksi=dashboard';
                  </script>";
            exit;
        }

        // CEK SISWA
        $siswa = new M_Siswa();
        $cek_siswa = $siswa->getKoneksi()
            ->query("SELECT * FROM siswa WHERE username='$username' AND password='$password'");

        if ($cek_siswa->num_rows) {
            $_SESSION['role'] = "siswa";
            $_SESSION['user'] = $cek_siswa->fetch_assoc();

            echo "<script>
                    alert('Login berhasil sebagai Siswa!');
                    window.location='index.php?controller=c_siswa&aksi=dashboard';
                  </script>";
            exit;
        }

        // JIKA SALAH
        $error = "Username atau password salah";
    }

    include "views/auth/login.php";
    exit;
}



// =============================
// LOGOUT
// =============================
if (isset($_GET['aksi']) && $_GET['aksi'] == "logout") {

    session_destroy();

    echo "<script>
            alert('Logout berhasil!');
            window.location='index.php';
          </script>";
    exit;
}

?>
