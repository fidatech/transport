<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** People of the Sarafi, their month, their pay; profit handed to partners; suspicious transaction reports. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('name_local', 150)->nullable();
            $table->unsignedTinyInteger('level')->default(3);          // 1 supervisory board, 2 officers, 3 staff: the organisation chart is drawn from this
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->string('father_name', 150)->nullable();
            $table->foreignId('designation_id')->constrained()->restrictOnDelete();
            $table->string('phone', 50)->nullable();
            $table->string('id_number', 60)->nullable();
            $table->date('hired_on')->nullable();
            $table->decimal('salary', 22, 2)->default(0);              // a month, in AFN
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // attendance is written once a month, not every day
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('month', 7);                                // 2026-11
            $table->unsignedTinyInteger('days_present')->default(0);
            $table->unsignedTinyInteger('days_absent')->default(0);    // not paid
            $table->unsignedTinyInteger('days_leave')->default(0);     // paid leave
            $table->string('note', 255)->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'month']);
        });

        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);                                // annual, sick, unpaid, other
            $table->date('from_date');
            $table->date('to_date');
            $table->unsignedSmallInteger('days');
            $table->string('note', 255)->nullable();
            $table->timestamps();
        });

        // salary tax of Afghanistan; a new law is a new set of rows with its own first day
        Schema::create('tax_brackets', function (Blueprint $table) {
            $table->id();
            $table->date('effective_from');
            $table->decimal('from_amount', 22, 2);                     // salary of a month above this ...
            $table->decimal('percent', 7, 4);                          // ... pays this percent of the part above it ...
            $table->decimal('fixed', 22, 2)->default(0);               // ... and this amount for the part below it
            $table->timestamps();
        });

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('number', 30)->unique();
            $table->string('month', 7);
            $table->date('date');
            $table->foreignId('paid_account_id')->constrained('accounts')->restrictOnDelete();
            $table->decimal('gross', 22, 2)->default(0);
            $table->decimal('tax', 22, 2)->default(0);
            $table->decimal('net', 22, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payroll_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->restrictOnDelete();
            $table->decimal('salary', 22, 2);
            $table->unsignedTinyInteger('days_absent')->default(0);
            $table->decimal('gross', 22, 2);
            $table->decimal('tax', 22, 2);
            $table->decimal('net', 22, 2);
        });

        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->date('date');
            $table->decimal('amount', 22, 2);
            $table->foreignId('paid_account_id')->constrained('accounts')->restrictOnDelete();
            $table->json('shares');                                    // [{shareholder_id, name, percent, amount}]
            $table->string('note', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

    }

    public function down(): void
    {
        foreach (['distributions', 'payroll_lines', 'payrolls', 'tax_brackets', 'leaves', 'attendances', 'employees', 'designations'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
