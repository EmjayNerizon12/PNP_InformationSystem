<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personnel extends Model
{
    use HasFactory;

    protected $table = 'personnel';

    protected $primaryKey = 'personnel_id';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'birthday' => 'date',
            'weight' => 'decimal:2',
        ];
    }

    public function employment(): HasOne
    {
        return $this->hasOne(PersonnelEmployment::class, 'personnel_id', 'personnel_id');
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(PersonnelTraining::class, 'personnel_id', 'personnel_id');
    }

    public function firearms(): HasMany
    {
        return $this->hasMany(PersonnelFirearm::class, 'personnel_id', 'personnel_id');
    }
}
