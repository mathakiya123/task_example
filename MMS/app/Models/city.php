<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class city extends Model
{
    /** @use HasFactory<\Database\Factories\CityFactory> */
    use HasFactory;
    protected $table="cities";
    protected $fillable = [
        'state_id',
        'city',
        'created_by',
        'modified_by',   
];

    public function state()
    {
        return $this->belongsTo(state::class);
    }


}
