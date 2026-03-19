<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Calificación</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f7f6; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 14px; }
        .btn-update { background: #ffc107; color: #212529; border: none; padding: 12px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-update:hover { background: #e0a800; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #d9534f; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Editar Calificación</h2>
    <p style="color: #666;">Modificando nota de la actividad anterior</p>
    <hr>
    
    <form action="{{ route('activities.update', $activity->id) }}" method="POST">
        @csrf
        @method('PUT') <input type="hidden" name="subject_id" value="{{ $activity->subject_id }}">

        <div class="form-group">
            <label>Tipo de Actividad</label>
            <select name="type" required>
                <option value="Tarea" {{ $activity->type == 'Tarea' ? 'selected' : '' }}>Tarea</option>
                <option value="Actividad" {{ $activity->type == 'Actividad' ? 'selected' : '' }}>Actividad</option>
                <option value="Examen Rápido" {{ $activity->type == 'Examen Rápido' ? 'selected' : '' }}>Examen Rápido</option>
                <option value="Examen Parcial" {{ $activity->type == 'Examen Parcial' ? 'selected' : '' }}>Examen Parcial</option>
                <option value="Proyecto" {{ $activity->type == 'Proyecto' ? 'selected' : '' }}>Proyecto</option>
            </select>
        </div>

        <div class="form-group">
            <label>Calificación</label>
            <input type="number" name="grade" step="0.01" min="0" max="100" required value="{{ $activity->grade }}">
        </div>

        <div class="form-group">
            <label>Fecha</label>
            <input type="date" name="date" required value="{{ $activity->date }}">
        </div>

        <div class="form-group">
            <label>Nota (Opcional)</label>
            <textarea name="note" rows="3">{{ $activity->note }}</textarea>
        </div>

        <button type="submit" class="btn-update">Actualizar Cambios</button>
        <a href="{{ route('subjects.show', $activity->subject_id) }}" class="btn-cancel">Cancelar y Volver</a>
    </form>
</div>

</body>
</html>