<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 1. Make sure this line is imported at the top!
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
        'attachment_path',          // 💡 ADD THIS LINE
        'attachment_original_name', // 💡 ADD THIS LINE
    ];
    /**
     * Define the inverse One-to-Many relationship (Task belongs to a User)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 2. Define the Many-to-Many relationship: A Task can have many Tags
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
