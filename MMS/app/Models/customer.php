<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;
    protected $table="customers";
    
    protected $fillable = [

        'customer_code',

        'customer',

        'address',

        'country_id',

        'state_id',

        'city_id',

        'pincode',

        'phone_no',

        'email',

        'web_address',

        'gstin',

        'pan',

        'payment_terms',

        'created_by',

        'modified_by'

    ];

public function country()
    {
        return $this->belongsTo(Country::class);
    }



    public function state()
    {
        return $this->belongsTo(State::class);
    }


    public function city()
{
    return $this->belongsTo(City::class);
}

public function contacts()
{
    return $this->hasMany(CustomerContact::class);
}


}
