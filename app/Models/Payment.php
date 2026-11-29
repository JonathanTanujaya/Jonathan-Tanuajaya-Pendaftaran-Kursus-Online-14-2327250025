<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'enrollment_id',
        'amount',
        'bank_name',
        'account_holder',
        'proof_path',
        'paid_at',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => VerificationStatus::PENDING->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'date',
            'status' => VerificationStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
