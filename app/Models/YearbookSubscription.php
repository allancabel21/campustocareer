<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class YearbookSubscription extends Model
{
    protected $fillable = [
        'graduate_id',
        'amount',
        'payment_method',
        'payment_reference',
        'payment_proof',
        'status',
        'subscription_date',
        'yearbook_year',
        'notes',
        'payment_date',
        'verified_at',
        'verified_by',
        
        // Personal Information
        'full_name',
        'student_id',
        'course_degree',
        'batch_year',
        'date_of_birth',
        'gender',
        'contact_number',
        'email_address',
        'address',
        
        // Professional Information
        'current_occupation',
        'company_organization',
        'position_job_title',
        'industry',
        'work_address',
        'years_experience',
        
        // Additional Details
        'skills_expertise',
        'achievements_awards',
        'subscription_reason',
    ];

    protected $casts = [
        'subscription_date' => 'date',
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    // Relationships
    public function graduate(): BelongsTo
    {
        return $this->belongsTo(Graduate::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    // Accessors
    public function getFormattedAmountAttribute()
    {
        return '₱' . number_format($this->amount, 2);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Pending Payment',
            'paid' => 'Payment Received',
            'verified' => 'Active',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status)
        };
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'gcash' => 'GCash',
            'paymaya' => 'PayMaya',
            'bank_transfer' => 'Bank Transfer',
            'cash' => 'Cash',
            'other' => 'Other',
            default => ucfirst($this->payment_method ?? 'Not specified')
        };
    }

    public function getIsActiveAttribute()
    {
        return $this->status === 'verified';
    }

    // Methods
    public function isActive()
    {
        return $this->is_active;
    }

    // Static methods
    public static function getSubscriptionPricing()
    {
        return [
            'amount' => 3000.00,
            'description' => 'Yearbook subscription with alumni directory access'
        ];
    }
}



