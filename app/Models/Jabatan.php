<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';
    protected $primaryKey = 'ID_JABATAN';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_JABATAN',
        'NAMA_JABATAN',
        'KETERANGAN',
        'STATUS',
        'LEVEL',
    ];

    /**
     * Get the route key for implicit model binding
     */
    public function getRouteKeyName()
    {
        return 'ID_JABATAN';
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
        return $this->hasMany(Guru::class, 'ID_JABATAN', 'ID_JABATAN');
    }
}
