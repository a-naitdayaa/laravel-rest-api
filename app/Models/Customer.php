<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'first_name',
        'last_name',
        'company',
        'country',
        'city',
        'Phone1',
        'Phone2',
        'email',
        'subscription_date',
        'website',
    ];
}
