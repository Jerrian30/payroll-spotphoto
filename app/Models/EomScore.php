<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EomScore extends Model
{
    protected $fillable = [
        'employee_id',
        'period_month',
        'period_year',
        'quality_score',
        'service_score',
        'initiative_score',
    ];

    protected $casts = [
        'period_month' => 'integer',
        'period_year' => 'integer',
        'quality_score' => 'integer',
        'service_score' => 'integer',
        'initiative_score' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
