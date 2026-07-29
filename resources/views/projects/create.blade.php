<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Project Baru</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn-secondary { background-color: #6c757d; }
    </style>
</head>
<body>

    <h2>Tambah Project Baru</h2>

    <form action="/projects" method="POST">
        @csrf
        <div class="form-group">
            <label>ID Project:</label>
            <input type="text" name="id_project" placeholder="Contoh: PJ004" required>
        </div>

        <div class="form-group">
            <label>Nama Project:</label>
            <input type="text" name="nama_project" required>
        </div>

        <div class="form-group">
            <label>Deadline:</label>
            <input type="date" name="deadline" required>
        </div>

        <button type="submit" class="btn">Simpan Data</button>
        <a href="/projects" class="btn btn-secondary">Batal</a>
    </form>

</body>
</html>