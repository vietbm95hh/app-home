<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstantsModel extends Model
{
    //
    protected $table = 'constants';
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'uuid';
    protected $fillable = [
        'key',
        'value',
        'description',
    ];
}
