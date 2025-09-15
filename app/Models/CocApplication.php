<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CocApplication extends Model
{
    protected $fillable = [
        'user_id',
        'step1',
        'step2',
        'step3',
        'step4',
        'applicant_picture',
        'signature',
        'tribal_certificate',
        'tribe',
        'status',
        'remarks'
    ];

    protected $casts = [
        'step1' => 'array',
        'step2' => 'array',
        'step3' => 'array',
        'step4' => 'array',
        'submitted_at' => 'datetime',
    ];

    // 🔹 Relationship to IpAccount (the "user")
    public function user()
    {
        return $this->belongsTo(IpAccount::class, 'user_id', 'id');
    }
}
