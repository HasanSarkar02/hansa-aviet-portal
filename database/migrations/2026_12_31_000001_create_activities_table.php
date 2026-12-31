<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('station_code', 10)->index();
            $table->date('flight_date')->index();
            $table->string('flight_number')->nullable();
            $table->string('operator')->nullable();
            $table->string('aircraft_reg')->nullable();
            $table->string('aircraft_type')->nullable();
            $table->string('sta_gmt')->nullable();
            $table->string('ata_gmt')->nullable();
            $table->string('std_gmt')->nullable();
            $table->string('atd_gmt')->nullable();
            $table->string('time_elapsed')->nullable();
            $table->string('oil_uplift')->nullable();
            $table->string('hyd_uplift')->nullable();
            $table->string('sector')->nullable();
            $table->string('defects')->nullable();
            $table->string('etops')->nullable();
            $table->string('daily_check')->nullable();
            $table->string('weekly_check')->nullable();
            $table->string('tech_log')->nullable();
            $table->string('extra_services')->nullable();
            $table->string('cs_mh')->nullable();
            $table->string('mex_mh')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
