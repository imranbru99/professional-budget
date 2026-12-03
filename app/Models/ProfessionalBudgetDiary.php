<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetDiary extends Model
{
    protected $table = 'b0615_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'witness_name', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
