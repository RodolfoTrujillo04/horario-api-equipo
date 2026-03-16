<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Edificio;

class Aula extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','capacidad','edificio_id'];

    public function edificio()
    {
        return $this->belongsTo(Edificio::class);
    }
}