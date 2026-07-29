<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Project & Project User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 40px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; font-size: 14px; border: none; cursor: pointer; }
        .btn-add { background-color: #28a745; margin-bottom: 10px; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
        .alert { padding: 10px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 15px; }
        h2 { border-bottom: 2px solid #333; padding-bottom: 8px; margin-top: 30px; }
    </style>
</head>
<body>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <!-- ================= TABEL 1: PROJECT ================= -->
    <h2>Daftar Project</h2>
    <a href="/projects/create" class="btn btn-add">+ Tambah Project Baru</a>

    <table>
        <thead>
            <tr>
                <th>ID Project</th>
                <th>Nama Project</th>
                <th>Deadline</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>{{ $project->id_project }}</td>
                <td>{{ $project->nama_project }}</td>
                <td>{{ $project->deadline }}</td>
                <td>
                    <a href="/projects/{{ $project->id_project }}/edit" class="btn btn-edit">Edit</a>
                    <form action="/projects/{{ $project->id_project }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ================= TABEL 2: PROJECT USER ================= -->
    <h2>Daftar Project User</h2>

    <table>
        <thead>
            <tr>
                <th>ID Project User</th>
                <th>ID Project</th>
                <th>ID User</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projectUsers as $pu)
            <tr>
                <td>{{ $pu->id_project_user ?? $pu->id }}</td>
                <td>{{ $pu->id_project }}</td>
                <td>{{ $pu->id_user }}</td>
                <td>
                    <form action="/project-users/{{ $pu->id_project_user ?? $pu->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin?')">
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