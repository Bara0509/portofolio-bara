<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Manager | Portofolio Bara</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #080d18; color: white; min-height: 100vh; padding: 35px 8%; }
        .header-box {
            background: #111827; border: 1px solid #263449; border-radius: 14px;
            padding: 25px 30px; display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; gap: 15px; flex-wrap: wrap;
        }
        .header-box h1 { color: #34d399; font-size: 26px; margin-bottom: 4px; }
        .header-box p { color: #9ca3af; font-size: 14px; }
        .btn-group { display: flex; gap: 10px; align-items: center; }
        .btn {
            padding: 10px 18px; border-radius: 8px; text-decoration: none;
            font-size: 14px; font-weight: 600; border: none; cursor: pointer; display: inline-block;
        }
        .btn-primary { background: #2563eb; color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #1f2937; color: #d1d5db; border: 1px solid #374151; }
        .table-box {
            background: #111827; border: 1px solid #263449; border-radius: 14px;
            padding: 10px 24px; overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 18px 12px; border-bottom: 1px solid #1f2937; font-size: 14px; }
        th { color: #9ca3af; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; }
        td.title { color: #60a5fa; font-weight: 600; }
        td.desc { color: #d1d5db; }
        .actions { display: flex; gap: 14px; align-items: center; }
        .edit-link { color: #34d399; text-decoration: none; font-weight: 600; }
        .delete-btn { background: none; border: none; color: #f87171; font-weight: 600; cursor: pointer; font-size: 14px; }
        .alert { background: #064e3b; color: #a7f3d0; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .empty { text-align: center; color: #9ca3af; padding: 30px 0; }
    </style>
</head>
<body>
    <div class="header-box">
        <div>
            <h1>Bara's Project Manager</h1>
            <p>Studi Kasus: CRUD Feature Project</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td class="title">{{ $project->title }}</td>
                        <td class="desc">{{ $project->description }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('projects.edit', $project) }}" class="edit-link">Edit</a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus project ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">Belum ada project. Klik "+ New Project" untuk menambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>