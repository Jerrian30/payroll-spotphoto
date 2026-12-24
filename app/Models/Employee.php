<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'employee_code',
        'name',
        'business_unit_id',
        'position_id',
        'weekday_rate',
        'weekend_rate',
        'status',
    ];

    protected $casts = [
        'weekday_rate' => 'integer',
        'weekend_rate' => 'integer',
    ];

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function payrolls(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Payroll::class);
}

public function eomScores(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(EomScore::class);
}
}
