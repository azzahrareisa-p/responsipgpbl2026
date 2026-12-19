<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    protected $table = 'rute';
    protected $guarded = [];

    public function situs()
    {
        return $this->belongsToMany(Situs::class, 'rute_situs', 'rute_id', 'situs_id')
            ->withPivot('urutan')
            ->orderBy('rute_situs.urutan');
    }
}
