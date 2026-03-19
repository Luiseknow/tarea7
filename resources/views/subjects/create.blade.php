<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Materia</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f4f9; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-save { background: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<div class="card">
    <h2>Registrar Materia</h2>
    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf
        <label>Nombre de la materia:</label>
        <input type="text" name="name" placeholder="Ej: Programación Web" required>
        
        <button type="submit" class="btn-save">Guardar Materia</button>
        <a href="{{ route('subjects.index') }}" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none;">Cancelar</a>
    </form>
</div>

</body>
</html>