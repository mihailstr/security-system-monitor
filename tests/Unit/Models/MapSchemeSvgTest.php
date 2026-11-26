<?php

namespace Tests\Unit\Models;

use App\Models\MapSchemeSvg;
use PHPUnit\Framework\TestCase;

class MapSchemeSvgTest extends TestCase
{

	public $data = [
		'size'  => ['x' => 800, 'y' => 600],
		'font' => 14,
		'coords' => [
			'topleft'     => ['x' => '60.195336', 'y' => '29.740079'],
			'bottomright' => ['x' => '60.194212', 'y' => '29.741243'],
		],
		'points' => [],
		'lines' => []
	];

    public function test_it_renders_valid_svg_from_constructor_data(): void
    {
        $scheme = new MapSchemeSvg($this->data);
        $svg = $scheme->render();

        $this->assertIsString($svg);
        $this->assertStringStartsWith('<svg', trim($svg));
        $this->assertStringEndsWith('</svg>', trim($svg));

        $this->assertStringContainsString('width="800"', $svg);
        $this->assertStringContainsString('height="600"', $svg);
    }

    public function test_it_renders_base_svg_when_empty_array_passed(): void
    {
        $scheme = new MapSchemeSvg([]);
        $svg = $scheme->render();

        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringContainsString('</svg>', $svg);
    }

    public function test_generated_svg_is_valid_xml(): void
    {
        $scheme = new MapSchemeSvg($this->data);

        $svg = $scheme->render();

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($svg);
        $errors = libxml_get_errors();
        libxml_clear_errors();

        $this->assertNotFalse($xml, 'Сгенерированный SVG не является валидным XML');
        $this->assertEmpty($errors);
    }
}
