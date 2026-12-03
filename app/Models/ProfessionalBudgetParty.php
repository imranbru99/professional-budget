<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetParty extends Model
{
    protected $table = 'b0615_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'priority_band', 'handler_name', 'external_ref'];

    protected $casts = [];
}
