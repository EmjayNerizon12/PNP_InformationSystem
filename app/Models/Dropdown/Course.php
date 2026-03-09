<?php

namespace App\Models\Dropdown;

use App\Models\PersonnelTraining;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $primaryKey = 'course_id';

    protected $guarded = [];

    public function personnelTrainings(): HasMany
    {
        return $this->hasMany(PersonnelTraining::class, 'course_id', 'course_id');
    }
}
