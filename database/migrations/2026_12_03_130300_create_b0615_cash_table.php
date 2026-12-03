<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0615_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('money_state');
            $table->string('reference_code');
            $table->string('currency_code');
            $table->text('money_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0615_cash');
    }
};
