<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Situs extends Model
{
    protected $table = 'situs';
    protected $guarded = [];

    public function rute()
    {
        return $this->belongsToMany(Rute::class, 'rute_situs', 'situs_id', 'rute_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) return null;
        return str_starts_with($this->foto, 'http') ? $this->foto : asset('img/' . $this->foto);
    }
}
