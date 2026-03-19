<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Calificación</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f9f9f9; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #28a745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-cancel { display: block; text-align: center; margin-top: 10px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>Registrar Calificación</h2>
    
    <form action="{{ route('activities.store') }}" method="POST">
        @csrf
        <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

        <div class="form-group">
            <label>Tipo de Actividad</label>
            <select name="type" required>
                <option value="Tarea">Tarea</option>
                <option value="Actividad">Actividad</option>
                <option value="Examen Rápido">Examen Rápido</option>
                <option value="Examen Parcial">Examen Parcial</option>
                <option value="Proyecto">Proyecto</option>
            </select>
        </div>

        <div class="form-group">
            <label>Calificación (0 - 100)</label>
            <input type="number" name="grade" step="0.01" min="0" max="100" required placeholder="Ej: 95.5">
        </div>

        <div class="form-group">
            <label>Fecha</label>
            <input type="date" name="date" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="form-group">
            <label>Nota (Opcional)</label>
            <textarea name="note" rows="3" placeholder="Comentario sobre la actividad..."></textarea>
        </div>

        <button type="submit" class="btn-save">Guardar Calificación</button>
        <a href="{{ url()->previous() }}" class="btn-cancel">Cancelar</a>
    </form>
</div>

</body>
</html>