<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chemicals', function (Blueprint $table) {
            $table->id();
            $table->string('station_code', 10)->index();
            $table->string('control_no')->nullable();
            $table->string('specification')->nullable();
            $table->string('part_description')->nullable();
            $table->string('status')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('lot_batch_no')->nullable();
            $table->string('applicable')->nullable();
            $table->string('quantity')->nullable();
            $table->date('use_date')->nullable();
            $table->string('vendor')->nullable();
            $table->string('position')->nullable();
            $table->string('msds')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chemicals');
    }
};
