<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MapSchemeSvg;
use App\Models\MainModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapSchemeSvgController extends Controller
{
	
	public function home()
	{
		if (Auth::check()) {
			$data = MainModel::get();
			if (count($data) == 0) $data[0] = (object)[
				'id' => 0,
				'name' => 'добавить схему'
			];
			return view('mainpage', [
				'data' => $data
			]);
		}
		else return view('home');
	}


	public function add()
	{
		return view('schemechange', [
			'id' => 0,
			'name' => '',
			'topleft_x' => '',
			'topleft_y' => '',
			'bottomright_x' => '',
			'bottomright_y' => '',
			'bg_1' => ' checked',
			'bg_2' => '',
			'bg_3' => '',
			'lines' => [],
			'points' => []
		]);
	}


	public function changesave(Request $request)
	{
		$id = $request->id ?? 0;

		$validate = [
			'name' => ['max:40', 'required'],
			'topleft_y' => ['max:12', 'required'],
			'topleft_x' => ['max:12', 'required'],
			'bottomright_y' => ['max:12', 'required'],
			'bottomright_x' => ['max:12', 'required']
		];
		if ($request->bg == 3) $validate['path'] = ['max:200', 'required'];
		$request->validate($validate);

		if ($request->bg == 1) $request->background = null;
		if ($request->bg == 2) $request->background = 'color:' . $request->bg_color;
		if ($request->bg == 3) $request->background = $request->path;

		$data = [
			'id' => $id,
			'name' => trim($request->name),
			'topleft_x' => trim($request->topleft_x),
			'topleft_y' => trim($request->topleft_y),
			'bottomright_x' => trim($request->bottomright_x),
			'bottomright_y' => trim($request->bottomright_y),
			'background' => trim($request->background)
		];

		$points = $lines = [];
		if ($request->point_id ?? 0) foreach ($request->point_id as $key => $value) {
			if ($value) $k = $value;
			elseif ($points) $k = min(array_keys($points)) - 1;
			else $k = -1;
			if ($request->point_name[$key] ?? 0) if ($request->point_coord_y[$key] ?? 0) if ($request->point_coord_x[$key] ?? 0) $points[$k] = [
				'name' => $request->point_name[$key],
				'coord_y' => $request->point_coord_y[$key],
				'coord_x' => $request->point_coord_x[$key]
			];
		}
		if ($request->line_id ?? 0) foreach ($request->line_id as $key => $value) {
			if ($value) $k = $value;
			elseif ($lines) $k = min(array_keys($lines)) - 1;
			else $k = -1;
			if ($request->line_coord_y_start[$key] ?? 0) if ($request->line_coord_x_start[$key] ?? 0) if ($request->line_coord_y_finish[$key] ?? 0) if ($request->line_coord_x_finish[$key] ?? 0) $lines[$k] = [
				'coord_y_start' => $request->line_coord_y_start[$key],
				'coord_x_start' => $request->line_coord_x_start[$key],
				'coord_y_finish' => $request->line_coord_y_finish[$key],
				'coord_x_finish' => $request->line_coord_x_finish[$key]
			];
		}

		if ($request->id) MainModel::scheme_update($data, $points, $lines);
		else $id = MainModel::scheme_create($data, $points, $lines);

		return redirect('/monitoring/' . $id);
	}


	public function scheme($id)
	{
		$scheme = MainModel::get_scheme($id);
		$lp = MainModel::get_scheme_lines_points($id);

		if ($scheme) return view('schemechange', [
			'id' => $id,
			'name' => $scheme->name,
			'topleft_x' => $scheme->topleft_x,
			'topleft_y' => $scheme->topleft_y,
			'bottomright_x' => $scheme->bottomright_x,
			'bottomright_y' => $scheme->bottomright_y,
			'bg_1' => $scheme->background ? '' : ' checked',
			'bg_2' => $scheme->background ? (substr($scheme->background, 0, 5) == 'color' ? ' checked' : '') : '',
			'bg_3' => $scheme->background ? (substr($scheme->background, 0, 5) == 'color' ? '' : ' checked') : '',
			'lines' => $lp['lines'],
			'points' => $lp['points']
		]);

		else return abort(404);
	}


	public function monitoring($id)
	{
		$scheme = MainModel::get_scheme($id);
		if ($scheme) return view('monitoring', [
			'id' => $id,
			'title' => $scheme->name
		]);

		else return abort(404);
	}


	public function set()
	{
		$statuses = MainModel::get_statuses();
		$colors = MainModel::get_colors();
		$colors2statuses = MainModel::get_colors2statuses();
		$default = null;
		foreach ($colors as $value) {
			if ($value->first) {
				$default = $value;
				break;
			}
		}
		foreach ($statuses as &$value) {
			if (isset($colors2statuses[$value->id])) {
				$value->color_id = $colors2statuses[$value->id];
				$value->text = $colors[$colors2statuses[$value->id]]->text;
				$value->background = $colors[$colors2statuses[$value->id]]->background;
			}
			else {
				$value->color_id = $default->id;
				$value->text = $default->text;
				$value->background = $default->background;
			}
		}
		unset($value);

		return view('settings', [
			'default' => $default,
			'statuses' => $statuses,
			'colors' => $colors,
			'colors2statuses' => $colors2statuses
		]);
	}
}