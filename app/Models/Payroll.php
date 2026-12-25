<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id',
        'period_month',
        'period_year',
        'weekday_total_days',
        'weekday_holidays',
        'weekday_paid_days',
        'weekday_rate',
        'weekday_total',
        'weekend_total_days',
        'weekend_holidays',
        'weekend_paid_days',
        'weekend_rate',
        'weekend_total',
        'gross_amount',
        'deduction_amount',
        'net_amount',
        'sanction_amount',
        'status',
        'late_minutes',
        'advance_amount',
        
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }
}