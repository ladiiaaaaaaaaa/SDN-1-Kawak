<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'vision',
        'mission',
        'logo',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'website',
        'principal_name',
        'npsn',
        'founded_year',
        'accreditation',
    ];
}
