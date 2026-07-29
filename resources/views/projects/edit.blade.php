<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 8px 16px; background-color: #ffc107; color: black; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn-secondary { background-color: #6c757d; color: white; }
    </style>
</head>
<body>

    <h2>Edit Project: {{ $project->id_project }}</h2>

    <form action="/projects/{{ $project->id_project }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>ID Project (Tidak dapat diubah):</label>
            <input type="text" value="{{ $project->id_project }}" disabled>
        </div>

        <div class="form-group">
            <label>Nama Project:</label>
            <input type="text" name="nama_project" value="{{ $project->nama_project }}" required>
        </div>

        <div class="form-group">
            <label>Deadline:</label>
            <input type="date" name="deadline" value="{{ $project->deadline }}" required>
        </div>

        <button type="submit" class="btn">Update Data</button>
        <a href="/projects" class="btn btn-secondary">Batal</a>
    </form>

</body>
</html>