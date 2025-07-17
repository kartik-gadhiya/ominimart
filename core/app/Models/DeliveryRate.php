<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRate extends Model
{
    protected $fillable = [
        'country_id',
        'first_item_charge',
        'additional_item_charge',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
