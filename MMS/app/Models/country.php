<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class country extends Model
{
    /** @use HasFactory<\Database\Factories\CountryFactory> */
    use HasFactory;

    protected $fillable = [
        'country',
        'created_by',
        'modified_by',
    ];

    protected $table="countries";

    public function states()
    {
        return $this->hasMany(State::class);
    }


}
