<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The inspectors of Da Afghanistan Bank (they sign in to their own portal and only look), what
 * they opened and downloaded, and the lines of a licence invoice (first year or renewal).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('position', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('inspector_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 40);
            $table->string('description', 500)->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->json('lines')->nullable()->after('branches');          // [{label, quantity, price, amount}]
            $table->unsignedInteger('new_branches')->default(0)->after('branches'); // of "branches", how many are billed their first year
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['lines', 'new_branches']);
        });
        Schema::dropIfExists('inspector_logs');
        Schema::dropIfExists('inspectors');
    }
};
