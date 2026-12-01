<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catering_events', function (Blueprint $table) {

            $table->string('booking_id', 20)->primary();

            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('venue_id');
            $table->unsignedBigInteger('package_id');

            $table->date('event_date');
            $table->unsignedInteger('guest_count');
            $table->unsignedInteger('extra_waiter_count');

            $table->decimal('waiter_rate', 10, 2);
            $table->decimal('total_event_cost', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);

            $table->timestamps();

            $table->foreign('client_id')
                ->references('client_id')
                ->on('clients')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreign('venue_id')
                ->references('venue_id')
                ->on('venues')
                ->cascadeOnDelete();

            $table->foreign('package_id')
                ->references('package_id')
                ->on('menu_packages')
                ->restrictOnDelete();

            $table->index('event_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catering_events');
    }
};
