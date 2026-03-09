<?php

namespace App\Models\Dropdown;

use App\Models\PersonnelEmployment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    use HasFactory;

    protected $primaryKey = 'rank_id';

    protected $guarded = [];

    public function personnelEmployments(): HasMany
    {
        return $this->hasMany(PersonnelEmployment::class, 'rank_id', 'rank_id');
    }
}
