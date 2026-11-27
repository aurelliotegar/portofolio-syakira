<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'period',
        'company',
        'role',
        'summary',
        'sections',
        'icon',
        'icon_style',
        'photo_count',
        'button_label',
        'button_icon',
        'certificate_pdf',
        'certificate_label',
        'photos',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sections' => 'array',
        'photos' => 'array',
        'photo_count' => 'integer',
        'sort_order' => 'integer',
    ];
}
