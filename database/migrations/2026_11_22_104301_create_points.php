<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('points', function (Blueprint $table) {
            $table->increments('id');
			$table->integer('scheme');
			$table->string('coord_x', 12);
			$table->string('coord_y', 12);
			$table->string('name', 40);
			$table->integer('status')->default(0);
			$table->integer('user_made')->default(0);
			$table->timestamp('create_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('points');
    }
};
