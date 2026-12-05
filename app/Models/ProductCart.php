<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCart extends Model
{
    protected $guarded = [];
    protected $casts = [
    'quantity' => 'integer',
 ];
}
