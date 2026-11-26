<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MapSchemeSvg;
use App\Models\MainModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AjaxController extends Controller
{

	public function ajax(Request $request)
	{
		$result = [
			'html' => ''
		];

		if ($request->action == 'load_input_radio_2') {
			$colors = MainModel::get_colors();
			$result['html'] .= '<div>';
			$result['html'] .= '<label>Выбрать цвет</label>';
			$result['html'] .= '<select name="bg_color" onchange="select_bg_color(this);">';
			$default = 0;
			$main = '';
			if ($request->data['id']) {
				$scheme = MainModel::get_scheme($request->data['id']);
				$default = intval(str_replace('color:', '', $scheme->background));
			}
			foreach ($colors as $value) {
				$result['html'] .= '<option value="' . $value->id . '" data-color="' . $value->background . '" style="background-color:#' . $value->background . ';"';
				if ($default) {
					if ($default == $value->id) {
						$result['html'] .= ' selected';
						$main = $value->background;
					}
				}
				elseif ($value->first) {
					$result['html'] .= ' selected';
					$main = $value->background;
				}
				$result['html'] .= '>&emsp;</option>';
			}
			$result['html'] .= '</select>';
			$result['html'] .= '</div>';
			if ($main !== '') $result['html'] = str_replace('name="bg_color"', 'name="bg_color" style="background-color:#' . $main . ';"', $result['html']);
		}

		if ($request->action == 'load_input_radio_3') {
			$data_path = null;
			$result['html'] .= '<div>';
			$result['html'] .= '<label>Загрузить изображение</label>';
			$result['html'] .= '<label class="input_type_file">';
			$result['html'] .= '<input type="file" id="img___file_load" onchange="img__file_load(this);">';
			if ($request->data['id']) {
				$scheme = MainModel::get_scheme($request->data['id']);
				if ($scheme) if ($scheme->background) if (substr($scheme->background, 0, 5) != 'color') {
					$path = Storage::disk('public')->path('schemes/' . $scheme->background);
					if (file_exists($path)) {
						$path_info = pathinfo($path);
						$data_path = 'data:image/' . ($path_info['extension'] == 'png' ? 'png' : 'jpg') . ';base64,' . base64_encode(file_get_contents($path));
					}
				}
			}
			$result['html'] .= '<input type="text" name="path" id="img___file_load_path" value="' . ($data_path ? $scheme->background : '') . '" style="display:none;">';
			$result['html'] .= '<div id="img___file_load_m">загрузить</div>';
			$result['html'] .= '</label>';
			$result['html'] .= '</div>';
			if ($data_path) $result['html'] .= '<img id="view_image" src="' . $data_path . '" style="max-width:300px;max-height:200px;">';
		}

		if ($request->action == 'img__file_load') {
			$extensions = ['jpg', 'jpeg', 'png'];
			if ($request->hasFile('file')) {
				$file = $request->file('file')[0];
				if ($file->isValid()) {
					$extension = $file->extension();
					if (in_array($extension, $extensions)) {
						$path = storage_path('app/public/' . $file->store('schemes', 'public'));
						$size = filesize($path);
						if ($size > 1000000) {
							$image = null;
							if (!in_array($extension, array_slice($extensions, 0, 2))) $image = imagecreatefrompng($path);
							else $image = imagecreatefromjpeg($path);
							if ($image) {
								if (!in_array($extension, array_slice($extensions, 0, 2))) {
									unlink($path);
									$path = substr($path, 0, strripos($path, '.')) . '.jpg';
								}
								imagejpeg($image, $path, 80);
								imagedestroy($image);
								$result['path'] = substr($path, (mb_strripos($path, '/') + 1));
							}
						}
						else $result['path'] = substr($path, (mb_strripos($path, '/') + 1));
						if (exif_imagetype($path) == IMAGETYPE_JPEG || exif_imagetype($path) == IMAGETYPE_PNG) {
							$result['file_name'] = "data:image/" . ($extension == 'png' ? 'png' : 'jpg') . ";base64," . base64_encode(file_get_contents($path));
						}
						else $result['html'] = 'не удается прочитать файл';
					}
					else $result['html'] = 'допустимые типы файлов: ' . implode(', ', $extensions);
				}
				else $result['html'] = 'ошибка в файле';
			}
			else $result['html'] = 'файл не найден';
		}

		if ($request->action == 'load_scheme') {
			$result['bg'] = 'grid';
			if ($request->data['id'] ?? 0) {
				$id = $request->data['id'];
				$scheme = MainModel::get_scheme($id);
				$lp = MainModel::get_scheme_lines_points($id);


				$data = [
					'size'  => ['x' => $request->data['w'] ?? 400, 'y' => $request->data['h'] ?? 300],
					'font'  => 14,
					'coords' => [
						'topleft'     => ['x' => $scheme->topleft_x, 'y' => $scheme->topleft_y],
						'bottomright' => ['x' => $scheme->bottomright_x, 'y' => $scheme->bottomright_y],
					],
					'points' => [],
					'lines' => []
				];

				if ($lp['points']) {
					foreach ($lp['points'] as $value) {
						$data['points'][] = [
							'coords'  => ['x' => $value->coord_x, 'y' => $value->coord_y],
							'name'    => '',
							'circles' => [['radius' => 10, 'color' => '#' . $value->background]]
						];
						$data['points'][] = [
							'coords'  => ['x' => $value->coord_x, 'y' => $value->coord_y],
							'name'    => $value->name,
							'circles' => [['radius' => 11, 'color' => '#000000']]
						];
					}
				}

				if ($lp['lines']) {
					foreach ($lp['lines'] as $value) {
						$data['lines'][] = [
							'start'  => ['x' => $value->coord_x_start, 'y' => $value->coord_y_start],
							'finish' => ['x' => $value->coord_x_finish, 'y' => $value->coord_y_finish],
							'w'      => 2,
							'color'  => '#888888'
						];
					}
				}

				if ($scheme->background) {
					if (substr($scheme->background, 0, 5) == 'color') {
						$bgcolor = MainModel::get_colors(str_replace('color:', '', $scheme->background));
						$result['bg'] = '#' . $bgcolor->background;
					}
					else {
						$path = Storage::disk('public')->path('schemes/' . $scheme->background);
						if (file_exists($path)) {
							$path_info = pathinfo($path);
							$size = getimagesize($path);
							$data['size'] = [
								'x' => $size[0],
								'y' => $size[1]
							];
							$result['bg'] = 'data:image/' . ($path_info['extension'] == 'png' ? 'png' : 'jpg') . ';base64,' . base64_encode(file_get_contents($path));
						}
						else $result['bg'] = 0;
					}
				}

				$result['html'] = (new MapSchemeSvg($data))->render();
			}
		}

		if ($request->action == 'set_color') {
			$result['html'] = MainModel::set_color($request->data) ? '' : 'ошибка записи';
		}

		echo json_encode($result, JSON_UNESCAPED_UNICODE);
	}

}