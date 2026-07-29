<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Project User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; font-size: 14px; border: none; cursor: pointer; }
        .btn-add { background-color: #28a745; margin-bottom: 10px; }
        .btn-delete { background-color: #dc3545; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; font-weight: bold; color: #007bff; }
    </style>
</head>
<body>

    <!-- Navigasi Menu -->
    <div class="nav">
        <a href="/projects">📁 Kelola Project</a> | 
        <a href="/project-users">👥 Kelola Project User (Anggota)</a>
    </div>

    <h2>Daftar Anggota Project (Project User)</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="/project-users/create" class="btn btn-add">+ Tambah Anggota ke Project</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Nama Project</th>
                <th>Peran / Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projectUsers as $key => $pu)
            <tr>
                <td>{{ $key + 1 }}</td>
                <!-- Mengambil nama dari relasi user & project -->
                <td>{{ $pu->user->name ?? $pu->user_id }}</td>
                <td>{{ $pu->project->nama_project ?? $pu->id_project }}</td>
                <td>{{ $pu->role }}</td>
                <td>
                    <form action="/project-users/{{ $pu->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>