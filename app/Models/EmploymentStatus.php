<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmploymentStatus extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'contract_start_date',
        'contract_end_date',
        'business_start_time',
        'business_end_time',
        'coretime_start_time',
        'coretime_end_time',
        'night_shift_start_time',
        'night_shift_end_time',
        'break_minute',
        'holiday_type',
        'legal_holiday',
        'non_legal_holiday',
        'work_deadline_date',
        'initial_calculation_day_of_week',
        'initial_calculation_month',
        'initial_calculation_day',
        'overtime_calculation_day',
        'overtime_calculation_month',
        'counted_unfilled_overtime',
        'flex_type',
    ];

    protected $casts = [
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'legal_holiday' => 'array',
        'non_legal_holiday' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}