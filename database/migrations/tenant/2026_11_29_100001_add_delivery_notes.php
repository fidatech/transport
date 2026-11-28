<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Every hand-over at the warehouse is a DN (delivery note) with its own number: the paper the
 * warehouse manager prints, the receiver signs and the driver carries. A DN made by mistake is
 * cancelled; its cartons go back on the GRN.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grn_deliveries', function (Blueprint $table) {
            $table->string('number', 30)->nullable()->unique()->after('grn_id');
            $table->string('receiver_phone', 50)->nullable()->after('received_by');
            $table->string('driver_name', 120)->nullable()->after('vehicle');
            $table->string('driver_phone', 50)->nullable()->after('driver_name');
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason', 255)->nullable();
        });

        // number the hand-overs made before
        $n = 0;
        foreach (DB::table('grn_deliveries')->whereNull('number')->orderBy('id')->pluck('id') as $id) {
            DB::table('grn_deliveries')->where('id', $id)->update(['number' => sprintf('DN-%06d', ++$n)]);
        }
        if ($n) {
            DB::table('settings')->updateOrInsert(['key' => 'seq.DN'], ['value' => (string) $n]);
        }
    }

    public function down(): void
    {
        Schema::table('grn_deliveries', function (Blueprint $table) {
            $table->dropUnique(['number']);
            $table->dropColumn(['number', 'receiver_phone', 'driver_name', 'driver_phone', 'cancelled_at', 'cancel_reason']);
        });
    }
};
