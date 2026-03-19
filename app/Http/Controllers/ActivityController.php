<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Formulario para crear una nueva nota (recibe el ID de la materia)
    public function create(Request $request)
    {
        $subject_id = $request->subject_id;
        return view('activities.create', compact('subject_id'));
    }

    // Guardar la nota
    public function store(Request $request)
    {
        Activity::create($request->all());
        // Regresa a la vista de la materia específica
        return redirect()->route('subjects.show', $request->subject_id);
    }

    // Formulario para editar nota
    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    // Actualizar nota
    public function update(Request $request, Activity $activity)
    {
        $activity->update($request->all());
        return redirect()->route('subjects.show', $activity->subject_id);
    }

    // Eliminar nota
    public function destroy(Activity $activity)
    {
        $subject_id = $activity->subject_id;
        $activity->delete();
        return redirect()->route('subjects.show', $subject_id);
    }
}