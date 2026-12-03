<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetCash extends Model
{
    protected $table = 'b0615_cash';

    protected $fillable = ['money_title', 'tax_amount', 'money_state', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
