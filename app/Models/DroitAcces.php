<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DroitAcces extends Model
{
    protected $table = 't_droit_acess';
    protected $fillable = ['r_type_droit', 'r_description'];
}
