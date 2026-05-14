<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->string('water_type')->default('Mineral Water');
            $table->decimal('stock_liters', 10, 2)->default(0);
            $table->decimal('price_per_liter', 10, 2);
            $table->decimal('reorder_level', 10, 2)->default(100);
            $table->timestamp('last_updated')->useCurrent();
            $table->timestamps();
        });
        
        DB::table('inventory')->insert([
            'water_type' => 'Mineral Water',
            'stock_liters' => 1000,
            'price_per_liter' => 1.50,
            'reorder_level' => 100,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
    }
};
