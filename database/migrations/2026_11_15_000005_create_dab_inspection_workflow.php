<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The inspection work of Da Afghanistan Bank: its own list of designations and its own team
 * (managed by the head of inspection, not by Fida Technologies), and the inspections it opens
 * on a Sarafi with their findings.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dab_designations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('name_local', 150)->nullable();
            $table->unsignedInteger('rank')->default(0);                    // order in lists: smaller first
            $table->timestamps();
        });

        Schema::table('inspectors', function (Blueprint $table) {
            $table->string('role', 12)->default('inspector')->after('email'); // head: manages the team and closes inspections
            $table->foreignId('designation_id')->nullable()->after('role')->constrained('dab_designations')->nullOnDelete();
            $table->string('phone', 40)->nullable()->after('position');
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained()->nullOnDelete();   // who opened it
            $table->foreignId('assigned_to')->nullable()->constrained('inspectors')->nullOnDelete();
            $table->string('title', 200);
            $table->string('kind', 12)->default('routine');                 // routine, special, followup
            $table->string('branch_name', 150)->nullable();                 // empty: the whole Sarafi
            $table->date('period_from')->nullable();
            $table->date('period_to')->nullable();
            $table->string('status', 12)->default('open')->index();         // open, review, closed
            $table->string('result', 16)->nullable();                       // satisfactory, observations, violations
            $table->text('summary')->nullable();
            $table->date('opened_on');
            $table->date('due_on')->nullable();
            $table->date('closed_on')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('inspectors')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('inspection_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained()->nullOnDelete();
            $table->string('severity', 10)->default('note');                // note, minor, major, critical
            $table->string('area', 60)->nullable();                         // what it is about: KYC, exchanges, remittances ...
            $table->text('body');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_findings');
        Schema::dropIfExists('inspections');
        Schema::table('inspectors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('designation_id');
            $table->dropColumn(['role', 'phone']);
        });
        Schema::dropIfExists('dab_designations');
    }
};
