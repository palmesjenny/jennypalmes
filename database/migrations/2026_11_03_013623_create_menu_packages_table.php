<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_packages', function (Blueprint $table) {
            $table->id('package_id');
            $table->string('menu_package_name', 100)->unique();
            $table->decimal('per_head_cost', 10, 2);
            $table->timestamps();

            $table->index('per_head_cost');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_packages');
    }
};
