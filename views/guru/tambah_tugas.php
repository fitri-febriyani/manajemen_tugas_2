<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($tugas) ? 'Edit' : 'Tambah' ?> Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<h1 class="text-3xl font-bold mb-6"><?= isset($tugas) ? 'Edit' : 'Tambah' ?> Tugas</h1>

<form method="post" class="bg-white p-6 rounded shadow-md max-w-md space-y-4">
    <label class="block font-semibold">Judul</label>
    <input type="text" name="judul" value="<?= $tugas['judul'] ?? '' ?>" required class="w-full border rounded px-3 py-2">

    <label class="block font-semibold">Deskripsi</label>
    <textarea name="deskripsi" required class="w-full border rounded px-3 py-2"><?= $tugas['deskripsi'] ?? '' ?></textarea>

    <label class="block font-semibold">Kelas</label>
    <select name="id_kelas" required class="w-full border rounded px-3 py-2">
        <?php while($row = $kelas_list->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>" <?= isset($tugas) && $tugas['id_kelas']==$row['id'] ? 'selected' : '' ?>><?= $row['nama_kelas'] ?></option>
        <?php endwhile; ?>
    </select>

    <label class="block font-semibold">Deadline</label>
    <input type="date" name="deadline" value="<?= $tugas['deadline'] ?? '' ?>" required class="w-full border rounded px-3 py-2">

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition"><?= isset($tugas) ? 'Update' : 'Tambah' ?></button>
</form>

<a href="index.php?controller=c_guru&aksi=dashboard" class="block mt-4 text-blue-500 hover:underline">Kembali ke Dashboard</a>
</body>
</html>
