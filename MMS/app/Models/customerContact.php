<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customerContact extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerContactFactory> */
    use HasFactory;

    protected $table="customer_contacts";
protected $fillable = [

        'customer_id',

        'contact_person',

        'designation',

        'phone_no',

        'mobile_no',

        'email_id',

        'send_sms_report',

        'send_sms_invoice',

        'send_email_report',

        'send_email_invoice',

        'created_by',

        'modified_by'

    ];

    

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
}
