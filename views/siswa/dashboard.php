<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Halo, <?= $_SESSION['user']['nama'] ?></h1>

        <?php foreach($kelas_list as $kelas): ?>
            <div class="bg-white shadow-md rounded-lg p-4 mb-4">
                <h2 class="text-xl font-semibold mb-2"><?= $kelas['nama_kelas'] ?></h2>
                <?php
                $tugas_list = $siswa->getTugasByKelas($kelas['id']);
                if($tugas_list->num_rows > 0):
                ?>
                    <ul class="list-disc pl-5">
                        <?php while($tugas = $tugas_list->fetch_assoc()): ?>
                            <li class="mb-1">
                                <span class="font-medium"><?= $tugas['judul'] ?></span> - Deadline: <?= $tugas['deadline'] ?>
                                <a href="index.php?controller=c_siswa&aksi=kirim_tugas&id=<?= $tugas['id'] ?>" class="ml-2 text-blue-500 hover:underline">Kirim Tugas</a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-gray-500">Belum ada tugas untuk kelas ini.</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <a href="index.php?controller=c_auth&aksi=logout" class="text-red-500 hover:underline">Logout</a>
    </div>
</body>
</html>
