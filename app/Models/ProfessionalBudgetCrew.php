<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetCrew extends Model
{
    protected $table = 'b0615_crew';

    protected $fillable = ['crew_name', 'hours_week', 'station_name', 'review_on', 'overtime_ok', 'crew_note'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
