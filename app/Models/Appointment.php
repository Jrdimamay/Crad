<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

  protected $fillable = [
        'student_num',
        'student_name',
        'research_title',
        'phase',
        'gender',
        'program_level',
        'program',
        'date_of_appointment',
        'status',
        'or_number',
        'group_number',
    ];

        public function getRoleFormattedAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->role));
    }
    

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_num', 'student_num');
    }
}
