<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengumpulan Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<h1 class="text-3xl font-bold mb-6">Pengumpulan Tugas</h1>

<table class="min-w-full bg-white shadow-md rounded mb-6">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="py-2 px-4 border">Siswa</th>
            <th class="py-2 px-4 border">File</th>
            <th class="py-2 px-4 border">Nilai</th>
            <th class="py-2 px-4 border">Komentar</th>
            <th class="py-2 px-4 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = $list->fetch_assoc()): ?>
        <tr class="border-b">
            <td class="py-2 px-4"><?= $row['siswa'] ?></td>
            <td class="py-2 px-4">
                <a href="../uploads/<?= $row['file_tugas'] ?>" target="_blank" class="text-blue-500 hover:underline"><?= $row['file_tugas'] ?></a>
            </td>
            <td class="py-2 px-4"><?= $row['nilai'] ?></td>
            <td class="py-2 px-4"><?= $row['komentar'] ?></td>
            <td class="py-2 px-4">
                <form method="post" action="index.php?controller=c_guru&aksi=beriNilai" class="space-y-2">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="id_tugas" value="<?= $row['id_tugas'] ?>">
                    <input type="number" name="nilai" value="<?= $row['nilai'] ?>" placeholder="Nilai" class="border p-1 rounded w-full">
                    <input type="text" name="komentar" value="<?= $row['komentar'] ?>" placeholder="Komentar" class="border p-1 rounded w-full">
                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition w-full">Simpan</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<a href="index.php?controller=c_guru&aksi=dashboard" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Kembali ke Dashboard</a>
</body>
</html>
