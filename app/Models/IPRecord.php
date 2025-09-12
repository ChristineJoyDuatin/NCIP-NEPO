<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IPRecord extends Model
{
    use HasFactory;

    // Define the table name explicitly
    protected $table = 'ip_records';

    // Mass assignable fields
    protected $fillable = [
        'first_name',
        'last_name',
        'sex',
        'ip_group',
        'birth_date',
        'origin_province',
        'origin_municipality',
        'origin_barangay',
        'province',
        'municipality',
        'barangay',
        'census_date',
        'civil_status',
        'religion',
        'ncip_number',
        'occupation',
        'income',
        'pwd',
        'educational_level',
        'degree',
        'image',
        'is_archived',
    ];

    // Cast fields to proper types
    protected $casts = [
        'birth_date' => 'date',
        'census_date' => 'date',
        'is_archived' => 'boolean',
    ];
}
