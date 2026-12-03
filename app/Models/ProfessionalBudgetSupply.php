<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBudgetSupply extends Model
{
    protected $table = 'b0615_supply';

    protected $fillable = ['supplier_name', 'contact_name', 'min_order', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
