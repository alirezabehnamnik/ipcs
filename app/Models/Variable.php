<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Variable extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'variables';

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'title', 'type', 'value'
    ];

}
