<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_bills', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->decimal('hours', 12, 2)->default(0);
            $table->decimal('rate', 12, 2)->default(0);
            $table->boolean('billed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_bills');
    }
};
