<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\IpApplicant;
use App\Models\IpRecord;
use App\Models\CoCApplication; // Make sure this model exists

class IpAccount extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'ip_accounts';

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'contact',
        'address',           
        'province_code',
        'province_name',
        'municipality_code',
        'municipality_name',
        'barangay_code',
        'barangay_name',
        'tribe',
        'leader',
        'password',
        'status',

        // New fields for document OCR
        'document_path',      // path to uploaded document
        'document_text',      // extracted OCR text
    ];

    // 🔹 Relationship to applications (IpApplicants table)
    public function application()
    {
        return $this->hasOne(IpApplicant::class, 'name', 'name');
    }

    // 🔹 Relationship to records (IpRecords table)
    public function record()
    {
        return $this->hasOne(IpRecord::class, 'name', 'name');
    }

    // 🔹 Relationship to CoC applications
    public function cocApplications()
    {
        return $this->hasMany(CoCApplication::class, 'user_id', 'id');
    }

    // 🔹 Convenience relationship for latest CoC application
    public function latestCoCApplication()
    {
        return $this->hasOne(CoCApplication::class, 'user_id', 'id')->latestOfMany();
    }

    // 🔹 Full name accessor
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
