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
        Schema::create('lines', function (Blueprint $table) {
            $table->increments('id');
			$table->integer('scheme');
			$table->string('coord_x_start', 12);
			$table->string('coord_y_start', 12);
			$table->string('coord_x_finish', 12);
			$table->string('coord_y_finish', 12);
			$table->integer('user_made')->default(0);
			$table->timestamp('create_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lines');
    }
};
