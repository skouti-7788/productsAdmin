<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscriptions extends Model
{
    protected $table = 'inscriptions';
    protected $fillable = [
        'name',
        'email',
        'age',
        'telephone',
        'password',
    ];
}
