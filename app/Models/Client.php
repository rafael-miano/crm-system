<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\SupportLevel;

class Client extends Model
{
    protected $fillable = [
        'user_id',
        'c_first_name',
        'c_last_name',
        'email_address',
        'address',
        'postal_code',
        'business_name',
        'mailing_address',
        'status',
        'a_first_name',
        'a_last_name',
        'landline',
        'mobile',
        'website',
        'price',
        'custom_price',
        'support_level',
        'personal_notes',
    ];

    protected $casts = [
        // store enum name string; format in table when displaying
    ];

    public function getFullNameAttribute()
    {
        return $this->c_first_name . ' ' . $this->c_last_name;
    }

    public function getAuthorityFullNameAttribute()
    {
        return $this->a_first_name . ' ' . $this->a_last_name;
    }
    
    public function getFullAddressAttribute()
    {
        $streetAddress = $this->attributes['address'] ?? '';
        $postalCode = $this->attributes['postal_code'] ?? '';

        return trim($streetAddress . ' ' . $postalCode);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
