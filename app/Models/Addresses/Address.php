<?php

namespace App\Models\Addresses;

use App\Models\Demographics\Demographics;
use Database\Factories\Addresses\AddressFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'demographics_id',
    'line1',
    'line2',
    'city',
    'state',
    'postal_code',
    'country',
])]
class Address extends Model
{
    /** @use HasFactory<AddressFactory> */
    use HasFactory;

    public function demographics(): BelongsTo
    {
        return $this->belongsTo(Demographics::class);
    }
}
