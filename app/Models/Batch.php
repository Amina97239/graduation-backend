<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = ['year_id', 'department_id', 'name'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'year_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
