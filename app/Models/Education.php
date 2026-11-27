<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'period',
        'location',
        'gpa',
        'description',
        'areas_of_interest',
        'sort_order',
    ];

    protected $casts = [
        'areas_of_interest' => 'array',
        'sort_order' => 'integer',
    ];
}
