<?php

namespace App\Models;

use App\Models\Dropdown\Firearm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelFirearm extends Model
{
    use HasFactory;

    protected $table = 'personnel_firearm';

    protected $guarded = [];

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'personnel_id', 'personnel_id');
    }

    public function firearm(): BelongsTo
    {
        return $this->belongsTo(Firearm::class, 'firearm_id', 'firearm_id');
    }
}
