<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetRecord extends Model
{
    protected $table = 'b0615_record';

    protected $fillable = ['budget_name', 'period_label', 'variance_amt', 'priority_band', 'channel_name', 'approved_flag'];

    protected $casts = ['variance_amt' => 'decimal:2', 'approved_flag' => 'boolean'];
}
