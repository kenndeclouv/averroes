<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeeCommitment extends Model
{
    protected $fillable = [
        'student_id',
        'laundry_fee',
        'initial_fee',
        'monthly_spp_fee',
        'reregistration_fee',
        'start_period',
        'total_years',
        'notes',
    ];

    protected $casts = [
        'start_period' => 'date',
    ];

    public function Student()
    {
        return $this->belongsTo(Student::class)->withoutGlobalScope('excludeSuperAdmin');
    }

    public function Payments()
    {
        return $this->hasMany(StudentFeePayment::class, 'commitment_id');
    }

    public function getTotalMonthlyAttribute(): int
    {
        return (int) $this->monthly_spp_fee + (int) $this->laundry_fee;
    }
}
