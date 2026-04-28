<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laravel Todo List</title>
    <style>
        body { font-family: sans-serif; margin: 50px; }
        .done { text-decoration: line-through; color: gray; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .form-add { margin-bottom: 20px; }
    </style>
</head>
<body>

    <h1>Todo List Saya</h1>

    <div class="form-add">
        <form action="{{ route('Task.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Nama tugas baru..." required>
            <button type="submit">Tambah Task</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
       <tbody>
    @foreach($tasks as $task)
    <tr>
        <td>{{ $task->id }}</td>
        
        <td class="{{ $task->status === 'done' ? 'done' : '' }}">
            {{ $task->title }}
        </td>

        <td>
            @if($task->status === 'done')
                <span class="badge badge-done">Selesai</span>
            @else
                <span class="badge badge-not-done">Belum Selesai</span>
            @endif
        </td>

        <td>
            <form action="{{ route('Task.update', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <button type="submit">
                    {{ $task->status === 'done' ? 'Batalkan' : 'Selesai' }}
                </button>
            </form>

            <form action="{{ route('Task.destroy', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus tugas ini?')">Hapus</button>
            </form>
        </td> 
    </tr>
        @endforeach
    </tbody>
    </table>

</body>
</html> 