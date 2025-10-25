<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublishedResearch extends Model
{
    use HasFactory;

    protected $table = 'published_researches'; // 👈 siguradong tama na

    protected $fillable = [
        'title',
        'abstract',
        'pdf_path',
        'dataset_path',
        'researchers',
        'research_defense_id',
        'pdf_file',
        'dataset_file',

    ];

    protected $casts = [
        'researchers' => 'array',
    ];
}
