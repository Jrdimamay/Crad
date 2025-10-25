<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'target_role',
        'image',       // ✅ added
        'attachment',  // ✅ added
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Check if announcement is visible to a given user
    public function isVisibleTo(User $user): bool
    {
        return $this->target_role === 'all' || $this->target_role === $user->role;
    }
}
