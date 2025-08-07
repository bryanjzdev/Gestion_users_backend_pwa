<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'correo_electronico',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function membresias()
    {
        return $this->hasMany(Membership::class, 'id_usuario');
    }

    public function clasesComoProfesor()
    {
        return $this->hasMany(Clases::class, 'id_profesor');
    }

    public function asistencias()
    {
        return $this->hasMany(Attendance::class, 'id_usuario');
    }

    public function pagos()
    {
        return $this->hasMany(Payment::class, 'id_usuario');
    }
}