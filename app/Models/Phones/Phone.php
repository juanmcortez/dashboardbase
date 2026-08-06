<?php

namespace App\Models\Phones;

use App\Models\Demographics\Demographics;
use Database\Factories\Phones\PhoneFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'demographics_id',
    'country_code',
    'number',
    'type',
])]
class Phone extends Model
{
    /** @use HasFactory<PhoneFactory> */
    use HasFactory;

    public function demographics(): BelongsTo
    {
        return $this->belongsTo(Demographics::class);
    }
}
