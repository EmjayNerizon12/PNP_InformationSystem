<?php

namespace App\Models;

use App\Models\Dropdown\EligibilityType;
use App\Models\Dropdown\Rank;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelEmployment extends Model
{
    use HasFactory;

    protected $table = 'personnel_employment';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_entered_service' => 'date',
            'last_promotion_date' => 'date',
            'highest_mandatory_training_date' => 'date',
        ];
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'personnel_id', 'personnel_id');
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class, 'rank_id', 'rank_id');
    }

    public function eligibilityType(): BelongsTo
    {
        return $this->belongsTo(EligibilityType::class, 'eligibility_id', 'eligibility_id');
    }
}

