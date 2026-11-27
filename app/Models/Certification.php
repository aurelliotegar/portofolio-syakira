<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'badge',
        'issuer',
        'year',
        'image',
        'pdf_path',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
