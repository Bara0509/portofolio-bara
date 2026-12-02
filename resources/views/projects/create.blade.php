<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Project Baru | Portofolio Bara</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #080d18; color: white; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 25px; }
        .card { width: 100%; max-width: 520px; background: #111827; border: 1px solid #263449; border-radius: 14px; padding: 30px; }
        h2 { color: #60a5fa; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-size: 14px; color: #d1d5db; }
        input, textarea {
            width: 100%; padding: 12px 14px; background: #1f2937; border: 1px solid #374151;
            border-radius: 8px; color: white; margin-bottom: 18px; outline: none;
        }
        textarea { min-height: 110px; resize: vertical; }
        .btn-row { display: flex; gap: 12px; }
        .btn-save { padding: 11px 20px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-cancel { padding: 11px 20px; background: #1f2937; color: #d1d5db; border: 1px solid #374151; border-radius: 8px; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Project Baru</h2>
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            <label for="title">Judul Project</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" required>{{ old('description') }}</textarea>

            <div class="btn-row">
                <button type="submit" class="btn-save">Simpan Project</button>
                <a href="{{ route('projects.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>