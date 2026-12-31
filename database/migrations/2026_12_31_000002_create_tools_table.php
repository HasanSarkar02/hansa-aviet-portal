<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('station_code', 10)->index();
            $table->string('tool_no')->index();
            $table->string('control_no')->nullable();
            $table->string('specification')->nullable();
            $table->string('part_description')->nullable();
            $table->string('serial_no')->nullable();
            $table->string('status')->nullable();
            $table->string('application')->nullable();
            $table->string('position')->nullable();
            $table->string('domain')->nullable();
            $table->date('calibration_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('periodic_maintenance')->nullable();
            $table->string('certificates')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
