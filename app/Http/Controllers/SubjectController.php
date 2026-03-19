<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // Mostrar todas las materias
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    // Formulario para registrar una nueva materia
    public function create()
    {
        return view('subjects.create');
    }

    // Guardar la materia en la base de datos
    public function store(Request $request)
    {
        Subject::create($request->all());
        return redirect()->route('subjects.index');
    }

    // AL DAR CLIC EN UNA MATERIA: Mostrar la materia y sus calificaciones
    public function show(Subject $subject)
    {
        // Traemos la materia y sus actividades gracias a la relación del Modelo
        $activities = $subject->activities; 
        return view('subjects.show', compact('subject', 'activities'));
    }

    // Eliminar la materia (esto borrará también sus calificaciones por el 'cascade')
    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index');
    }
}