<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .btn-secondary { background-color: #6c757d; }
    </style>
</head>
<body>

    <h2>Penugasan Anggota ke Project</h2>

    <form action="/project-users" method="POST">
        @csrf

        <!-- Dropdown Pilih User -->
        <div class="form-group">
            <label>Pilih User / Anggota:</label>
            <select name="user_id" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <!-- Dropdown Pilih Project -->
        <div class="form-group">
            <label>Pilih Project:</label>
            <select name="id_project" required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id_project }}">{{ $project->nama_project }}</option>
                @endforeach
            </select>
        </div>

        <!-- Input Peran / Role -->
        <div class="form-group">
            <label>Peran / Role Dalam Project:</label>
            <input type="text" name="role" placeholder="Contoh: Frontend Developer / Leader" required>
        </div>

        <button type="submit" class="btn">Simpan Penugasan</button>
        <a href="/project-users" class="btn btn-secondary">Batal</a>
    </form>

</body>
</html>