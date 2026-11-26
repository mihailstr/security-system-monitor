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
        Schema::create('colors', function (Blueprint $table) {
            $table->increments('id');
			$table->string('name', 40);
			$table->string('text', 6);
			$table->string('background', 6);
			$table->tinyInteger('first')->default(0);
        });

		$colors = [
			['name' => 'черный', 'text' => 'ffffff', 'background' => '000000'],
			['name' => 'белый', 'text' => '000000', 'background' => 'ffffff'],
			['name' => 'серый', 'text' => '000000', 'background' => '808080'],
			['name' => 'светло-серый', 'text' => '000000', 'background' => 'd3d3d3'],
			['name' => 'темно-серый', 'text' => 'ffffff', 'background' => '404040'],
			['name' => 'серебристый', 'text' => '000000', 'background' => 'c0c0c0'],
			['name' => 'красный', 'text' => '000000', 'background' => 'ff0000'],
			['name' => 'темно-красный', 'text' => 'ffffff', 'background' => '8b0000'],
			['name' => 'бордовый', 'text' => 'ffffff', 'background' => '800000'],
			['name' => 'малиновый', 'text' => 'ffffff', 'background' => 'dc143c'],
			['name' => 'розовый', 'text' => '000000', 'background' => 'ffc0cb'],
			['name' => 'ярко-розовый', 'text' => '000000', 'background' => 'ff69b4'],
			['name' => 'коралловый', 'text' => '000000', 'background' => 'ff7f50'],
			['name' => 'оранжевый', 'text' => '000000', 'background' => 'ffa500'],
			['name' => 'темно-оранжевый', 'text' => '000000', 'background' => 'ff8c00'],
			['name' => 'персиковый', 'text' => '000000', 'background' => 'ffdab9'],
			['name' => 'желтый', 'text' => '000000', 'background' => 'ffff00'],
			['name' => 'золотой', 'text' => '000000', 'background' => 'ffd700'],
			['name' => 'лимонный', 'text' => '000000', 'background' => 'fff44f'],
			['name' => 'бежевый', 'text' => '000000', 'background' => 'f5f5dc'],
			['name' => 'коричневый', 'text' => 'ffffff', 'background' => '8b4513'],
			['name' => 'шоколадный', 'text' => '000000', 'background' => 'd2691e'],
			['name' => 'зеленый', 'text' => 'ffffff', 'background' => '008000'],
			['name' => 'салатовый', 'text' => '000000', 'background' => '32cd32'],
			['name' => 'светло-зеленый', 'text' => '000000', 'background' => '90ee90'],
			['name' => 'темно-зеленый', 'text' => 'ffffff', 'background' => '006400'],
			['name' => 'оливковый', 'text' => '000000', 'background' => '808000'],
			['name' => 'мятный', 'text' => '000000', 'background' => '98ff98'],
			['name' => 'бирюзовый', 'text' => '000000', 'background' => '40e0d0'],
			['name' => 'голубой', 'text' => '000000', 'background' => '00bfff'],
			['name' => 'синий', 'text' => 'ffffff', 'background' => '0000ff'],
			['name' => 'темно-синий', 'text' => 'ffffff', 'background' => '000080'],
		];

		DB::table('colors')->insert($colors);

		DB::table('colors')
			->where('id', 2)
			->update(['first' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colors');
    }
};
