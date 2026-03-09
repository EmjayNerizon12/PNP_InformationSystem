<?php

namespace App\Models\Dropdown;

use App\Models\PersonnelFirearm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Firearm extends Model
{
    use HasFactory;

    protected $primaryKey = 'firearm_id';

    protected $guarded = [];

    public function personnelFirearms(): HasMany
    {
        return $this->hasMany(PersonnelFirearm::class, 'firearm_id', 'firearm_id');
    }
}
