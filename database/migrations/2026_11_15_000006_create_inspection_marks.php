<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The bank ticks a Sarafi as inspected for a quarter of the Solar Hijri year, or for the whole
 * year (quarter 0). One tick for a Sarafi and a period; the coverage reports are read from here.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');                           // Solar Hijri, e.g. 1405
            $table->unsignedTinyInteger('quarter');                         // 1 to 4; 0 is the whole year
            $table->foreignId('inspector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inspection_id')->nullable()->constrained()->nullOnDelete();   // the inspection it came from, if any
            $table->string('result', 16)->nullable();                       // satisfactory, observations, violations
            $table->string('note', 500)->nullable();
            $table->date('marked_on');
            $table->timestamps();
            $table->unique(['tenant_id', 'year', 'quarter']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_marks');
    }
};
