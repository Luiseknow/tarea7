<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Materia</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f4f9; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
        h2 { color: #333; }
        input { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-update { background: #ffc107; color: black; border: none; padding: 10px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-update:hover { background: #e0a800; }
        .btn-cancel { display: block; text-align: center; margin-top: 10px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Editar Materia</h2>
    
    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT') <label>Nombre de la materia:</label>
        <input type="text" name="name" value="{{ $subject->name }}" required>
        
        <button type="submit" class="btn-update">Actualizar Nombre</button>
        <a href="{{ route('subjects.index') }}" class="btn-cancel">Cancelar y volver</a>
    </form>
</div>

</body>
</html>