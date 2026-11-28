<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A tick is for one branch of a Sarafi, not for the whole Sarafi: the branches are in different
 * provinces and are inspected by different inspectors. The ticks made before this (for a whole
 * Sarafi) said more than was inspected, so they are taken away.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('inspection_marks')->delete();
        Schema::table('inspection_marks', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->default(0)->after('tenant_id');   // the branch in the books of the Sarafi
            $table->string('branch_name', 150)->nullable()->after('branch_id');
            $table->string('province', 100)->nullable()->after('branch_name');
            // the new index first: the link to the Sarafi leans on an index that starts with tenant_id
            $table->unique(['tenant_id', 'branch_id', 'year', 'quarter'], 'inspection_marks_branch_unique');
        });
        Schema::table('inspection_marks', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'year', 'quarter']);
        });
    }

    public function down(): void
    {
        DB::table('inspection_marks')->delete();
        Schema::table('inspection_marks', function (Blueprint $table) {
            $table->unique(['tenant_id', 'year', 'quarter']);
        });
        Schema::table('inspection_marks', function (Blueprint $table) {
            $table->dropUnique('inspection_marks_branch_unique');
            $table->dropColumn(['branch_id', 'branch_name', 'province']);
        });
    }
};
