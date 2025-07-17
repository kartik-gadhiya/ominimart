<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['name'];

    // Relationships
    public function deliveryRates()
    {
        return $this->hasMany(DeliveryRate::class);
    }
}
