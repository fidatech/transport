<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A transport and transit company: customers and agents, containers loaded abroad with the
 * goods of many customers, the costs of every container, money in and out, warehouses in
 * Afghanistan and the goods released from them against a GRN.
 *
 * Money: every amount is kept in its own currency and, beside it, as its value in USD
 * ("base"). A rate is always written as how many units of a currency one US dollar buys.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('body', 500)->nullable();
            $table->string('url', 255)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'read_at']);
        });

        // an expense category may be a cost of a container (customs, transport, agent allowance ...)
        Schema::table('account_categories', function (Blueprint $table) {
            $table->boolean('is_container_cost')->default(false);
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 150);
            $table->string('company', 150)->nullable();
            $table->string('mark', 60)->nullable()->index();         // the shipping mark written on the cartons
            $table->string('phone', 50)->nullable()->index();
            $table->string('whatsapp', 50)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('id_number', 60)->nullable();
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();   // the usual currency of the account
            $table->decimal('credit_limit', 22, 2)->default(0);      // USD; 0 = no limit
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 150);
            $table->string('company', 150)->nullable();
            $table->string('kind', 20)->default('loading');          // loading, transport, customs, clearing, border, other
            $table->string('country', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // consignee, notify party and shipper on the papers of a container
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 12)->index();                     // consignee, notify, shipper
            $table->string('name', 150);
            $table->string('address', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('postal_code', 30)->nullable();
            $table->string('tax_no', 60)->nullable();
            $table->string('national_id', 60)->nullable();
            $table->timestamps();
        });

        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('country', 80)->nullable();
            $table->string('kind', 12)->default('sea');              // sea, dry (inland), border
            $table->timestamps();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('from', 120);
            $table->string('to', 120);
            $table->string('via', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('location', 255)->nullable();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('phone', 50)->nullable();
            $table->string('rent_basis', 12)->default('carton');     // carton, cbm, ton, fixed: rent of a day for one unit
            $table->decimal('rent_rate', 18, 4)->default(0);         // USD a day for one unit
            $table->unsignedSmallInteger('free_days')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('code', 30)->unique();                    // CN-000001, the company's own number
            $table->string('number', 30)->nullable()->index();       // MSKU1234567
            $table->string('type', 10)->default('shared');           // full (one customer), shared
            $table->string('size', 10)->default('40HC');             // 20GP, 40GP, 40HC, 45HC, LCL, TRUCK
            $table->string('origin_country', 60)->nullable();        // China, UAE, Turkey, Iran ...
            $table->string('origin_city', 80)->nullable();
            $table->foreignId('loading_port_id')->nullable()->constrained('ports')->nullOnDelete();
            $table->foreignId('entry_port_id')->nullable()->constrained('ports')->nullOnDelete();  // the border or dry port into Afghanistan
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->string('ship_line', 80)->nullable();
            $table->string('bl_number', 60)->nullable();
            $table->string('seal_number', 60)->nullable();
            $table->string('booking_number', 60)->nullable();
            $table->string('truck_number', 40)->nullable();
            $table->string('driver_name', 120)->nullable();
            $table->string('driver_phone', 50)->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('agents')->nullOnDelete();     // the loading agent
            $table->foreignId('consignee_id')->nullable()->constrained('parties')->nullOnDelete();
            $table->foreignId('notify_party_id')->nullable()->constrained('parties')->nullOnDelete();
            $table->foreignId('shipper_id')->nullable()->constrained('parties')->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->decimal('capacity_cbm', 10, 3)->nullable();
            $table->decimal('capacity_kg', 12, 2)->nullable();
            $table->date('loading_date')->nullable();
            $table->date('shipping_date')->nullable();
            $table->date('eta')->nullable();
            $table->date('arrival_date')->nullable();
            $table->date('unloaded_date')->nullable();
            $table->unsignedSmallInteger('free_days')->nullable();
            $table->string('status', 20)->default('loading')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // the goods of one customer in a container: one line of the packing list
        Schema::create('container_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('mark', 60)->nullable();
            $table->string('description', 255);
            $table->string('hs_code', 20)->nullable();
            $table->unsignedInteger('cartons')->default(0);
            $table->unsignedInteger('pieces')->default(0);
            $table->decimal('cbm', 12, 3)->default(0);
            $table->decimal('weight', 12, 2)->default(0);              // kg
            $table->string('basis', 10)->default('cbm');               // cbm, kg, ton, carton, piece, fixed: what the rate is charged on
            $table->decimal('rate', 18, 4)->default(0);
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->decimal('exchange_rate', 20, 6)->default(1);       // units of the currency one USD buys
            $table->decimal('amount', 22, 2)->default(0);              // quantity x rate
            $table->decimal('discount', 22, 2)->default(0);
            $table->decimal('total', 22, 2)->default(0);               // what the customer is charged, in the currency
            $table->decimal('base_total', 22, 2)->default(0);          // the same in USD
            $table->decimal('goods_value', 22, 2)->default(0);         // USD, for the invoice
            $table->boolean('sample_taken')->default(false);
            $table->string('sample_note', 255)->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->unsignedInteger('cartons_delivered')->default(0);  // released from the warehouse
            $table->string('notes', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['customer_id', 'container_id']);
        });

        Schema::create('container_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('number', 30)->unique();
            $table->foreignId('container_id')->constrained()->restrictOnDelete();
            $table->foreignId('account_category_id')->constrained()->restrictOnDelete();   // customs, transport ...
            $table->date('date');
            $table->string('paid_by', 10);                              // account (cash, bank, sarafi) or agent
            $table->foreignId('paid_account_id')->nullable()->constrained('accounts')->restrictOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('agents')->restrictOnDelete();
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 22, 2);
            $table->decimal('exchange_rate', 20, 6)->default(1);
            $table->decimal('base_amount', 22, 2);
            $table->string('description', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['container_id', 'cancelled_at']);
        });

        // where a container is: a line of its tracking
        Schema::create('container_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('status', 20)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('note', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        // money in (receipt) and money out (payment) with a customer, an agent or an employee
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('number', 30)->unique();
            $table->string('kind', 10);                                 // receipt, payment
            $table->date('date');
            $table->string('party_type', 12);                           // customer, agent, employee
            $table->unsignedBigInteger('party_id');
            $table->foreignId('money_account_id')->constrained('accounts')->restrictOnDelete();
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();     // of the money account
            $table->decimal('amount', 22, 2);
            $table->decimal('exchange_rate', 20, 6)->default(1);
            $table->foreignId('party_currency_id')->constrained('currencies')->restrictOnDelete();
            $table->decimal('party_rate', 20, 6)->default(1);
            $table->decimal('party_amount', 22, 2);                     // written on the account of the party
            $table->decimal('base_amount', 22, 2);
            $table->foreignId('container_id')->nullable()->constrained()->nullOnDelete();
            $table->string('person', 150)->nullable();                  // who brought or took the money
            $table->string('description', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['party_type', 'party_id']);
            $table->index(['branch_id', 'date']);
        });

        // opening balances of customers, agents and employees brought from the old books
        Schema::create('opening_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('number', 30)->unique();
            $table->date('date');
            $table->string('party_type', 12);
            $table->unsignedBigInteger('party_id');
            $table->string('side', 10);                                 // owes_us (debit), we_owe (credit)
            $table->foreignId('currency_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 22, 2);
            $table->decimal('exchange_rate', 20, 6)->default(1);
            $table->decimal('base_amount', 22, 2);
            $table->string('description', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        // a GRN: the office allows a customer to take goods out of a warehouse
        Schema::create('grns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->restrictOnDelete();
            $table->string('number', 30)->unique();
            $table->date('date');
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->string('receiver_name', 150)->nullable();          // who will come to take the goods
            $table->string('receiver_phone', 50)->nullable();
            $table->foreignId('rent_currency_id')->nullable()->constrained('currencies')->restrictOnDelete();
            $table->decimal('rent_amount', 22, 2)->default(0);
            $table->decimal('rent_rate', 20, 6)->default(1);
            $table->decimal('rent_base', 22, 2)->default(0);
            $table->foreignId('rent_paid_account_id')->nullable()->constrained('accounts')->restrictOnDelete(); // paid at the office; empty: on the customer's account
            $table->string('status', 12)->default('issued')->index();  // issued, partial, delivered, closed, cancelled
            $table->string('notes', 500)->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('close_note', 500)->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('grn_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grn_id')->constrained()->cascadeOnDelete();
            $table->foreignId('container_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('cartons');                         // allowed to be taken
            $table->unsignedInteger('delivered')->default(0);
        });

        // the warehouse manager hands goods over: all at once, or carton by carton on several days
        Schema::create('grn_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grn_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('received_by', 150)->nullable();
            $table->string('vehicle', 60)->nullable();
            $table->string('note', 500)->nullable();
            $table->foreignId('delivered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('grn_delivery_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grn_delivery_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grn_line_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('cartons');
        });

        Schema::create('container_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);                                 // bl, invoice, packing, customs, photo, other
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 150)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['container_documents', 'grn_delivery_lines', 'grn_deliveries', 'grn_lines', 'grns', 'opening_balances', 'vouchers', 'container_events', 'container_expenses', 'container_items', 'containers', 'warehouses', 'routes', 'ports', 'parties', 'agents', 'customers', 'notices'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('account_categories', fn (Blueprint $table) => $table->dropColumn('is_container_cost'));
    }
};
