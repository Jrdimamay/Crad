<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_no',
        'student_name',
        'num',
        'year',
        'gender',
        'section',
        'contact',
        'student_email',
        'level',
        'amount',
        'receipt_path',
        'status',
    ];
}
