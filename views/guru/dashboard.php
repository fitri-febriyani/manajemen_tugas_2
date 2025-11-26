<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Dashboard Guru</h1>
        <div class="space-x-2">
            <a href="index.php?controller=c_auth&aski=logout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">Logout</a>
            <a href="index.php?controller=c_guru&aksi=tambah_tugas" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Tambah Tugas</a>
        </div>
    </div>

    <?php while($row = $kelas_list->fetch_assoc()): ?>
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2"><?= $row['nama_kelas'] ?></h2>
        <ul class="space-y-2">
            <?php
            $tugas_list = $guru->getTugasByKelas($row['id']);
            while($tugas = $tugas_list->fetch_assoc()):
            ?>
            <li class="bg-white p-4 rounded shadow flex justify-between items-center">
                <div>
                    <p class="font-bold text-lg"><?= $tugas['judul'] ?></p>
                    <p class="text-gray-600"><?= $tugas['deskripsi'] ?></p>
                    <p class="text-sm text-gray-500">Deadline: <?= $tugas['deadline'] ?></p>
                </div>
                <div class="space-x-2">
                    <a href="index.php?controller=c_guru&aksi=edit_tugas&id=<?= $tugas['id'] ?>" class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 transition">Edit</a>
                    <a href="index.php?controller=c_guru&aksi=hapus_tugas&id=<?= $tugas['id'] ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Hapus</a>
                    <a href="index.php?controller=c_guru&aksi=lihat_pengumpulan&id=<?= $tugas['id'] ?>" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">Lihat Pengumpulan</a>
                </div>
            </li>
            <?php endwhile; ?>
        </ul>
    </div>
    <?php endwhile; ?>
</body>
</html>
