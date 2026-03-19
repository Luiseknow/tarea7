<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Materias</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-add { background: #28a745; color: white; margin-bottom: 15px; }
        .btn-view { background: #17a2b8; color: white; }
        .btn-delete { background: #dc3545; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h1>📚 Mis Materias</h1>
    
    <a href="{{ route('subjects.create') }}" class="btn btn-add">+ Registrar Nueva Materia</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de la Materia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
                <tr>
                    <td>{{ $subject->id }}</td>
                    <td><strong>{{ $subject->name }}</strong></td>
                    <td>
                        <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-view">Ver Notas</a>

                        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('¿Borrar materia y sus notas?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No hay materias registradas. ¡Agrega la primera!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>