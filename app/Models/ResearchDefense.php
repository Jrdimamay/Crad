<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResearchDefense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'research_title',
        'member1',
        'member2',
        'member3',
        'member4',
        'member5',
        'group_number',
        'program',
        'phase',
        'defense_date',
        'status',
        'coordinator',
        'year',
    ];
    
    
}
