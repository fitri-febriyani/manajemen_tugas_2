<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$controller = $_GET['controller'] ?? 'c_auth';
$aksi       = $_GET['aksi'] ?? 'login';

// penting! variabel aksi harus tersedia di dalam controller
$_GET['aksi'] = $aksi;

$file = "controllers/$controller.php";

if (file_exists($file)) {
    include $file;  // controller langsung eksekusi berdasarkan $_GET['aksi']
} else {
    echo "Controller tidak ditemukan!";
}
