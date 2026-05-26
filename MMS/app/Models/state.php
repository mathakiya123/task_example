<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class state extends Model
{
    /** @use HasFactory<\Database\Factories\StateFactory> */
    use HasFactory;
    protected $table="states";
    protected $fillable = [

        'country_id',
        'state',
        'state_code',
        'created_by',
        'modified_by',
    ];

    public function country()
    {
        return $this->belongsTo(country::class);
    }

    public function cities()
    {
        return $this->hasMany(city::class);
    }

}
