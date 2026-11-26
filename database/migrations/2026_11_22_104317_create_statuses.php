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
        Schema::create('statuses', function (Blueprint $table) {
            $table->increments('id');
			$table->string('name', 40);
			$table->tinyInteger('first')->default(0);
        });

        DB::table('statuses')->insert([
            ['name' => 'нет связи'],
            ['name' => 'открыто'],
            ['name' => 'закрыто'],
            ['name' => 'тревога']
        ]);

		DB::table('statuses')
			->where('id', 1)
			->update(['first' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
