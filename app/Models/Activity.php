<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    // Esto permite que el controlador guarde los datos
    protected $fillable = ['subject_id', 'type', 'grade', 'date', 'note'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}