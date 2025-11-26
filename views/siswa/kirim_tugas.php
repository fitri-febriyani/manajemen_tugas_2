<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kirim Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
<h1 class="text-3xl font-bold mb-6">Kirim Tugas</h1>

<form method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md max-w-md space-y-4">
    <label class="block font-semibold">Upload File Tugas</label>
    <input type="file" name="file_tugas" required class="w-full border rounded px-3 py-2">

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Kirim</button>
</form>

<a href="index.php?controller=c_siswa&aksi=dashboard" class="block mt-4 text-blue-500 hover:underline">Kembali ke Dashboard</a>
</body>
</html>
