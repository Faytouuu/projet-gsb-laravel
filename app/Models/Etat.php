<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etat extends Model
{
    protected $table = 'Etat';
    protected $primaryKey = 'id_etat';
    public $timestamps = false;
}
