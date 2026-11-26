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
        Schema::create('schemes', function (Blueprint $table) {
            $table->increments('id');
			$table->string('name', 40);
			$table->string('topleft_x', 12);
			$table->string('topleft_y', 12);
			$table->string('bottomright_x', 12);
			$table->string('bottomright_y', 12);
			$table->string('background', 200)->nullable();
			$table->tinyInteger('autoload')->default(0);
			$table->integer('user_made')->default(0);
			$table->timestamp('create_at')->useCurrent();
			$table->integer('user_changed')->default(0);
			$table->timestamp('chsnged_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schemes');
    }
};
