<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mengajar extends Model
{
    use HasFactory;

    protected $table = 'mengajar';
    protected $primaryKey = 'id_mengajar';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_mapel',
        'semester',
        'tahun_ajaran',
    ];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function guru()
    {
        return $this->belongsToMany(Guru::class, 'melaksanakan', 'id_mengajar', 'id_guru');
    }
}
