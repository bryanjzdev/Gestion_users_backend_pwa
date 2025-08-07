<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clases extends Model
{
    use HasFactory;

    protected $table = 'clases';

    protected $fillable = [
        'fecha',
        'id_profesor',
        'tipo',
        'lugares',
        'lugares_ocupados',
        'lugares_disponibles',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function profesor()
    {
        return $this->belongsTo(User::class, 'id_profesor');
    }

    public function asistencias()
    {
        return $this->hasMany(Attendance::class, 'id_clase');
    }
}