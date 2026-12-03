<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0733_record', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->string('bin_code');
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->unsignedInteger('odometer_km')->default(0);
            $table->string('owner_name');
            $table->string('location_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0733_record');
    }
};
