<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IpAccount extends Authenticatable
{
    use HasFactory;

    protected $table = 'ip_accounts';

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'contact',
        'address',
        'tribe',
        'leader',
        'password',
        'status',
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

    // 🔹 Full name accessor
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
