<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'ID_MAPEL';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_MAPEL',
        'NAMA_MAPEL',
        'JUMLAH_JAM',
        'STATUS',
    ];

    /**
     * Get the route key for implicit model binding
     */
    public function getRouteKeyName()
    {
        return 'ID_MAPEL';
    }

    /**
     * Get the value of the model's route key
     */
    public function getRouteKey()
    {
        return $this->getAttribute($this->getRouteKeyName());
    }

    public function mengajar()
    {
        return $this->hasMany(Mengajar::class, 'ID_MAPEL', 'ID_MAPEL');
    }
}
