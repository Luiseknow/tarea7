<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de {{ $subject->name }}</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; display: inline-block; }
        .btn-add { background: #28a745; color: white; margin-bottom: 20px; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <a href="{{ route('subjects.index') }}">← Volver a la lista de materias</a>

    <h1>Materia: {{ $subject->name }}</h1>

    <a href="{{ route('activities.create', ['subject_id' => $subject->id]) }}" class="btn btn-add">
        + Agregar Nueva Actividad (Tarea, Examen, etc.)
    </a>

    <table>
        <thead>
            <tr>
                <th>Tipo de Actividad</th>
                <th>Calificación</th>
                <th>Fecha</th>
                <th>Nota / Comentario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td>{{ $activity->type }}</td>
                    <td><strong>{{ $activity->grade }}</strong></td>
                    <td>{{ $activity->date }}</td>
                    <td>{{ $activity->note ?? 'Sin nota' }}</td>
                    <td>
                        <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-edit">Editar</a>

                        <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('¿Borrar esta calificación?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Aún no hay calificaciones registradas para esta materia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>