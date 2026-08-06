<?php

namespace App\Models\Demographics;

use App\Models\Addresses\Address;
use App\Models\Phones\Phone;
use Database\Factories\Demographics\DemographicsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'first_name',
    'last_name',
    'birthdate',
    'middle_name',
    'social_security',
    'gender',
    'education_level',
    'avatar',
])]
class Demographics extends Model
{
    /** @use HasFactory<DemographicsFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'social_security' => 'encrypted',
        ];
    }

    public function demographicable(): MorphTo
    {
        return $this->morphTo();
    }

    public function address(): HasOne
    {
        return $this->hasOne(Address::class);
    }

    public function phone(): HasOne
    {
        return $this->hasOne(Phone::class);
    }
}
