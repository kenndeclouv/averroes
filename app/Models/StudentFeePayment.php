<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFeePayment extends Model
{
    protected $fillable = [
        'student_id',
        'commitment_id',
        'category',
        'label',
        'year_level',
        'period_date',
        'amount_due',
        'amount_paid',
        'paid_at',
        'proof_file',
        'source',
        'status',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected $casts = [
        'period_date' => 'date',
        'paid_at' => 'date',
        'approved_at' => 'datetime',
    ];

    public function Student()
    {
        return $this->belongsTo(Student::class)->withoutGlobalScope('excludeSuperAdmin');
    }

    public function Commitment()
    {
        return $this->belongsTo(StudentFeeCommitment::class, 'commitment_id');
    }

    public function Approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getProofUrlAttribute(): ?string
    {
        if (empty($this->proof_file)) {
            return null;
        }
        return asset('storage/uploads/payment_proofs/' . basename($this->proof_file));
    }
}
