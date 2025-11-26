<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nilai Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<h1 class="text-3xl font-bold mb-6">Nilai Saya</h1>

<table class="min-w-full bg-white shadow-md rounded">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="py-2 px-4 border">Tugas</th>
            <th class="py-2 px-4 border">Nilai</th>
            <th class="py-2 px-4 border">Komentar Guru</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $nilai_list->fetch_assoc()): ?>
        <tr class="border-b">
            <td class="py-2 px-4"><?= $row['judul'] ?></td>
            <td class="py-2 px-4"><?= $row['nilai'] ?></td>
            <td class="py-2 px-4"><?= $row['komentar'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<a href="index.php?controller=c_siswa&aksi=dashboard" class="block mt-4 text-blue-500 hover:underline">Kembali ke Dashboard</a>
</body>
</html>
