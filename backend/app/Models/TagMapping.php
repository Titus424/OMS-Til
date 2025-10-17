<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TagMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'shopify_tag',
    ];
}
