<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';
    protected $primaryKey = 'id_jabatan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id_jabatan',
        'nama_jabatan',
        'keterangan',
        'status',
        'level',
    ];

    /**
     * Get the route key for implicit model binding
     */
    public function getRouteKeyName()
    {
        return 'id_jabatan';
    }

    /**
     * Get the value of the model's route key
     */
    public function getRouteKey()
    {
        return $this->getAttribute($this->getRouteKeyName());
    }

    public function guru()
    {
        return $this->hasMany(Guru::class, 'id_jabatan', 'id_jabatan');
    }
}
