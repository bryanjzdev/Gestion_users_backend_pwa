<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'id_usuario',
        'id_membresia',
        'id_clase',
        'monto',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function membresia()
    {
        return $this->belongsTo(Membership::class, 'id_membresia');
    }

    public function clase()
    {
        return $this->belongsTo(Clases::class, 'id_clase');
    }
}