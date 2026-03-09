<?php

namespace App\Models;

use App\Models\Dropdown\Course;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelTraining extends Model
{
    use HasFactory;

    protected $table = 'personnel_training';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'completion_date' => 'date',
        ];
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'personnel_id', 'personnel_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }
}
