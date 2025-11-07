<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Cuenta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cuentas';

    protected $fillable = [
        'uuid',
        'nombre',
        'descripcion',
        'plan',
        'fecha_apertura',
        'estado',
    ];

    protected $casts = [
        'fecha_apertura' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // 🔗 Relación con usuarios
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'cuenta_usuario')
            ->withPivot('tipo', 'activo')
            ->withTimestamps();
    }

    // 🔗 Accesor útil: dueños
    public function duenos()
    {
        return $this->usuarios()->wherePivot('tipo', 'dueño');
    }
}
