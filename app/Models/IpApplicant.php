<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpApplicant extends Model
{
    use HasFactory;

    protected $table = 'ip_applicants'; 

    protected $fillable = [
        // Step 1 fields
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
        'purpose',           // 🟢 bagong field
        'purpose_others',    // 🟢 bagong field
        'spouse_first_name', // 🟢 bagong field
        'spouse_last_name',  // 🟢 bagong field
        'height_waiver',     // 🟢 bagong field (JSON)

        // Step 2 fields
        'educational_attainment',
        'degree_obtained',
        'father_name',
        'father_ipgroup',
        'father_origin',
        'mother_name',
        'mother_ipgroup',
        'mother_origin',
        'father_grandfather_name',
        'father_grandfather_ipgroup',
        'father_grandfather_origin',
        'father_grandmother_name',
        'father_grandmother_ipgroup',
        'father_grandmother_origin',
        'mother_grandfather_name',
        'mother_grandfather_ipgroup',
        'mother_grandfather_origin',
        'mother_grandmother_name',
        'mother_grandmother_ipgroup',
        'mother_grandmother_origin',
        'land_matter',
        'homestead_no',
        'lot_no',
        'issuance_date',
        'area',
        'location',
        'applicant_name',
        'date_accomplishment',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'census_date' => 'date',
        'height_waiver' => 'array', // JSON cast para sa Laravel
        'land_matter' => 'boolean', // Step 2 boolean field
        'date_accomplishment' => 'date', // Step 2 date
        'issuance_date' => 'date', // Step 2 date
    ];
}
