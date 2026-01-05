<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    protected $primaryKey = 'ID_GURU';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_GURU',
        'NIP',
        'NAMA',
        'ID_JABATAN',
        'ID_UNIT',
        'STATUS',
        'NO_HP',
    ];

    /**
     * Get the route key for implicit model binding
     */
    public function getRouteKeyName()
    {
        return 'ID_GURU';
    }

    /**
     * Get the value of the model's route key
     */
    public function getRouteKey()
    {
        return $this->getAttribute($this->getRouteKeyName());
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'ID_JABATAN', 'ID_JABATAN');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'ID_UNIT', 'ID_UNIT');
    }

    public function melaksanakan()
    {
        return $this->belongsToMany(Mengajar::class, 'melaksanakan', 'ID_GURU', 'ID_MENGAJAR');
    }
}

