<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'title', 'content', 'created_by_assistant_id'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function assistant()
    {
        return $this->belongsTo(User::class, 'created_by_assistant_id');
    }
}
